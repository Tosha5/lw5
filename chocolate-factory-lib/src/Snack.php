<?php

declare(strict_types=1);

namespace ChocolateFactory;

abstract class Snack
{
    public function __construct(
        protected string $name,
        protected string $chocolate,
        protected array $toppings = []
    ) {
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getChocolate(): string
    {
        return $this->chocolate;
    }

    public function getToppings(): array
    {
        return $this->toppings;
    }

    public function prepare(): void
    {
        echo 'Началась создание snack-а ' . $this->name . PHP_EOL;
        echo 'Добавляется шоколад ' . $this->chocolate . PHP_EOL;
        echo 'Добавлены начинок: ' . implode(', ', $this->toppings) . PHP_EOL;
    }

    public function cut(): void
    {
        echo 'Snack нужно резать по вертикали: ' . $this->getCutStyle() . PHP_EOL;
    }

    abstract protected function getCutStyle(): string;
}
