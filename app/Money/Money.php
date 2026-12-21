<?php

namespace App\Money;

use InvalidArgumentException;

final class Money
{
    public function __construct(
        public readonly int $amount,
        public readonly string $currency
    )
    {}

    public function add(Money $money)
    {
        if($money->currency === $this->currency){
            return new InvalidArgumentException('نوعه پول نادرست است');
        }

        return new Money($money->amount + $this->amount , $money->currency);

    }
}