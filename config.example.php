<?php
// Copy to config.local.php (not committed) and fill in, or set the same names as environment variables.
return [
    'DB_HOST' => 'localhost',
    'DB_USER' => 'root',
    'DB_PASS' => '',
    'DB_NAME' => 'ems',

    // Encrypts the merchants' payment keys in the database. Make one: php -r "echo bin2hex(random_bytes(32));"
    'APP_KEY' => '',

    // Customer sign-in: Firebase console, Project settings, Your apps, Web app
    'FIREBASE_API_KEY' => '',
    'FIREBASE_AUTH_DOMAIN' => '',
    'FIREBASE_PROJECT_ID' => '',
    'FIREBASE_APP_ID' => '',

    // Admin sign-in: https://www.google.com/recaptcha/admin (v2 checkbox). Leave empty to skip while developing.
    'RECAPTCHA_SITE_KEY' => '',
    'RECAPTCHA_SECRET_KEY' => '',

    // E-mail (invoices, one-time codes). For Gmail use an app password.
    'SMTP_EMAIL' => '',
    'SMTP_PASSWORD' => '',
];
