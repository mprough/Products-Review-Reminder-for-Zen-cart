# Products Review Reminder 2.0.25

- Restore My Reviews, rating stars, written reviews and reminder preferences without customer-facing files in the shop root. Use the store's review approval setting and preserve existing comments when only the rating changes.
- Pause after failed or interrupted sends. Review uncertain orders in admin before retrying. Respect Stop, Plugin Manager status and the installed version. Separate worker locks by database and table prefix.
- Exclude fully reviewed orders before applying the batch limit and skip accounts set to receive no email.
- Use the bundled HTML email template and display store names containing ampersands correctly.
- Reject malformed tokens without conversion warnings. Use the store's local jQuery fallback and correct the My Reviews link for subfolders.

Back up the store. Upload the contents of catalog/ and use Upgrade in Plugin Manager. Keep earlier versions in place during upgrade. The optional scheduled connector is separate and is not required for manual sending. See the README for delivery recovery instructions.
