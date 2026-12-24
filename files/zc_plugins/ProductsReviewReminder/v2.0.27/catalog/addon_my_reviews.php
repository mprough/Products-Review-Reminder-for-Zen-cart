<?php
/*
 * @package addon_review_reminder
 * @copyright Copyright 2003-2017 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: addon_my_reviews.php 2024/27/08 PRO-Webs.net v.1.2 $
 * @author Will Vasconcelos willvasconcelos@outlook.com $
*/
/* Using the following convention for status_id returning as json feedback:
 * 0 = Success
 * 1 = Fail: session expired
 * 2 = Fail: product never ordered
 */
	if (!defined('IS_ADMIN_FLAG') || IS_ADMIN_FLAG) {
        http_response_code(404);
        exit;
    }
	header('Content-Type: text/plain; charset=' . CHARSET);

	if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
		http_response_code(405);
		header('Allow: POST');
		exit;
	}

	$data = json_decode((string)file_get_contents('php://input'), true);
	if (!is_array($data)) {
		http_response_code(400);
		exit('Invalid request.');
	}
	$securityToken = is_string($data['security_token'] ?? null) ? $data['security_token'] : '';
	if (
		$securityToken === ''
		|| empty($_SESSION['securityToken'])
		|| !hash_equals((string)$_SESSION['securityToken'], $securityToken)
	) {
		http_response_code(403);
		exit('Your session expired. Please, login and try again.');
	}

	if ( isset($_SESSION['customer_id']) and (int)$_SESSION['customer_id'] > 0 ) {
		$customer_id = (int)$_SESSION['customer_id'];
		$customer_record = $db->Execute('SELECT customers_firstname, customers_lastname FROM ' . TABLE_CUSTOMERS . ' WHERE customers_id = ' . (int)$customer_id . ' LIMIT 1');
		$customer_name = trim((string)($customer_record->fields['customers_firstname'] ?? '') . ' ' . (string)($customer_record->fields['customers_lastname'] ?? ''));
		#GET ACTION
		$action = is_string($data['action'] ?? null) ? $data['action'] : '';
		#GET SANITIZED RATING
		$rating = filter_var($data['rating'] ?? null, FILTER_VALIDATE_INT);
		$rating = $rating !== false && $rating >= 1 && $rating <= 5 ? $rating : 0;
		#GET SANITIZED REVIEW
		if (!is_string($data['review'] ?? '')) {
			http_response_code(400);
			exit('Invalid review text.');
		}
		$review = trim($data['review'] ?? '');
		$minimumReviewLength = defined('REVIEW_TEXT_MIN_LENGTH') ? (int)REVIEW_TEXT_MIN_LENGTH : 0;
		if (strlen($review) > 60000 || ($review !== '' && mb_strlen($review, 'UTF-8') < $minimumReviewLength)) {
			http_response_code(422);
			exit('Review text does not meet the store length requirement.');
		}
		#GET SANITIZED PRODUCT ID
		$product_id = filter_var($data['product_id'] ?? null, FILTER_VALIDATE_INT);
		$product_id = $product_id !== false && $product_id > 0 ? $product_id : 0;
		#GET REVIEW STATUS
		$review_active = defined('REVIEWS_APPROVAL') && (int)REVIEWS_APPROVAL === 1 ? 0 : 1;
		#PROCESS ADD or UPDATE REVIEW
		if( $action == 'add' and $product_id > 0 ){
			if ($rating < 1) {
				http_response_code(422);
				exit('Choose a rating from 1 to 5.');
			}
			#CONFIRM THAT THE CUSTOMER HAS ACTUALLY BOUGHT THAT PRODUCT
			$sql = "SELECT op.`products_id`
					FROM `" . TABLE_ORDERS_PRODUCTS . "` AS op
						JOIN `" . TABLE_PRODUCTS . "` AS p ON p.products_id = op.products_id
						JOIN `" . TABLE_ORDERS . "` AS o
						ON op.`orders_id` = o.`orders_id`
					WHERE op.`products_id` = '" . $product_id . "'
						AND o.`customers_id` = '" . $customer_id . "'";

			$rec = $db->Execute( $sql );
			if( !$rec->EOF ){ #START: IF CUSTOMER BOUGHT THAT PRODUCT
				// A legacy review table can use a narrower charset than the connection.
                // Check before writing the rating, including on nontransactional stores.
                if (preg_match('/[\x80-\xff]/', $review)) {
                    $column = $db->Execute("SHOW FULL COLUMNS FROM " . TABLE_REVIEWS_DESCRIPTION . " WHERE Field = 'reviews_text'");
                    $charset = explode('_', strtolower((string)($column->fields['Collation'] ?? '')))[0];
                    if (($charset === 'latin1'
                            && mb_convert_encoding(mb_convert_encoding($review, 'Windows-1252', 'UTF-8'), 'UTF-8', 'Windows-1252') !== $review)
                        || (in_array($charset, ['utf8', 'utf8mb3'], true) && preg_match('/[\xf0-\xf4]/', $review))
                        || $charset === 'ascii') {
                        http_response_code(422);
                        exit('This store cannot save some characters in your review. Please change them and try again.');
                    }
                }
                #CHECK IF CUSTOMER ALREADY HAS A REVIEW FOR THAT PRODUCT
				$sql = "SELECT `reviews_id`
						FROM `" . TABLE_REVIEWS . "`
						WHERE `customers_id` = '" . $customer_id . "'
							AND `products_id` = '" . $product_id . "'
						ORDER BY `date_added` DESC
						LIMIT 1";

				$rec = $db->Execute($sql);

				if( !$rec->EOF ){ #IF REVIEW EXISTS: UPDATE LAST REVIEW
					#UPDATE THE REVIEWS TABLE
					$sql = "UPDATE `" . TABLE_REVIEWS . "`
							SET `last_modified` = '" . date("Y-m-d H:i:s") . "'";
					if( $rating ){
						$sql .= ", `reviews_rating` = '" . $rating . "'";
					}
					$sql .= ", status = " . $review_active;

					$sql .= " WHERE `reviews_id` = '" . zen_db_prepare_input( (int)$rec->fields['reviews_id'] ) . "'";

					$db->Execute($sql);

					// A rating-only change must not erase an existing written review.
                    if ($review === '') {
                        return;
                    }
                    $insert_id = (int)$rec->fields['reviews_id'];
				}else{ #NEW: ADD REVIEW
					#TABLE: REVIEWS
					$sql = "INSERT INTO " . TABLE_REVIEWS . " (products_id, customers_id, customers_name, reviews_rating, date_added, status)
							VALUES (:productsID, :customersID, :customersName, :rating, now(), '" . $review_active . "')";
					$sql = $db->bindVars($sql, ':productsID', $product_id, 'integer');
					$sql = $db->bindVars($sql, ':customersID', $customer_id, 'integer');
					$sql = $db->bindVars($sql, ':customersName', $customer_name, 'string');
					$sql = $db->bindVars($sql, ':rating', $rating, 'integer');
					$db->Execute($sql);
					$insert_id = $db->Insert_ID();

                }
                // A prior rating may have no description in this language.
                $sql = "INSERT INTO " . TABLE_REVIEWS_DESCRIPTION . " (reviews_id, languages_id, reviews_text)
                        VALUES (:insertID, :languagesID, :reviewText)
                        ON DUPLICATE KEY UPDATE reviews_text = VALUES(reviews_text)";
                $sql = $db->bindVars($sql, ':insertID', $insert_id, 'integer');
                $sql = $db->bindVars($sql, ':languagesID', $_SESSION['languages_id'], 'integer');
                $sql = $db->bindVars($sql, ':reviewText', $review, 'string');
                $db->Execute($sql);
			}else{ #CUSTOMER DID NOT BUY THAT PRODUCT
				http_response_code(422);
                echo 'You cannot review this product because we do not have a record of an order for this product under your account id.';
			} #END: IF CUSTOMER BOUGHT THAT PRODUCT
		} #END: ADD REVIEW

		#PROCESS UPDATE E-MAIL NOTIFICATION SUBSRCIPTION
		if( $action == 'optout' ){ #DO NOT SEND EMAIL
			$sql = "INSERT INTO `" . TABLE_ADDON_REVIEW_REMINDER_OPTOUT . "` (`customers_id`, `orders_id`, `date_time`) VALUES ('" . $customer_id . "', 0, NOW()) ON DUPLICATE KEY UPDATE `date_time` = NOW()";
			$db->Execute($sql);
		}

		if( $action == 'signup' ){ #SEND EMAIL
			$sql = "DELETE FROM `" . TABLE_ADDON_REVIEW_REMINDER_OPTOUT . "` WHERE `customers_id` = '" . $customer_id . "'";
			$db->Execute($sql);
		}
	}else{ #SESSION EXPIRED
		echo 'Your session expired. Please, login and try again.';
	}
