<?php

return [
    'app_name' => 'Konferencijų sistema',

    'nav' => [
        'conferences' => 'Konferencijos',
        'login' => 'Prisijungti',
        'logout' => 'Atsijungti',
    ],

    'conferences' => [
        'title' => 'Konferencijų sąrašas',
        'create' => 'Nauja konferencija',
        'edit' => 'Redaguoti konferenciją',
        'show' => 'Konferencijos peržiūra',
        'empty' => 'Konferencijų dar nėra.',

        'fields' => [
            'title' => 'Antraštė',
            'description' => 'Aprašas',
            'date' => 'Data',
            'address' => 'Adresas',
        ],

        'actions' => [
            'actions' => 'Veiksmai',
            'view' => 'Peržiūrėti',
            'edit' => 'Redaguoti',
            'delete' => 'Šalinti',
            'add' => 'Pridėti',
            'update' => 'Atnaujinti',
            'back' => 'Atgal',
        ],

        'messages' => [
            'created' => 'Konferencija sukurta.',
            'updated' => 'Konferencija atnaujinta.',
            'deleted' => 'Konferencija pašalinta.',
        ],

        'confirm_delete' => [
            'title' => 'Ar tikrai šalinti?',
            'text' => 'Šio veiksmo atšaukti nebus galima.',
            'confirm' => 'Taip, šalinti',
            'cancel' => 'Atšaukti',
        ],
    ],

    'auth' => [
        'title' => 'Prisijungimas',
        'email' => 'El. paštas',
        'password' => 'Slaptažodis',
        'submit' => 'Prisijungti',
        'failed' => 'Neteisingas el. paštas arba slaptažodis.',
        'logged_out' => 'Sėkmingai atsijungėte.',
    ],
];