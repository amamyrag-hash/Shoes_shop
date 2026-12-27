<?php

namespace App\Money;

use InvalidArgumentException;

final class Money
{
    public function __construct(
        public readonly int $amount,
        public readonly string $currency
    ) {
        if ($amount < 0) {
            throw new InvalidArgumentException(
                'Amount cannot be negative.'
            );
        }
    }

    public function add(Money $money): Money
    {
        if ($money->currency !== $this->currency) {
            throw new InvalidArgumentException(
                'Currency mismatch.'
            );
        }

        return new Money(
            $this->amount + $money->amount,
            $this->currency
        );
    }
}