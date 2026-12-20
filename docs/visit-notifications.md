# Visit notifications: safe optional configuration

config/visit_notifications.php is included without credentials and is disabled by default.
To enable, set DANG_NOTIFY_ENABLED=1, DANG_NOTIFY_PROVIDER=telegram or discord, and the appropriate token/chat ID or webhook environment variables in PHP-FPM.
Missing config/visit_notifications.php or includes/visit_notifications.php no longer causes a fatal PHP error. Visits are still recorded by the analytics logger.
Never commit tokens to GitHub. The file only reads environment variables.
