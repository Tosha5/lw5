<?php

declare(strict_types=1);

namespace ChocolateShop\Snacks;

use ChocolateFactory\Snack;

/**
 * Ореховые кластеры в шоколаде.
 */
final class NutCluster extends Snack
{
    protected function getCutStyle(): string
    {
        return 'кусочками';
    }
}
