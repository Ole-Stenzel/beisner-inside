<?php

return [

    /*
    | Microsoft-Anmeldung über Entra ID.
    | Die Werte kommen aus der App-Registrierung im Microsoft-365-Konto
    | und stehen nur in der .env-Datei auf dem Server – nie in GitHub.
    */
    'microsoft' => [
        'client_id' => env('MICROSOFT_CLIENT_ID'),
        'client_secret' => env('MICROSOFT_CLIENT_SECRET'),
        'tenant' => env('MICROSOFT_TENANT_ID'),
        'redirect' => env('MICROSOFT_REDIRECT_URI'),
    ],

];
