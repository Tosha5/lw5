<?php

declare(strict_types=1);

namespace ChocolateShop\Snacks;

use ChocolateFactory\Snack;

/**
 * Карамельная плитка.
 */
final class CaramelBar extends Snack
{
    protected function getCutStyle(): string
    {
        return 'плитками';
    }
}
