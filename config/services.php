<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],
    'oracle' => [
        'region' => env('OCI_REGION', 'me-jeddah-1'),
        'namespace' => env('OCI_NAME_SPACE', 'axr4y4gu4xy8'),
        'access_key' => env('OCI_ACCESS_KEY', '37a8b3d272ff73ee6ca5396b12028aea460860b6'),
        'secret_key' => env('OCI_SECRET_KEY', 'FpynsGYuuMx6CXW8lAXbkrYmtefngThvBt4QzkTu2v0='),
        'bucket' => env('OCI_BUCKET_NAME', 'idoapp-bucket'),
        'url' => env('OCI_DOMAIN_URL', 'https://objectstorage.me-jeddah-1.oraclecloud.com/n/axr4y4gu4xy8/b/idoapp-bucket/o/'),
        'ociUploading' => env('OCI_UPLOADING', 'https://ocidemo.beetleware.com/api/upload-file'),

    ],

    'payment' => [
        'base_url' => env('PAYMENT_SERVICE_URL', 'http://localhost'),
        'api_key' => env('PAYMENT_SERVICE_KEY', ''),
        'timeout' => env('PAYMENT_SERVICE_TIMEOUT', 10),
        'local_project_id' => env('PAYMENT_LOCAL_PROJECT_ID', 1),
    ],

];
