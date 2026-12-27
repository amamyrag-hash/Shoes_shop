<?php

namespace App\Providers;

use App\Discount\DiscountPolicy;
use App\Discount\FixedAmountDiscount;
use App\Discount\PercentageDiscount;
use App\Models\Customer;
use App\Money\Money;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Http\Request;
use InvalidArgumentException;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(DiscountPolicy::class, function (): DiscountPolicy {

            $driver = config('shoeshub.discount.driver');

            return match ($driver) {
                'percentage' => new PercentageDiscount(
                    config('shoeshub.discount.percentage.percent')
                ),

                'fixed' => new FixedAmountDiscount(
                    new Money(
                        config('shoeshub.discount.fixed.amount'),
                        config('shoeshub.discount.fixed.currency')
                    ),
                ),

                default => throw new InvalidArgumentException(
                    "Unknown discount driver [{$driver}]"
                )
            };
        });
    }

    public function boot(): void
    {
        Gate::define('access-admin-panel', function (Customer $customer) {
            return $customer->isAdmin();
        });

        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)->by($request->input('email') . '|' . $request->ip());
        });

        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    }
}