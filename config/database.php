<?php

// Nur Ergänzungen zu den Laravel-Standards. Laravel führt die Verbindungen zusammen.
return [
    'connections' => [

        /*
        | LECTOR – NUR LESEN.
        | Eigene Verbindung mit einem Datenbankbenutzer, der ausschließlich
        | Leserechte hat (von CSB eingerichtet). Nie für Schreibzugriffe nutzen.
        | Treiber und Zugangsdaten stehen nur in der .env auf dem Server.
        */
        'lector' => [
            'driver' => env('LECTOR_DB_DRIVER', 'sqlsrv'),
            'host' => env('LECTOR_DB_HOST'),
            'port' => env('LECTOR_DB_PORT'),
            'database' => env('LECTOR_DB_DATABASE'),
            'username' => env('LECTOR_DB_USERNAME'),
            'password' => env('LECTOR_DB_PASSWORD'),
            'charset' => 'utf8',
            'prefix' => '',
            'trust_server_certificate' => env('LECTOR_DB_TRUST_CERT', false),
        ],

    ],
];
