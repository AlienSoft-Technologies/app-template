<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Permissions
    |--------------------------------------------------------------------------
    |
    | The complete list of permissions available within an organisation. These
    | are created globally (guard scoped) and assigned to organisation-scoped
    | roles via the matrix below.
    |
    */

    'permissions' => [
        'view organisation',
        'update organisation',
        'delete organisation',
        'manage members',
        'manage roles',
        'view payments',
        'record payments',
        'view reports',
    ],

    /*
    |--------------------------------------------------------------------------
    | Roles
    |--------------------------------------------------------------------------
    |
    | The default roles provisioned for every new organisation, mapped to the
    | permissions each role is granted. Use the wildcard '*' to grant every
    | permission. Roles are scoped per organisation (spatie teams feature).
    |
    */

    'roles' => [
        'Owner' => ['*'],

        'Admin' => [
            'view organisation',
            'update organisation',
            'manage members',
            'manage roles',
            'view payments',
            'record payments',
            'view reports',
        ],

        'Manager' => [
            'view organisation',
            'manage members',
            'view payments',
            'record payments',
            'view reports',
        ],

        'Agent' => [
            'view organisation',
            'view payments',
            'record payments',
        ],

        'Viewer' => [
            'view organisation',
            'view payments',
            'view reports',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Branding
    |--------------------------------------------------------------------------
    |
    | Expected shapes for the document branding images. Ratios are width ÷
    | height, sized for the header and footer bands of an A4 page (210mm
    | wide). Uploads may deviate from the ratio by the given tolerance. The
    | recommended sizes are surfaced as hints in the branding settings UI.
    |
    */

    'branding' => [
        'letterhead' => [
            'ratio' => 5.0, // ≈ full A4 width × 42mm tall
            'width' => 2000, // px width of the cropped upload
            'recommended' => '2000 × 400 px (5:1)',
        ],

        'footer' => [
            'ratio' => 8.0, // ≈ full A4 width × 26mm tall
            'width' => 2000, // px width of the cropped upload
            'recommended' => '2000 × 250 px (8:1)',
        ],

        'ratio_tolerance' => 0.2,
    ],

];
