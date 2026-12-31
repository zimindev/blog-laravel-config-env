<?php
config(['shop' => [
    'currency' => 'UAH',
    'delivery' => ['price' => 60, 'free_from' => 1000],
]]);

function delivery(int $sum): int
{
    return $sum >= config('shop.delivery.free_from') ? 0 : config('shop.delivery.price');
}

echo 'Delivery for 300:  ', delivery(300), ' ', config('shop.currency'), "\n";
echo 'Delivery for 1500: ', delivery(1500), "\n";
echo 'Unknown key:       ', config('shop.phone', 'not set'), "\n\n";

echo 'Name:        ', config('app.name'), "\n";
echo 'Environment: ', app()->environment(), "\n";
echo 'Debug:       ', config('app.debug') ? 'on' : 'off', "\n";
echo 'Database:    ', config('database.default'), "\n";
