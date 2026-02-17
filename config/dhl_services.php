<?php

return [
    /*
    |--------------------------------------------------------------------------
    | DHL Domestic Services (Germany)
    |--------------------------------------------------------------------------
    |
    | Online prices as of 2026. All dimensions in cm, weights in kg.
    | Girth formula: length + 2*width + 2*height (max 300 cm for all services)
    |
    */

    'max_girth' => 300,

    'services' => [
        [
            'id' => 'paeckchen_s',
            'name' => 'Päckchen S',
            'price' => 4.19,
            'max_weight' => 2,
            'max_length' => 35,
            'max_width' => 25,
            'max_height' => 10,
            'insured_value' => null,
            'tracking' => false,
        ],
        [
            'id' => 'paeckchen_m',
            'name' => 'Päckchen M',
            'price' => 5.19,
            'max_weight' => 2,
            'max_length' => 60,
            'max_width' => 30,
            'max_height' => 15,
            'insured_value' => null,
            'tracking' => false,
        ],
        [
            'id' => 'paket_2kg',
            'name' => 'DHL Paket 2 kg',
            'price' => 6.19,
            'max_weight' => 2,
            'max_length' => 60,
            'max_width' => 30,
            'max_height' => 15,
            'insured_value' => 500,
            'tracking' => true,
        ],
        [
            'id' => 'paket_5kg',
            'name' => 'DHL Paket 5 kg',
            'price' => 7.69,
            'max_weight' => 5,
            'max_length' => 120,
            'max_width' => 60,
            'max_height' => 60,
            'insured_value' => 500,
            'tracking' => true,
        ],
        [
            'id' => 'paket_10kg',
            'name' => 'DHL Paket 10 kg',
            'price' => 10.49,
            'max_weight' => 10,
            'max_length' => 120,
            'max_width' => 60,
            'max_height' => 60,
            'insured_value' => 500,
            'tracking' => true,
        ],
        [
            'id' => 'paket_31kg',
            'name' => 'DHL Paket 31,5 kg',
            'price' => 23.99,
            'max_weight' => 31.5,
            'max_length' => 120,
            'max_width' => 60,
            'max_height' => 60,
            'insured_value' => 500,
            'tracking' => true,
        ],
    ],
];
