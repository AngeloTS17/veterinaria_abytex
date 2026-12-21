<?php

return [
    'admin' => [
        'name' => (string) env('ADMIN_NAME', 'Administrador'),
        'email' => (string) env('ADMIN_EMAIL', 'admin@veterinariaabytex.com'),
        'password' => (string) env('ADMIN_PASSWORD', 'cambiar-clave'),
    ],
];
