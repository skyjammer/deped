<?php

use yii2mod\google\maps\markers\GoogleMaps;
use sjaakp\locator\Locator;
use ghabes\geocoder\Geocoder;

echo GoogleMaps::widget([
    'userLocations' => [
        [
            'location' => [
                'address' => 'Maya-Maya St, Longos, Malabon, 1470 Metro Manila, Philippines ',
            ],
            'htmlContent' => '<h4>Malabon HQ</h4><p>Main loft location</p>',
        ],
        [
            'location' => [
                'city' => 'Malabon City',
                'country' => 'Philippines',
            ],
            'htmlContent' => '<h4>QC Branch</h4><p>Secondary loft</p>',
        ],
        [
            'location' => [
                'lat' => 114.653216,
                'lng' => 1120.960564,
            ],
            'htmlContent' => '<h4>Manila</h4><p>Training site</p>',
        ],
    ],
    'googleMapsUrlOptions' => [
        'key' => 'AIzaSyAoPWRjAQujrAvUhL70nJBVFj9qQIFctVA',
        'language' => 'en',
        'version' => '3.1.18',
    ],
    'googleMapsOptions' => [
        'mapTypeId' => 'roadmap',
        'tilt' => 45,
        'zoom' => 10,
    ],
]);


?>


   


