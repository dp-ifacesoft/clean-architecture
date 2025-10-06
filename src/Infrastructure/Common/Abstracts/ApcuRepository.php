<?php

declare(strict_types=1);

namespace App\Infrastructure\Common\Abstracts;

use APCuIterator;

/**
 * Базовый класс для APCu репозиториев.
 * Как использовать: расширить в конкретных репозиториях для работы с APCu хранилищем.
 */
abstract readonly class ApcuRepository
{
    /**
     * Получает значение по ключу из APCu.
     * Как использовать: передать ключ, на выходе получить значение или null.
     */
    protected function get(string $key): mixed
    {
        $serialized = apcu_fetch($key);

        if (false === $serialized) {
            return null;
        }

        if (!\is_string($serialized)) {
            return null;
        }

        return unserialize($serialized);
    }

    /**
     * Сохраняет значение по ключу в APCu.
     * Как использовать: передать ключ и значение для сохранения.
     */
    protected function set(string $key, mixed $value): void
    {
        $serialized = serialize($value);
        apcu_store($key, $serialized);
    }

    /**
     * Получает все значения по префиксу ключа.
     * Как использовать: передать префикс, на выходе получить массив значений.
     *
     * @return array<mixed>
     */
    protected function getAllByPrefix(string $prefix): array
    {
        $values = [];
        $iterator = new APCuIterator('/^' . preg_quote($prefix, '/') . '/');

        foreach ($iterator as $item) {
            if (!\is_array($item) || !isset($item['value'])) {
                continue;
            }

            $serialized = $item['value'];
            if (\is_string($serialized)) {
                /** @var mixed $value */
                $value = unserialize($serialized);
                if (null !== $value) {
                    $values[] = $value;
                }
            }
        }

        return $values;
    }

    /**
     * Удаляет значение по ключу из APCu.
     * Как использовать: передать ключ для удаления.
     */
    protected function delete(string $key): bool
    {
        return apcu_delete($key);
    }

    /**
     * Очищает все значения с указанным префиксом.
     * Как использовать: передать префикс для очистки всех связанных значений.
     */
    protected function clearByPrefix(string $prefix): void
    {
        $iterator = new APCuIterator('/^' . preg_quote($prefix, '/') . '/');

        foreach ($iterator as $item) {
            if (!\is_array($item) || !isset($item['key'])) {
                continue;
            }

            $key = $item['key'];
            if (\is_string($key)) {
                apcu_delete($key);
            }
        }
    }
}
