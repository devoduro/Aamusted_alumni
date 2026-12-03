# Speso SMS, dues pay links and reports

Same Speso integration as `drezwel_app` (one API key for SMS and Mobile Money collections).

## .env
```
SMS_PROVIDER=speso            # all existing SMS screens now go through Speso (remove to keep MNotify)
SPESO_API_KEY=
SPESO_SMS_SENDER_ID=USTED
SPESO_BASE_URL=https://business.speso.co/api/v1
SPESO_WEBHOOK_SECRET=         # create at business.speso.co/developer
SPESO_CALLBACK_URL="${APP_URL}/webhooks/speso"   # must be public https; on localhost the pay page polls instead
```
Set `APP_URL` to the real https domain: pay links are built from it.

## Scheduler (one cron entry)
`* * * * * cd /path/to/USTED_alumni && php artisan schedule:run >> /dev/null 2>&1`
- `dues:send` daily 08:00: sends pay links for plans whose next send date has arrived.
- `speso:reconcile` every minute: settles payments whose webhook never arrived.

## Admin
- **Dues & Pay Links** (sidebar, admin only): create a plan (amount, monthly or yearly, link sent monthly / quarterly / every 6 months / yearly, email and/or SMS), "Send now", resend or cancel invoices.
- **Print report**: `/admin/dues/report` for dues, contributions (donations + other payments) or both, by date, chapter and graduation year.
- **Announcements / Job opportunities**: "Send to alumni" by email and/or SMS.

## SMS credits purchase link

`/message-credits` shows a "Get purchase link" button. It creates (or reuses) one open-amount Speso payment link per user
(order_id `SMSTOPUP-<user id>`), and the payer chooses how much to pay. Speso's callback to `/webhooks/speso` turns each
completed payment into credits, once per `speso_reference`.

- `SMS_CREDITS_PER_GHS` (default 10): credits added per GHS 1 paid.
- The Callback URL on Speso's Developer page must point at `https://<your-domain>/webhooks/speso`, and `SPESO_WEBHOOK_SECRET` must match.
  On localhost the callback cannot arrive, so credits only appear on a public HTTPS server.
