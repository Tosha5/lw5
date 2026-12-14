<?php

declare(strict_types=1);

namespace ChocolateFactory\Snacks;

use ChocolateFactory\Snack;

/**
 * Вафельный батончик в шоколаде.
 */
final class WaferSlice extends Snack
{
    protected function getCutStyle(): string
    {
        return 'кусочками';
    }
}
