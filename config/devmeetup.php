<?php

return [
    /*
    | Коды приглашения для регистрации администраторов и спикеров на /register.
    | Пользователь, указавший код администратора, получает роль admin,
    | код спикера — роль speaker. Без кода создаётся обычный участник без доступа к панели.
    */
    'invite_codes' => [
        'admin' => env('DEVMEETUP_ADMIN_INVITE_CODE'),
        'speaker' => env('DEVMEETUP_SPEAKER_INVITE_CODE'),
    ],

    // Префикс номера билета: DM42-0184
    'ticket_prefix' => 'DM',
];
