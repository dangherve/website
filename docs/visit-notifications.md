# Visit alerts (Telegram / Discord)

This feature extends the existing analytics on dang.ovh. It uses your **existing geolocation lookup** and logs; no extra external geolocation API is called.

**New visit** = first site request in a browser session or a return after a 30-minute cooldown. Changing language, revisiting the same page, and navigating among project pages should not create separate alerts. Known bots and local test traffic are ignored. Session deduplication is not a unique-person count; different browsers or new sessions may create another alert.

## Telegram (recommended; free Bot API)

1. Open Telegram and speak with **@BotFather**; create a bot with /newbot.
2. Open your bot in Telegram and send **/start**.
3. Obtain the numeric chat ID from the bot's getUpdates endpoint, or your own Telegram bot tooling. Never publish the bot token.
4. Configure PHP's server environment (for example, with the PHP-FPM pool or web server environment):

    DANG_NOTIFY_ENABLED=1
    DANG_NOTIFY_PROVIDER=telegram
    DANG_TELEGRAM_BOT_TOKEN=<your private bot token>
    DANG_TELEGRAM_CHAT_ID=<your numeric chat ID>

Restart/reload PHP-FPM as appropriate. Confirm PHP can read the variables via getenv() (without printing them publicly).

## Discord (alternative)

Create an incoming webhook in a Discord channel and configure:

    DANG_NOTIFY_ENABLED=1
    DANG_NOTIFY_PROVIDER=discord
    DANG_DISCORD_WEBHOOK_URL=https://discord.com/api/webhooks/<id>/<secret>

The webhook URL is a secret: never publish or commit it.

## Options

- DANG_NOTIFY_COOLDOWN=1800 — minimum seconds before another alert for that session.
- DANG_NOTIFY_ENABLED=0 — disable without changing code.
- Supports **JSONL or MariaDB**, because it uses the existing analytics record before/after storage.

Notifications are queued for the PHP request shutdown phase and have a short HTTP timeout; this is not a persistent background queue. If the provider is unavailable, an individual message can be lost. No API calls are made until enabled.

Example message:

    New visit on dang.ovh
    Time: 2026-10-22T13:05:00+00:00 (UTC)
    Approx. location: Montréal, Québec, Canada
    Page: /
    Language: EN

**Privacy:** Messages do not include IP addresses, visitor hashes, referrers, user agents, or URL query parameters. Only approximate city, region, country and page path are sent to the chat provider. Update your published privacy notice to mention Telegram/Discord as a recipient of these coarse visit details before enabling.

## Safety checks

    php -l includes/visit_notifications.php
    php -l config/visit_notifications.php
    php -l includes/visit_logger.php
    php -d zend.assertions=1 -d assert.exception=1 tests/visit_notifications_test.php

No WhatsApp implementation is included: WhatsApp Cloud API usually requires a Meta Business configuration and approved outbound templates, while Telegram and Discord accept straightforward server-to-chat alerts.
