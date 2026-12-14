<?php

declare(strict_types=1);

namespace ChocolateShop\Snacks;

use ChocolateFactory\Snack;

/**
 * Трюфель с фруктовой начинкой.
 */
final class FruitTruffle extends Snack
{
    protected function getCutStyle(): string
    {
        return 'кубиками';
    }
}
