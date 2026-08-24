<?php

return [
    'postman_collection' => base_path('docs/api/v1/Aliensoft-V1.postman_collection.json'),

    'groups' => [
        [
            'title' => 'Authentication',
            'pages' => [
                ['slug' => '', 'file' => 'README.md', 'title' => 'Overview'],
                ['slug' => 'login', 'file' => 'v1/login.md', 'title' => 'Login'],
                ['slug' => 'profile', 'file' => 'v1/profile.md', 'title' => 'Profile'],
                ['slug' => 'logout', 'file' => 'v1/logout.md', 'title' => 'Logout'],
            ],
        ],
        [
            'title' => 'Organisations',
            'pages' => [
                ['slug' => 'organisations', 'file' => 'v1/organisations.md', 'title' => 'List organisations'],
            ],
        ],
    ],
];
