<?php

declare(strict_types=1);

namespace ChocolateFactory;

/**
 * Базовый класс сладости.
 */
abstract class Snack
{
    /**
     * @param list<string> $toppings Список начинок
     */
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

    /**
     * @return list<string>
     */
    public function getToppings(): array
    {
        return $this->toppings;
    }

    /**
     * Выводит этапы приготовления сладости.
     */
    public function prepare(): void
    {
        echo 'Началась создание snack-а ' . $this->name . PHP_EOL;
        echo 'Добавляется шоколад ' . $this->chocolate . PHP_EOL;
        echo 'Добавлены начинок: ' . implode(', ', $this->toppings) . PHP_EOL;
    }

    /**
     * Выводит способ нарезки сладости по вертикали.
     */
    public function cut(): void
    {
        echo 'Snack нужно резать по вертикали: ' . $this->getCutStyle() . PHP_EOL;
    }

    /**
     * Способ нарезки конкретного вида сладости (кусочками, кубиками, плитками и т. д.).
     */
    abstract protected function getCutStyle(): string;
}
