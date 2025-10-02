<?php

declare(strict_types=1);

namespace App\Domain\Billing;

use App\Domain\ChangeRequests\ChangeRequestId;
use App\Domain\Common\Abstracts\AggregateRoot;
use App\Domain\Common\ValueObject\DateRange;
use App\Domain\IdentityAccess\RoleId;
use DateTimeImmutable;
use InvalidArgumentException;

/**
 * Ставка оплаты за час для роли в рамках CR на период.
 */
final readonly class Rate extends AggregateRoot
{
    private function __construct(
        RateId $id,

        /** @param RoleId $roleId Роль, для которой действует ставка. */
        public RoleId $roleId,

        /** @param ChangeRequestId $crId CR, в рамках которого действует ставка. */
        public ChangeRequestId $crId,

        /** @param int $amountCentsPerHour Сумма в центах за час. */
        public int $amountCentsPerHour,

        /** @param Currency $currency Валюта (ISO-код, верхний регистр). */
        public Currency $currency,

        /** @param DateRange $period Период действия ставки. */
        public DateRange $period,

        /** @param bool $active Признак активности ставки. */
        public bool $active = true
    ) {
        parent::__construct(id: $id);
    }

    /**
     * Создает новую ставку.
     * Принимает простые типы данных и создает Value Objects внутри метода.
     * Как использовать: $rate = Rate::create(id: 'rate_123', roleId: 'role_456', crId: 'cr_789', amountCentsPerHour: 5000, currency: 'USD', period: $dateRange);.
     */
    public static function create(string $id, string $roleId, string $crId, int $amountCentsPerHour, string $currency, DateRange $period, bool $active = true): self
    {
        return new self(
            id: new RateId($id),
            roleId: new RoleId($roleId),
            crId: new ChangeRequestId($crId),
            amountCentsPerHour: $amountCentsPerHour,
            currency: new Currency($currency),
            period: $period,
            active: $active
        );
    }

    /**
     * Изменяет размер ставки и валюту.
     * Возвращает новый экземпляр ставки с измененными параметрами.
     * Как использовать: $newRate = $rate->changeAmount(1500, 'USD');.
     */
    public function changeAmount(int $amountCentsPerHour, string $currency): self
    {
        if ($amountCentsPerHour <= 0) {
            throw new InvalidArgumentException('Rate must be positive');
        }

        return self::create(
            id: $this->id->value,
            roleId: $this->roleId->value,
            crId: $this->crId->value,
            amountCentsPerHour: $amountCentsPerHour,
            currency: $currency,
            period: $this->period,
            active: $this->active
        );
    }

    /**
     * Проверяет активна ли ставка на указанную дату (учитывая период и флаг активности).
     */
    public function isActiveOn(DateTimeImmutable $date): bool
    {
        return $this->active && $this->period->contains($date);
    }

    /**
     * Деактивирует ставку.
     * Возвращает новый экземпляр ставки с флагом неактивности.
     * Как использовать: $newRate = $rate->deactivate();.
     */
    public function deactivate(): self
    {
        return self::create(
            id: $this->id->value,
            roleId: $this->roleId->value,
            crId: $this->crId->value,
            amountCentsPerHour: $this->amountCentsPerHour,
            currency: $this->currency->value,
            period: $this->period,
            active: false
        );
    }

    /**
     * Активирует ставку.
     * Возвращает новый экземпляр ставки с флагом активности.
     * Как использовать: $newRate = $rate->activate();.
     */
    public function activate(): self
    {
        return self::create(
            id: $this->id->value,
            roleId: $this->roleId->value,
            crId: $this->crId->value,
            amountCentsPerHour: $this->amountCentsPerHour,
            currency: $this->currency->value,
            period: $this->period,
            active: true
        );
    }
}
