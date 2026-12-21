<?php

namespace App\Discount;

use App\Money\Money;

interface DiscountPolicy
{
    public function apply(Money $money):Money;
}