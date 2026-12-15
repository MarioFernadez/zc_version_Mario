<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Configuración endurecida para ZonaCompras (web + clientes móviles).
    | Las apps nativas (React Native / Expo / Android / iOS) no envían cabecera
    | Origin en peticiones nativas; los esquemas capacitor://, ionic:// y
    | orígenes de desarrollo web se permiten de forma controlada.
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'],

    'allowed_origins' => array_filter(array_map(
        'trim',
        explode(',', env(
            'CORS_ALLOWED_ORIGINS',
            'https://zc.soteweb.com,capacitor://localhost,ionic://localhost,http://localhost,http://localhost:3000,http://localhost:8081,http://localhost:8100'
        ))
    )),

    'allowed_origins_patterns' => [
        '#^https://([a-z0-9-]+\.)?soteweb\.com$#',
        '#^exp://.*$#',
    ],

    'allowed_headers' => [
        'Accept',
        'Authorization',
        'Content-Type',
        'Origin',
        'X-Requested-With',
        'X-API-TOKEN',
        'X-Device-Name',
        'X-App-Version',
        'X-Platform',
        'Accept-Language',
    ],

    'exposed_headers' => [
        'X-RateLimit-Limit',
        'X-RateLimit-Remaining',
        'Retry-After',
    ],

    'max_age' => 86400,

    // False porque la app móvil usa Bearer Token stateless (Authorization: Bearer <token>)
    'supports_credentials' => false,

];
