<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
{
    // Owner memiliki akses penuh untuk mengelola pesanan
    Gate::define('manage-orders', function (User $user): bool {
        return $user->role === 'owner';
    });

    // Admin dan Owner boleh menambahkan pesanan
    Gate::define('create-orders', function (User $user): bool {
        return in_array($user->role, ['admin', 'owner']);
    });

    // Admin dan Owner boleh memperbarui status cucian
    Gate::define('update-order-status', function (User $user): bool {
        return in_array($user->role, ['admin', 'owner']);
    });
}
}
