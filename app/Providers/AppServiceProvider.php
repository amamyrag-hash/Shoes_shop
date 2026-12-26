<?php

namespace App\Providers;

use App\Discount\DiscountPolicy;
use App\Discount\FixedAmountDiscount;
use App\Discount\PercentageDiscount;
use App\Models\Customer;
use App\Money\Money;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use InvalidArgumentException;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(DiscountPolicy::class , function():DiscountPolicy{
            $driver = config('shoeshub.discount.driver');

            return match($driver)
            {
                'percentage'=>new PercentageDiscount(config('shoeshub.discount.percenage.percent')),

                'fixed'=>new FixedAmountDiscount(
                    new Money(
                        config('shoeshub.discount.fixed.amount'),
                        config('shoeshub.discount.fixed.CURRENCY')
                    ),
                ),

                default =>throw new InvalidArgumentException("Unknown discount driver [{$driver}]")
            };
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('access-admin-panel', function(Customer $customer){
            return $customer->isAdmin();
        });
    }
}
