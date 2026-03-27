<?php

namespace App\Providers;

use App\Models\PopupStore;
use App\Models\Reservation;
use App\Policies\PopupStorePolicy;
use App\Policies\ReservationPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(PopupStore::class, PopupStorePolicy::class);
        Gate::policy(Reservation::class, ReservationPolicy::class);
    }
}
