<?php

declare(strict_types=1);

namespace ChocolateFactory\Snacks;

use ChocolateFactory\Snack;

/**
 * Шоколадный трюфель.
 */
final class TruffleCube extends Snack
{
    protected function getCutStyle(): string
    {
        return 'кубиками';
    }
}
