<?php
require_once __DIR__ . '/session.php';

/**
 * Central library configuration.
 * Contains location, contact details and opening hours.
 */

$library = [

    'name' => 'The Athenæum',

    'slogan' => 'Where every story belongs.',

    'location' => 'Athens, Greece',

    'latitude' => 37.9838,

    'longitude' => 23.7275,

    'email' => 'info@athenaeum.example',

    'opening_hours' => [
        'Monday – Friday' => '09:00 – 20:00',
        'Saturday' => '10:00 – 17:00',
        'Sunday' => 'Closed'
    ]

];


/* Google Maps Directions URL */

$directionsUrl = 'https://www.google.com/maps/dir/?' .
    http_build_query([
        'api' => 1,
        'destination' => $library['latitude'] . ',' .
            $library['longitude'],
        'dir_action' => 'navigate'
    ]);
