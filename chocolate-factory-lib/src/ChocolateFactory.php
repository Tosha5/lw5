<?php

declare(strict_types=1);

namespace ChocolateFactory;

use ChocolateFactory\Snacks\ChocolateBar;
use ChocolateFactory\Snacks\TruffleCube;
use ChocolateFactory\Snacks\WaferSlice;
use InvalidArgumentException;

/**
 * Шоколадная фабрика.
 */
class ChocolateFactory
{
    /**
     * Заказывает снэк нужного типа: создаёт его, готовит и нарезает.
     */
    public function orderSnack(string $type): Snack
    {
        $snack = $this->createSnack($type);
        $snack->prepare();
        $snack->cut();

        return $snack;
    }

    /**
     * Создаёт снэк в зависимости от переданного типа.
     *
     * @throws InvalidArgumentException если тип неизвестен
     */
    protected function createSnack(string $type): Snack
    {
        return match ($type) {
            'bar' => new ChocolateBar('Шоколадная плитка', 'молочный шоколад', ['орехи']),
            'truffle' => new TruffleCube('Трюфель', 'тёмный шоколад', ['какао-порошок', 'ваниль']),
            'wafer' => new WaferSlice('Вафельный батончик', 'белый шоколад', ['карамель', 'миндаль']),
            default => throw new InvalidArgumentException("Неизвестный тип снэка: {$type}"),
        };
    }
}
