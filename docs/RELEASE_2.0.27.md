# Products Review Reminder 2.0.27

- My Reviews now lets customers stop reminders or sign up again, even with no eligible products. A damaged or outdated link leads to My Reviews. Sign in to the account that received the reminder, select Opt out of product review reminders, then confirm.
- Opening an email link alone changes nothing. If the signing key is unavailable, customers can still manage reminders in their account. Sending is blocked and scheduled runs pause until the store owner restores the key.
- Live opt-out tests require an order with a customer account.
- Show an already-reviewed product when its individual reminder link is opened.
- Exclude deleted products from My Reviews, use the order name when a translation is missing and save review text in the current language. Warn before saving unsupported characters on legacy review tables.

Back up the store and database. Upload the contents of catalog/ and upgrade through Plugin Manager without uninstalling. Keep the optional cron connector if already installed. Upgrades preserve the signing key, reminder history and opt-outs. Uninstalling removes the signing key, so previously emailed links require the My Reviews route after reinstalling.
