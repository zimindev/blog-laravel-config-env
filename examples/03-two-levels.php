<?php

return [
    'currency' => 'UAH',
    'delivery' => [
        'price' => 60,
        'free_from' => (int) env('SHOP_FREE_FROM', 1000),
    ],
];
