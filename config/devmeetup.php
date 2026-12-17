<?php

return [
    /*
    | Коды приглашения для регистрации в панели администратора (/admin/register).
    | Пользователь, указавший код администратора, получает роль admin,
    | код спикера — роль speaker. Без кода регистрация в панели невозможна.
    */
    'invite_codes' => [
        'admin' => env('DEVMEETUP_ADMIN_INVITE_CODE'),
        'speaker' => env('DEVMEETUP_SPEAKER_INVITE_CODE'),
    ],

    // Префикс номера билета: DM42-0184
    'ticket_prefix' => 'DM',
];
