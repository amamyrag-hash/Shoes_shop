<?php

namespace App\Discount;

use App\Money\Money;
use InvalidArgumentException;

class PercentageDiscount implements DiscountPolicy
{
    public function __construct(
        public readonly int $percent
    )
    {
       if($percent < 0  ||$percent > 100){
        throw new InvalidArgumentException('مقداره شما برایه تخفیف اشتباه است');
       }
    }

    public function apply(Money $money): Money
    {
        $result = intdiv($money->amount * $this->percent , 100);

        return new Money($money->amount - $result , $money->currency);
    }
}