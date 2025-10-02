<?php

declare(strict_types=1);

namespace App\Domain\Common\Abstracts;

use ArrayIterator;
use Countable;
use IteratorAggregate;
use Traversable;

/**
 * Базовый абстрактный класс коллекции доменных сущностей.
 * Обеспечивает хранение, итерацию и подсчет элементов коллекции.
 *
 * @template T of object
 *
 * @implements IteratorAggregate<int, T>
 */
abstract class Collection implements IteratorAggregate, Countable
{
    /**
     * Массив элементов коллекции.
     * Хранит объекты доменных сущностей одного типа.
     *
     * @var array<int, T>
     */
    protected array $items = [];

    /**
     * Создает коллекцию из массива элементов.
     * Как использовать: new SomeEntityCollection([$entity1, $entity2]);.
     *
     * @param array<int, T> $items
     */
    public function __construct(array $items = [])
    {
        foreach ($items as $item) {
            $this->addItem(item: $item);
        }
    }

    /**
     * Возвращает количество элементов коллекции.
     */
    public function count(): int
    {
        return \count($this->items);
    }

    /**
     * Возвращает итератор для перебора элементов коллекции.
     *
     * @return Traversable<int, T>
     */
    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->items);
    }

    /**
     * Возвращает элементы коллекции в виде массива.
     *
     * @return array<int, T>
     */
    public function toArray(): array
    {
        return $this->items;
    }

    /**
     * Добавляет элемент в коллекцию.
     * Дочерние коллекции должны предоставлять типобезопасный публичный метод add().
     *
     * @param T $item
     */
    protected function addItem(object $item): void
    {
        $this->items[] = $item;
    }
}
