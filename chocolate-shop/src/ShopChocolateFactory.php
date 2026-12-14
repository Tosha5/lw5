<?php

declare(strict_types=1);

namespace ChocolateShop;

use ChocolateFactory\ChocolateFactory;
use ChocolateFactory\Snack;
use ChocolateShop\Snacks\CaramelBar;
use ChocolateShop\Snacks\FruitTruffle;
use ChocolateShop\Snacks\NutCluster;

/**
 * Фабрика магазина: добавляет собственные виды сладостей,
 * остальные типы создаёт базовая фабрика.
 */
class ShopChocolateFactory extends ChocolateFactory
{
    protected function createSnack(string $type): Snack
    {
        return match ($type) {
            'caramel' => new CaramelBar('Карамельная плитка', 'молочный шоколад', ['карамель', 'соль']),
            'nut' => new NutCluster('Ореховый кластер', 'горький шоколад', ['фундук', 'миндаль']),
            'fruit' => new FruitTruffle('Фруктовый трюфель', 'белый шоколад', ['малина', 'клубника']),
            default => parent::createSnack($type),
        };
    }
}
