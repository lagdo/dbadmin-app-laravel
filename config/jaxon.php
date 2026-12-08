<?php

return [
    'app' => [
        'metadata' => [
            'cache' => [
                'enabled' => true,
                'dir' => storage_path('dbadmin/attributes'),
            ],
        ],
        'assets' => [
            'export' => true,
            'minify' => true,
            'uri' => '/dbadmin/app',
            'dir' => public_path('/dbadmin/app'),
            // 'file' => 'dbadmin-0.16.0',
            'include' => [
                'dialog_code' => false,
            ],
        ],
        'dialogs' => [
            // The dialogs libraries are defined in the dbadmin/services/template.php file.
            'lib' => [
                'use' => ['bootstrap5', 'bulma', 'sweetalert', 'cute', 'notyf'],
            ],
        ],
        'upload' => [
            'enabled' => false,
        ],
    ],
    'lib' => [
        'core' => [
            'debug' => [
                'on' => false,
                'verbose' => false,
            ],
            // 'request' => [
            //     'uri' => '',
            // ],
            'prefix' => [
                'class' => '',
            ],
        ],
        'js' => [
            'lib' => [
                'uri' => '/jaxon/lib-5.2.5',
            ],
        ],
    ],
];
