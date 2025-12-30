<?php

return [

    'auth_url' => env('CERESTAG_AUTH_ENDPOINT', null),

    'domain_url' => env('CERESTAG_API_DOMAIN', null),

    'client_id' => env('CERESTAG_CLIENT_ID', null),

    'client_secret' => env('CERESTAG_CLIENT_SECRET', null),

    'grant_type' => 'client_credentials',

    'scope' => 'https://www.cerestag.com/ctms/tags.read',

    'versioned_tag_data' => [
        '64-4-0-2' => [
            'Location_Accuracy',
            'Grazing_Minutes',
            'Temperature',
            'NULL',
            'Latitude',
            'Longitude',
            'Ruminating_Minutes',
            'Walking_Minutes',
            'Other_Minutes',
        ],
        '63-3-0-2' => [
            'Location_Accuracy',
            'Activity_LatestHour',
            'Temperature',
            'NULL',
            'Latitude',
            'Longitude',
            'Activity_PreviousHour',
            'NULL',
            'NULL',
        ],
        '64-1-6-0' => [
            'Location_Accuracy',
            'Activity1',
            'Temperature',
            'NULL',
            'Latitude',
            'Longitude',
            'Activity2',
            'Activity3',
            'Activity4',
        ],
        '63-2-0-0' => [
            'Location_Accuracy',
            'Activity1',
            'Temperature',
            'NULL',
            'Latitude',
            'Longitude',
            'Activity2',
            'Activity3',
            'Activity4',
        ],
        '64-5-1-2' => [
            'Location_Accuracy',
            'Grazing_Minutes',
            'Temperature',
            'NULL',
            'Latitude',
            'Longitude',
            'Ruminating_Minutes',
            'Walking_Minutes',
            'Other_Minutes',
        ],
    ],

];
