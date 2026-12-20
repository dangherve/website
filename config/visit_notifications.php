<?php
/** Optional notifications, disabled until configured in the PHP environment. */
return [
    'enabled' => in_array(strtolower((string) (getenv('DANG_NOTIFY_ENABLED') ?: '')), ['1', 'true', 'yes'], true),
    'provider' => strtolower((string) (getenv('DANG_NOTIFY_PROVIDER') ?: 'telegram')),
    'telegram_bot_token' => (string) (getenv('DANG_TELEGRAM_BOT_TOKEN') ?: ''),
    'telegram_chat_id' => (string) (getenv('DANG_TELEGRAM_CHAT_ID') ?: ''),
    'discord_webhook_url' => (string) (getenv('DANG_DISCORD_WEBHOOK_URL') ?: ''),
    'cooldown_seconds' => max(60, (int) (getenv('DANG_NOTIFY_COOLDOWN') ?: 1800)),
    'skip_bots' => true,
    'skip_localhost' => true,
];
