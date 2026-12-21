<?php

namespace App\Discount;

use App\Money\Money;
use InvalidArgumentException;

class FixedAmountDiscount implements DiscountPolicy
{
    public function __construct(
        public readonly Money $money 
    )
    {}

    public function apply(Money $money):Money
    {
        if($money->amount < $this->money->amount && $money->currency !== $this->money->amount){
            throw new InvalidArgumentException('مقدار یا نوعه تخفیف نادرست است');
        }
        $result = max(0 , $money->amount - $this->money->amount);
        return new Money($result , $this->money->amount);
    }
}