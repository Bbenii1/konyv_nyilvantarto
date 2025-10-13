<?php

return [
    'default' => 'mysql', // Default database connection

    'connections' => [
        'mysql' => [
            'host' => 'https://db.szlonkaicloud.com/',
            
            'database' => 'book_database',
            'username' => 'root',
            'password' => 'SzlonkaiSQL12345',
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
        ],

        'sqlite' => [
            'database' => ':memory:',
        ],
    ],
];
