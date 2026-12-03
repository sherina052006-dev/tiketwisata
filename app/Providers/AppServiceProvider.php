<?php

namespace App\Providers;

use App\Models\Booking;
use App\Models\Destination;
use App\Policies\BookingPolicy;
use App\Policies\DestinationPolicy;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Carbon::setLocale(config('app.locale', 'id'));
        Paginator::useTailwind();

        Gate::policy(Destination::class, DestinationPolicy::class);
        Gate::policy(Booking::class, BookingPolicy::class);

        if ($this->app->environment('production') || request()->isSecure()) {
            URL::forceScheme('https');
        }
    }
}