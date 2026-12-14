# danil/chocolate-factory

Библиотека для шоколадной фабрики.

- `ChocolateFactory\ChocolateFactory` — фабрика, метод `orderSnack($type)`, внутренний `createSnack($type)`.
- `ChocolateFactory\Snack` — абстрактный класс сладости с полями `name`, `chocolate`, `toppings`,
  методами `prepare()` и `cut()`.
- Готовые наследники: `ChocolateBar`, `TruffleCube`, `WaferSlice`.

## Установка

```bash
composer require danil/chocolate-factory
```

## Проверки

```bash
composer check   # PHPStan (level 8) + PHP_CodeSniffer (PSR-12)
```
