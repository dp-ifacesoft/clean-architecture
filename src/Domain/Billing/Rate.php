<?php

declare(strict_types=1);

namespace App\Domain\Billing;

use App\Domain\Billing\Interfaces\RateManagerInterface;
use App\Domain\Billing\Interfaces\RateRepositoryInterface;
use App\Domain\Common\Abstracts\AggregateRoot;
use App\Domain\Common\ValueObject\DateRange;
use DateTimeImmutable;
use InvalidArgumentException;

final class Rate extends AggregateRoot
{
    private readonly string $roleId;
    private readonly string $crId;
    private int $amountCentsPerHour;
    private string $currency;
    private readonly DateRange $period;
    private bool $active;
    private ?RateRepositoryInterface $rateRepository = null;
    private ?RateManagerInterface $rateManager = null;

    private function __construct(
        string    $id,
        string    $roleId,
        string    $crId,
        int       $amountCentsPerHour,
        string    $currency,
        DateRange $period,
        bool      $active = true
    )
    {
        parent::__construct($id);
        $this->roleId = self::assertRoleId($roleId);
        $this->crId = self::assertCrId($crId);
        $this->changeAmount($amountCentsPerHour, $currency);
        $this->period = $period;
        $this->active = $active;
    }

    private static function assertRoleId(string $roleId): string
    {
        $roleId = trim($roleId);
        if ('' === $roleId) {
            throw new InvalidArgumentException('Role ID is required');
        }

        return $roleId;
    }

    private static function assertCrId(string $crId): string
    {
        $crId = trim($crId);
        if ('' === $crId) {
            throw new InvalidArgumentException('CR ID is required');
        }

        return $crId;
    }

    public function changeAmount(int $amountCentsPerHour, string $currency): void
    {
        if ($amountCentsPerHour <= 0) {
            throw new InvalidArgumentException('Rate must be positive');
        }
        $currency = strtoupper(trim($currency));
        if ('' === $currency) {
            throw new InvalidArgumentException('Currency is required');
        }
        $this->amountCentsPerHour = $amountCentsPerHour;
        $this->currency = $currency;
    }

    /**
     * Создает новый экземпляр ставки с внедрением зависимостей.
     * Используется для создания ставки с автоматической настройкой репозитория и менеджера.
     */
    public static function create(
        string                   $roleId,
        string                   $crId,
        int                      $amountCentsPerHour,
        string                   $currency,
        DateRange                $period,
        ?RateRepositoryInterface $rateRepository = null,
        ?RateManagerInterface    $rateManager = null,
    ): self
    {
        $rate = new self(
            id: uniqid('rate_', true),
            roleId: $roleId,
            crId: $crId,
            amountCentsPerHour: $amountCentsPerHour,
            currency: $currency,
            period: $period
        );
        $rate->setRateRepository($rateRepository);
        $rate->setRateManager($rateManager);

        return $rate;
    }

    private function setRateRepository(?RateRepositoryInterface $rateRepository): void
    {
        $this->rateRepository = $rateRepository;
    }

    private function setRateManager(?RateManagerInterface $rateManager): void
    {
        $this->rateManager = $rateManager;
    }

    public function getRoleId(): string
    {
        return $this->roleId;
    }

    public function getCrId(): string
    {
        return $this->crId;
    }

    public function getAmountCentsPerHour(): int
    {
        return $this->amountCentsPerHour;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }

    public function getPeriod(): DateRange
    {
        return $this->period;
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    public function isActiveOn(DateTimeImmutable $date): bool
    {
        return $this->active && $this->period->contains($date);
    }

    public function deactivate(): void
    {
        $this->active = false;
    }

    public function activate(): void
    {
        $this->active = true;
    }

    public function save(RateManagerInterface $manager): void
    {
        $manager->save($this);
    }
}
