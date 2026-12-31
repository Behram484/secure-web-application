<?php

/**
 * Email Configuration
 *
 * Secrets are read from environment variables so that no credential is
 * committed to the repository. Copy mail_config.example.php for the full list
 * of variables, set them in your environment (or a local .env that is not
 * committed), and leave this file as is.
 *
 * For Gmail SMTP:
 * 1. Enable 2-Step Verification in your Google Account
 * 2. Generate an App Password: https://myaccount.google.com/apppasswords
 * 3. Set SMTP_USERNAME and SMTP_PASSWORD in your environment (16-char app
 *    password, no spaces). Never paste it into this file.
 */

$env = static function (string $key, string $default = '') {
    $value = getenv($key);
    return $value !== false ? $value : $default;
};

return [
    // SMTP Settings
    'smtp_host'       => $env('SMTP_HOST', 'smtp.gmail.com'),  // Gmail SMTP server
    'smtp_port'       => (int) $env('SMTP_PORT', '587'),       // TLS port (use 465 for SSL)
    'smtp_username'   => $env('SMTP_USERNAME'),                // Your Gmail address
    'smtp_password'   => $env('SMTP_PASSWORD'),               // 16-character app password, from the environment
    'smtp_encryption' => $env('SMTP_ENCRYPTION', 'tls'),      // 'tls' or 'ssl'

    // Email Settings
    'from_email'      => $env('MAIL_FROM_EMAIL', $env('SMTP_USERNAME')),  // Sender email (usually same as username)
    'from_name'       => $env('MAIL_FROM_NAME', 'Secure Web Application'), // Sender display name

    // Application Settings
    'app_url'         => $env('APP_URL', 'http://localhost:8080'),  // Your application URL (change for production)

    // Enable/Disable email sending (for development)
    'enabled'         => filter_var($env('MAIL_ENABLED', 'true'), FILTER_VALIDATE_BOOL),  // false shows the link instead of sending

    // Development mode: show link on page even when email is sent
    'dev_show_link'   => filter_var($env('MAIL_DEV_SHOW_LINK', 'false'), FILTER_VALIDATE_BOOL),
];
