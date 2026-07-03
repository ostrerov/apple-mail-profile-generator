<?php

/*
 * Почтовые серверы задаются только через .env: список ключей в MAIL_SERVERS
 * (через запятую), параметры каждого сервера — с префиксом из ключа в верхнем
 * регистре (mp -> MP_IMAP_HOST и т.д.). После правки .env на проде необходимо
 * перезапустить `php artisan config:cache`.
 */

$servers = [];

foreach (array_filter(array_map('trim', explode(',', (string) env('MAIL_SERVERS', '')))) as $key) {
    $prefix = strtoupper(str_replace('-', '_', $key));

    $servers[$key] = [
        'label' => env("{$prefix}_LABEL", $key),
        'organization' => env("{$prefix}_ORGANIZATION", env("{$prefix}_LABEL", $key)),
        'identifier_prefix' => env("{$prefix}_IDENTIFIER", "generated.mailprofile.{$key}"),
        'login_domain' => env("{$prefix}_LOGIN_DOMAIN"),
        'email_domain' => env("{$prefix}_EMAIL_DOMAIN"),
        'imap' => [
            'host' => env("{$prefix}_IMAP_HOST"),
            'port' => (int) env("{$prefix}_IMAP_PORT", 143),
            'ssl' => (bool) env("{$prefix}_IMAP_SSL", false),
        ],
        'smtp' => [
            'host' => env("{$prefix}_SMTP_HOST", env("{$prefix}_IMAP_HOST")),
            'port' => (int) env("{$prefix}_SMTP_PORT", 587),
            'ssl' => (bool) env("{$prefix}_SMTP_SSL", false),
        ],
        'verify_credentials' => (bool) env("{$prefix}_VERIFY", true),
        'signing' => [
            'certificate' => env("{$prefix}_SIGN_CERT"),
            'private_key' => env("{$prefix}_SIGN_KEY"),
            'ca_bundle' => env("{$prefix}_SIGN_CA"),
        ],
    ];
}

return [
    'servers' => $servers,
];
