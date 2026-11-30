<?php

namespace App\Providers;

use App\Order;
use App\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        // 'App\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        Gate::before(function (User $user) {
            if (!$user->is_active) {
                return false;
            }
        });

        Gate::define('view-dashboard', function (User $user) {
            return $user->hasAnyRole(['Administrator', 'Sales', 'Purchasing', 'Warehouse', 'Route']);
        });

        Gate::define('manage-users', function (User $user) {
            return $user->hasRole('Administrator');
        });

        Gate::define('view-orders', function (User $user) {
            return $user->hasAnyRole(['Administrator', 'Sales', 'Purchasing', 'Warehouse', 'Route']);
        });

        Gate::define('create-orders', function (User $user) {
            return $user->hasAnyRole(['Administrator', 'Sales']);
        });

        Gate::define('edit-orders', function (User $user) {
            return $user->hasRole('Administrator');
        });

        Gate::define('archive-orders', function (User $user) {
            return $user->hasRole('Administrator');
        });

        Gate::define('view-archived-orders', function (User $user) {
            return $user->hasRole('Administrator');
        });

        Gate::define('update-order-status', function (User $user, Order $order) {
            $nextStatus = $order->nextStatus();

            if (!$nextStatus) {
                return false;
            }

            if ($user->hasRole('Administrator')) {
                return true;
            }

            if ($user->hasRole('Warehouse')) {
                return in_array($nextStatus, [Order::STATUS_IN_PROCESS, Order::STATUS_IN_ROUTE], true);
            }

            return $user->hasRole('Route') && $nextStatus === Order::STATUS_DELIVERED;
        });

        Gate::define('upload-evidence', function (User $user, Order $order) {
            return $user->hasRole('Route') &&
                in_array($order->status, [Order::STATUS_IN_ROUTE, Order::STATUS_DELIVERED], true);
        });
    }
}
