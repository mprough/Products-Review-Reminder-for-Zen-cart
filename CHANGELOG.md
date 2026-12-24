# Change history

## 2.0.27 - 2026-12-24

- My Reviews now lets customers stop reminders or sign up again, even with no eligible products. A damaged or outdated link leads to My Reviews. Sign in to the account that received the reminder, select Opt out of product review reminders, then confirm.
- Opening an email link alone changes nothing. If the signing key is unavailable, customers can still manage reminders in their account. Sending is blocked and scheduled runs pause until the store owner restores the key.
- Live opt-out tests require an order with a customer account.
- Show an already-reviewed product when its individual reminder link is opened.
- Exclude deleted products from My Reviews, use the order name when a translation is missing and save review text in the current language. Warn before saving unsupported characters on legacy review tables.

## 2.0.26 - 2026-12-23

- Load English text for missing page and menu translations while preserving translated labels.
- Open the selected purchased product from reminder emails, including links sent by earlier versions.
- Require a confirmation before opting out. Sign new links with an independent store key. Older links require sign-in to the matching account.
- Exclude deleted products from manual and scheduled eligibility and recheck before sending.
- Count Unicode characters for minimum review length and embed each rating-star image once per page.
- Correct the forum and documentation links.

## 2.0.25 - 2026-12-22

- Restore My Reviews, rating stars, written reviews and reminder preferences without customer-facing files in the shop root. Use the store's review approval setting and preserve existing comments when only the rating changes.
- Pause after failed or interrupted sends. Review uncertain orders in admin before retrying. Respect Stop, Plugin Manager status and the installed version. Separate worker locks by database and table prefix.
- Exclude fully reviewed orders before applying the batch limit and skip accounts set to receive no email.
- Use the bundled HTML email template and display store names containing ampersands correctly.
- Reject malformed tokens without conversion warnings. Use the store's local jQuery fallback and correct the My Reviews link for subfolders.


## 2.0.24 - 2026-12-21

- Include the storefront directory in product image URLs for admin tests and manual reminders. Use the same image helper for scheduled emails.
- Prefer configured HTTPS, encode file names by path segment and omit empty image links.

## 2.0.23 - 2026-12-21

- Add Zen Cart 2.0.2, 2.1.1 and 2.2.3 metadata, PHP 8.6 checks and catalog/zc_plugins packaging.
- Use explicit utf8mb4_unicode_ci for new reminder tables. Test scheduled sending with a simulated order and mail transport. Existing tables are unchanged.

## 2.0.22

- Package the encapsulated manual plugin separately from the fully optional scheduled connector.
- Label scheduling optional throughout the admin and installation instructions.

## 2.0.21

- Replaced the misleading PHP command in admin with a cPanel curl command that calls the authenticated HTTPS worker.
- Retained the external cron URL and five minute schedule.

## 2.0.20

- Accept an authenticated HTTPS GET request from an external cron service as an alternative to hosting PHP CLI.
- Generate and preserve a private worker access key, show both schedule options in admin, and reject invalid HTTP requests.

## 2.0.19

- Added a stable shop root CLI entry point that dispatches to the installed plugin version. The cron command no longer changes on upgrade.
- Show the stable entry point in admin and provide a missing file warning when it has not been copied.

## 2.0.18

- Use a hosting friendly five minute cron schedule and an eleven minute worker heartbeat window.
- Anchor the next batch time to the start of the previous batch so the next cron tick is not skipped.

## 2.0.17

- Display the installed shop's cron schedule and command in admin for the owner or hosting helpdesk.
- Explain clearly that manual Send selected works when cron is absent.

## 2.0.16

- Added a worker heartbeat. Start is available only after the cron worker has checked in within three minutes.
- Repaired the catalog CLI worker's image and template paths, and registered the plugin email template for catalog mail.
- Migrated existing queue tables on upgrade and paused an active run for delivery review.
- Rechecked order eligibility before each queued send, including status, timing, previous sends, opt-outs, and remaining unreviewed products.
- Filtered reviewed items before applying the per-email product limit.
- Escaped customer and product text on the review page and validated review requests.
- Added manual-send result counts and prevented manual sends while a scheduled run is paused.

## 2.0.15

- Added administrator-started scheduled sending, with up to 10 reminders every 5 minutes using a PHP CLI cron task.
- Added persistent queue progress, Stop, and fail-safe pauses for interrupted or failed sends.
- Escaped customer and product details in the admin list and guarded duplicate plugin constants.
- Retained manual one-batch sending and existing reminder history.

## 2.0.14

- Added direct-access guards to internal storefront data, observer, page-loader, and PHP-generated JavaScript files.
- Added a session security token to review and reminder-preference AJAX mutations.
- Restricted the AJAX endpoint to valid POST requests with JSON data and a matching session token.

