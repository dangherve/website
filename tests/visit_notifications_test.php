<?php
require __DIR__ . '/../includes/visit_notifications.php';

$config = [
    'enabled' => true,
    'provider' => 'telegram',
    'cooldown_seconds' => 1800,
    'skip_bots' => true,
    'skip_localhost' => true,
];
$browser = ['REMOTE_ADDR' => '192.0.2.9', 'HTTP_USER_AGENT' => 'Mozilla/5.0'];

assert(dangovh_should_notify_visit($config, $browser, [], 10000));
assert(!dangovh_should_notify_visit($config, $browser, ['dangovh_last_visit_alert' => 9990], 10000));
assert(dangovh_should_notify_visit($config, $browser, ['dangovh_last_visit_alert' => 8100], 10000));
assert(!dangovh_should_notify_visit($config, ['REMOTE_ADDR'=>'127.0.0.1','HTTP_USER_AGENT'=>'Mozilla'], [], 10000));
assert(!dangovh_should_notify_visit($config, ['REMOTE_ADDR'=>'192.0.2.1','HTTP_USER_AGENT'=>'Googlebot'], [], 10000));
$message = dangovh_visit_notification_message([
    'timestamp' => '2026-10-22T09:00:00+00:00',
    'city' => 'Montréal', 'country' => 'Canada', 'lang' => 'fr',
    'path' => '/?lang=fr&token=secret-data',
    'visitor_hash' => 'never-send-me',
]);
assert(str_contains($message, 'Montréal, Canada'));
assert(str_contains($message, 'Page: /'));
assert(str_contains($message, 'Language: FR'));
assert(!str_contains($message, 'secret-data'));
assert(!str_contains($message, 'never-send-me'));
assert(!dangovh_send_visit_notification('hi', ['provider'=>'telegram', 'telegram_bot_token'=>'', 'telegram_chat_id'=>'']));
echo "Visit notification tests passed\n";
