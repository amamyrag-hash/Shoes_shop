<?php

namespace App\Discount;

use App\Money\Money;
use InvalidArgumentException;

class FixedAmountDiscount implements DiscountPolicy
{
    public function __construct(
        public readonly Money $money
    ) {}

    public function apply(Money $money): Money
    {
        if ($money->currency !== $this->money->currency) {
            throw new InvalidArgumentException(
                'Currency mismatch.'
            );
        }

        $result = max(
            0,
            $money->amount - $this->money->amount
        );

        return new Money(
            $result,
            $money->currency
        );
    }
}