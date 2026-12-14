<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use ChocolateShop\ShopChocolateFactory;

$factory = new ShopChocolateFactory();

foreach (['bar', 'truffle', 'wafer', 'caramel', 'nut', 'fruit'] as $type) {
    $factory->orderSnack($type);
    echo str_repeat('-', 40) . PHP_EOL;
}
