<?php

declare(strict_types=1);

namespace ChocolateFactory\Snacks;

use ChocolateFactory\Snack;

/**
 * Шоколадная плитка.
 */
final class ChocolateBar extends Snack
{
    protected function getCutStyle(): string
    {
        return 'плитками';
    }
}
