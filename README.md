# Products Review Reminder for Zen Cart

**Download the install ZIP:** [ProductsReviewReminder-v2.0.27.zip](https://www.zen-cart.com/plugins/products-review-reminder-vb2148). Extract the ZIP and merge the contents of `catalog/` into your store root. Use Plugin Manager to install or upgrade. Do not uninstall first.

Includes Zen Cart 2.0.2, 2.1.1 and 2.2.3. Use PHP 8.6 only on a compatible Zen Cart release.


Products Review Reminder helps a shop owner find eligible completed orders and send customers a request for honest product feedback. Version 2.0.27 is maintained by Melanie Prough of [PRO-Webs, Inc.](https://pro-webs.net/).

Manual sending is the default and needs no cron task or shop root file. An optional connector enables scheduled sending after an administrator starts a run. It requires a request every five minutes from cPanel or an external cron service.

## Features

- Lists orders after a configurable order status and waiting period.
- Excludes orders already contacted and customers who opted out.
- Sends selected orders with the manual button, or continues a scheduled run only after an administrator clicks Start sending.
- Can queue the currently eligible orders after an administrator clicks Start sending, then send up to 10 every 5 minutes until the queue is empty.
- Limits each displayed and manually submitted batch to a configurable number of reminders, 10 by default.
- Lets the shop owner edit this plugin's subject, greeting, introduction, product question, review link text, and closing in Zen Cart admin.
- Provides HTML and plain-text email content.
- Previews a reminder using any real order without sending or recording it.
- Sends a test copy to the store owner without contacting the customer or recording the order.
- Sends an optional live opt-out test to the store owner using a selected customer's signed link.
- Checks that customer's opt-out status and restores the customer after testing.
- Links directly to each purchased product and asks for confirmation before stopping reminders.
- Protects review and reminder-preference changes with the customer's Zen Cart session security token.
- Installs through Zen Cart Plugin Manager without core-file changes.

## Compatibility

- Zen Cart 2.0.x, 2.1.x, and 2.2.x
- PHP 8.0 through 8.6, within the PHP versions supported by the installed Zen Cart release

## Installation

1. Back up the shop files and database.
2. Copy the production ZIP's `catalog/zc_plugins` directory into the shop root. The optional scheduled connector is in `optional-cron/` and is not needed for manual sending.
3. In Zen Cart admin, open **Modules > Plugin Manager**.
4. Install the newest **Products Review Reminder** version.
5. Open **Configuration > Products Review Reminder** to choose eligibility rules and edit the reminder wording.
6. Open **Tools > Products Review Reminder** to review eligible orders and send selected reminders.
7. If you choose optional scheduled sending, install the separate connector and configure either scheduled option described below. The manual button works without cron. If the worker heartbeat is missing, the admin page shows a notice explaining that scheduled sending is unavailable while manual sending remains available.

The email fields affect only review reminders sent by this plugin. They do not alter Zen Cart's other email templates.

## Email shortcodes

The Configuration page lists the available email shortcodes. The subject, greeting, introduction, and closing accept `{customer_name}`, `{store_name}`, and `{order_number}`. Copy them exactly, including the braces. Product information, review URLs, and opt-out URLs are protected functional content.

Press Enter in any editable body-text field to create a line break in both HTML and plain-text email. Do not enter `<br>`; HTML entered in these fields is intentionally displayed as text. Email subjects cannot contain line breaks, so returns in the subject are converted to spaces.

## Upgrade from 1.0.4

1. Back up the shop files and database.
2. Manually remove the old loose plugin files.
3. Do not run the legacy `uninstall.sql`.
4. Do not delete or empty the `addon_review_reminder_log` or `addon_review_reminder_optout` database tables.
5. Copy the production ZIP's `catalog/zc_plugins` directory into the shop root. Install the separate connector only if choosing scheduled sending.
6. Install version 2.0.27 through **Modules > Plugin Manager**.
7. Confirm the settings under **Configuration > Products Review Reminder** before sending a reminder.

The installer reuses both existing database tables so previous send history and customer opt-outs remain effective. It recognizes the former configuration group, migrates supported waiting-period, date-window, and maximum-product settings, and replaces the legacy menu registrations. Existing MyISAM tables can remain MyISAM; new installations create the tables with InnoDB.

## Configuration

- **Trigger order status** starts the waiting period when an order reaches the selected status.
- **Waiting period** is the number of days the plugin waits after that status change.
- **How far back to look** is the additional eligibility window after the waiting period. A waiting period of 14 days and a lookback of 30 days includes orders that reached the trigger status 14 to 44 days ago.
- **Maximum products per email** limits the products shown in each reminder. Use `0` for no limit.
- **Maximum reminders per batch** limits the eligible orders displayed and processed at once. The default is 10.
- The six email wording fields control only this plugin's reminder content.

## Preview and test email

Open **Tools > Products Review Reminder**. In **Inspect an email**, enter any real order number. The order does not need to be inside the eligibility window.

- **Preview email** renders the message in admin without sending it.
- **Send test to store owner** sends the rendered message to `STORE_OWNER_EMAIL_ADDRESS`. In Zen Cart admin, this is **Configuration > Email Options > Email Address (sent FROM)**.

Preview and test actions do not contact the customer or add a reminder-log record. They use the order's customer name and products so the result matches a real reminder closely. The test email includes a safe opt-out test link that confirms the page works without changing any customer preferences.

For a complete opt-out test, choose an order for a customer record you can safely change and click **Send live opt-out test**. The message is sent only to the store owner, but its signed link represents the selected order's customer. Open the link in a separate browser session and choose **Opt Out** to record the preference. Opening the link alone changes nothing. Return to the same admin panel and click **Check customer status** to confirm the database change, then click **Restore customer opt-in** to remove only that customer's opt-out record.

The test panel includes an HTML or Plain text format switch. It changes both the on-page preview and the single test message sent to the store owner. A request-scoped email observer applies that choice only to this plugin's test message. The selected order customer's email preference applies only when a real reminder is sent to that customer.

## Customer opt-outs

A customer can follow a new reminder link and choose **Opt Out** without signing in. Opening the page, including by a mail scanner, does not change the preference. A customer signed into a different account must switch accounts or use a separate session. If a link is rejected, follow the My Reviews link and sign in to the correct account. Choose Opt out of product review reminders and confirm. Customers who have already opted out can sign up again there.

Starting with 2.0.26, the plugin creates a private signing key at installation or upgrade. Keep it in the database backup. Routine upgrades retain it. Changes to the store email or database password do not invalidate new links. Older links require signing in to the matching account and confirming. If you uninstall and reinstall, the key changes. Customers can always use My Reviews to manage their preferences.

## Translations

Use the arrays in the plugin's admin and catalog `includes/languages/english/defaults/` folders as references. Put translated page files in your corresponding language directory using the same filenames. Menu translations belong in your admin language's `extra_definitions/` directory. Missing labels use English.

## Sending batches

**Maximum reminders per batch** controls how many eligible orders appear and can be sent during one manual submission. The default is 10. After a successful manual batch, the next eligible orders appear. The scheduled run sends at most 10 per interval.

## Scheduled sending

This feature is fully optional. Manual sending and the encapsulated plugin work without cron. For scheduled sending, copy `products_review_reminder_worker.php` from `optional-cron/` into the shop root. Open **Tools > Products Review Reminder** to copy either the private HTTPS GET URL for an external cron service or the cPanel curl command that calls the same HTTPS URL. Schedule one option every five minutes (`*/5 * * * *`). Keep the HTTPS URL confidential because it contains the access key. The stable entry point stays the same across plugin upgrades.

The cPanel command uses `curl` to call the private HTTPS URL. Do not use the older `PRR_STORE_URL=... php ...` command. The worker accepts only requests with the installed access key. The scheduled request runs every five minutes and sends one batch of up to 10 per invocation. Starting a run queues only orders eligible at that moment. New orders require another Start after the current run finishes. Stop prevents further batches, although a batch already underway may finish. The page shows the latest worker heartbeat and sent, pending, skipped, and failed counts. Start is enabled only when the worker has checked in within eleven minutes. If the heartbeat stops, inspect the cron task and server logs. A send failure or interrupted send pauses the run for investigation, so an uncertain delivery is never retried automatically. Manual sending is blocked during an active run and while a delivery is unresolved.

### Recover a paused run

Check the mail service logs for each order shown in Tools > Products Review Reminder. Choose **Already delivered** only if delivery is confirmed. This records the contact and prevents another reminder. Choose **Not delivered - allow retry** only after confirming that the message did not go out. Neither choice sends email. If delivery is uncertain, leave it unresolved. After all decisions, choose **Start sending** to build a new list of eligible orders. For a paused run without uncertain orders, use **Stop sending** before restarting.

Disabling the plugin prevents the worker from sending. Use Stop before disabling if you do not want an unfinished run to resume when re-enabled.

Upgrading from 2.0.15 migrates the queue table in place. An active run is paused for delivery review during upgrade. The queue tables hold run state. The existing reminder log and customer opt-out tables are preserved during upgrades. Uninstall removes the queue tables but preserves the reminder log and opt-outs. If scheduled sending was enabled, remove its cron task and the optional shop root `products_review_reminder_worker.php` file when uninstalling.

## Uninstall

Plugin Manager removes plugin registration and settings. Reminder history and customer opt-outs remain to prevent accidental repeat email and data loss.

The retained tables are:

| Table | Purpose | Removed on uninstall |
| --- | --- | --- |
| `addon_review_reminder_log` | Records orders successfully sent a reminder | No |
| `addon_review_reminder_optout` | Records customers who declined future reminders | No |
| `addon_review_reminder_job` | Holds the current scheduled run | Yes |
| `addon_review_reminder_queue` | Holds queued orders and progress | Yes |

The actual table names include the shop's configured database prefix. Remove these tables manually only when their history is no longer needed.

## Troubleshooting

- If the signing key is missing or invalid, restore PRR_OPTOUT_SIGNING_KEY from the store database backup before resuming sends. Never publish the key. Customers can still opt out through My Reviews.

- If neither admin menu appears after installation, sign out of Zen Cart admin and sign back in. The plugin also repairs missing menu registrations during admin startup.
- If a test message is plain text, confirm the format selected in the inspection panel. Real reminders continue to honor the recipient customer's Zen Cart email preference.
- If an opt-out test link includes `test=1`, it is the safe routing test and cannot change a customer record. Use **Send live opt-out test** for the complete database test.
- If the eligible-order list is empty, confirm the trigger status, waiting period, lookback window, prior reminder history, and customer opt-out status.

## Documentation

- [2.0.27 release notes](docs/RELEASE_2.0.27.md)
- [2.0.26 release notes](docs/RELEASE_2.0.26.md)
- [2.0.25 release notes](docs/RELEASE_2.0.25.md)
- [2.0.24 release review](docs/RELEASE_2.0.24.md)
- [Change history](CHANGELOG.md)
- [Security policy](SECURITY.md)
- [License](LICENSE)

## Support

For free support and bug reports, use the [Products Review Reminder support thread, #199329](https://www.zen-cart.com/threads/199329). Send security concerns privately as described in SECURITY.md. Installation, configuration, and customization are not included with free distribution.

See the [Zen Cart plugin listing](https://www.zen-cart.com/plugins/products-review-reminder-vb2148) and the [GitHub repository](https://github.com/mprough/Products-Review-Reminder-for-Zen-cart).

## License

GNU General Public License version 2. See [LICENSE](LICENSE). This free software is provided without warranty. Installation, configuration, and customization are not included.

## Credits

Originally created by Will Vasconcelos. Modern Plugin Manager packaging, maintenance, compatibility work, testing tools, documentation, and current releases are by Melanie Prough, [PRO-Webs, Inc.](https://pro-webs.net/).