## 2.0.13

- Added a live opt-out test that sends the store owner a signed link for the customer attached to the selected order.
- Added a customer opt-out status check and a restore button that removes only that customer's opt-out record.
- Hid the empty order packing list and stray remove button when no eligible order is selected.

## 2.0.12

- Replaced the newer page-body bridge with a Zen Cart 2.x-compatible observer that supplies the encapsulated My Reviews and opt-out template paths after normal template resolution.
- Added a 12px email-safe gap between the displayed subject and the test notice or message body.
- Normalized HTML entities in all editable email fields for both the configuration editor and generated HTML or plain-text messages, including values expanded by earlier saves.
- Preserved normal Enter-key line breaks from every editable body field in HTML and plain-text messages while keeping entered HTML safely escaped.

## 2.0.11

- Added Plugin Manager page-body bridges so Zen Cart 2.x loads the encapsulated My Reviews and opt-out templates instead of looking for core template files.
- Registered the plugin email template directory with Zen Cart's email service.
- Retained the configured store email logo while changing the review-reminder wrapper to a responsive 600px white layout.

## 2.0.10

- Decoded Zen Cart's HTML-safe URL separators before placing links in plain-text email bodies.
- Escaped HTML email URLs exactly once so query parameters such as `test=1` and signed opt-out tokens reach the storefront correctly.
- Added an explicit white message background and email-safe full-width wrapper around the left-aligned review content.

## 2.0.9

- Added an Available email shortcodes row directly above the editable email settings.
- Listed each shortcode and the fields where it works.
- Updated the documentation to use the same shortcode terminology shown in admin.
- Left-aligned the review content within Zen Cart's branded email wrapper and added email-safe product/image widths.
- Made emailed opt-out tokens independent of an order's historical email address so valid links work without a customer login.

## 2.0.8

- Made the test format switch change both the on-page preview and the sent test message.
- Replaced the admin-copy suffix with a request-scoped Zen Cart email-format observer.
- Send exactly one test message in the selected HTML or Plain text format.
- Leave real customer reminder format selection unchanged.

## 2.0.7

- Send store-owner test messages through Zen Cart's admin-copy email path.
- Make test sends honor the configured admin HTML email format instead of looking for a customer preference belonging to the store-owner address.
- Keep real reminders tied to the actual recipient customer's saved email preference.
- Added an HTML or Plain text switch to the store-owner test-send controls.

## 2.0.6

- Added modern array-based storefront language files for the review and opt-out pages.
- Fixed the undefined `NAVBAR_TITLE` fatal error on supported Zen Cart versions that require array language files.
- Kept the legacy language files for compatibility with earlier supported Zen Cart versions.

## 2.0.5

- Replaced the omitted test opt-out text with a safe, clickable opt-out test URL.
- Added a test response on the real opt-out page that confirms routing without changing customer preferences.
- Prevented mail clients from combining the review URL with adjacent opt-out test text.

## 2.0.4

- Corrected Zen Cart email-result handling so successful test sends display success.
- Corrected reminder logging so a successfully sent customer email is recorded and a failed send is not.
- Added a configurable maximum reminders per batch, defaulting to 10, for high-volume shops.
- Corrected generated review and opt-out URLs so Zen Cart does not create a duplicated `main_page` parameter.
- Guarded the customer review page when no customer session exists.

## 2.0.3

- Added an admin preview that renders a reminder from any real order without sending it.
- Added a test send to the store owner address without contacting the customer or recording the order as contacted.
- Removed the working customer opt-out link from previews and test messages.
- Added clear success and error feedback for email inspection actions.

## 2.0.2

- Renamed the confusing Eligible date window setting to How far back to look.
- Rewrote its description to explain exactly how it combines with the waiting period.
- Changed every editable email field from a single-line input to a multiline textarea.
- Replaced the deprecated hand-built admin page head with Zen Cart's current admin_html_head.php loader.

## 2.0.1

- Added Zen Cart 2.2 language-array files for the Tools page and both admin menu labels.
- Added the proven admin extra-datafile filename fallback.
- Hardened runtime self-repair for missing Configuration and Tools menu registrations.
- Removes obsolete menu registrations during upgrade before confirming the current pages.

## 2.0.0

- Converted the loose-file package to a self-contained Plugin Manager release.
- Added editable review-reminder wording in the plugin configuration.
- Added signed one-click opt-out links that do not require customer login.
- Simplified the administrator workflow to review and send selected reminders.
- Added runtime repair for missing Configuration and Tools menu registrations.
- Preserved existing send history and opt-out records during migration.
- Added current documentation and PHP compatibility checks.

## 1.0.4

- Updated the legacy package for PHP 8 and Zen Cart 2.0.1.
- Legacy documentation and SQL are retained under `docs/archive` for reference only.
