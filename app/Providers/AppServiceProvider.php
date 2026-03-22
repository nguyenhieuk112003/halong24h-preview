<?php

namespace App\Providers;

use App\Events\BookingCancelled;
use App\Events\BookingConfirmed;
use App\Events\BookingCreated;
use App\Listeners\SendBookingNotification;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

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
        URL::forceScheme('https');
        URL::forceRootUrl(config('app.url'));

        Event::listen(BookingCreated::class, [SendBookingNotification::class, 'handleBookingCreated']);
        Event::listen(BookingConfirmed::class, [SendBookingNotification::class, 'handleBookingConfirmed']);
        Event::listen(BookingCancelled::class, [SendBookingNotification::class, 'handleBookingCancelled']);
    }
}
