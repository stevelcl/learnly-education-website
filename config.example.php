<?php

return [
    'DB_HOST' => 'your-server.mysql.database.azure.com',
    'DB_PORT' => '3306',
    'DB_NAME' => 'learnly',
    'DB_USER' => 'your_username',
    'DB_PASS' => 'your_password',
    'DB_SSL' => true,
    // Optional absolute path to a trusted CA certificate for Azure MySQL.
    'DB_SSL_CA' => '',
    // Required to deliver password-reset links in a deployed environment.
    'MAIL_FROM' => 'no-reply@example.com',
];
