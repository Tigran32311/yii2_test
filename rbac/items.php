<?php

return [
    'crud' => [
        'type' => 2,
        'description' => 'CRUD',
    ],
    'subscribe' => [
        'type' => 2,
        'description' => 'subscribe',
    ],
    'admin' => [
        'type' => 1,
        'ruleName' => 'userType',
        'children' => [
            'crud',
        ],
    ],
    'user' => [
        'type' => 1,
        'ruleName' => 'userType',
        'children' => [
            'subscribe',
        ],
    ],
];
