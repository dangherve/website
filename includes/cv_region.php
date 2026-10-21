<?php

declare(strict_types=1);

/**
 * Americas is always the default, independent of the site language.
 * Only a recognized European country should switch to Europe.
 *
 * The IP address is used by the existing geolocation helper and is not
 * persisted here. See includes/visit_logger.php for privacy details.
 */
function dangovh_detect_cv_region(string $countryCode): string
{
    $countryCode = strtoupper(trim($countryCode));
    $europe = [
        'AD','AL','AT','BA','BE','BG','BY','CH','CY','CZ','DE','DK','EE','ES',
        'FI','FO','FR','GB','GI','GR','HR','HU','IE','IS','IT','LI','LT','LU',
        'LV','MC','MD','ME','MK','MT','NL','NO','PL','PT','RO','RS','RU','SE',
        'SI','SK','SM','TR','UA','VA','XK',
    ];

    return in_array($countryCode, $europe, true) ? 'eu' : 'na';
}

function dangovh_selected_cv_region(array $config): string
{
    // Never accept an untrusted country or region override from a query string.
    $ip = dangovh_get_client_ip();
    $geo = dangovh_fetch_geolocation($ip, $config);
    return dangovh_detect_cv_region((string) ($geo['country_code'] ?? ''));
}
