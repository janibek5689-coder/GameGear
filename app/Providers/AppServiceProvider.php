<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Дәріс 14: тек admin рөлі бар пайдаланушы әкімші панеліне кіре алады
        Gate::define('admin', function (User $user) {
            return $user->role === 'admin';
        });

        // Bootstrap 5 стиліндегі беттеу (pagination)
        Paginator::useBootstrapFive();

        // Барлық беттерде навбардағы себет санағышы
        View::composer('layouts.app', function ($view) {
            $cart = session('cart', []);
            $view->with('cartCount', array_sum(array_column($cart, 'quantity')));
        });
    }
}
