<?php

namespace App\Providers;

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
        view()->composer('*', function ($view) {
            if (auth()->check()) {
                $user = auth()->user();

                $unreadMessages = \App\Models\Message::with('sender')
                    ->where('receiver_id', $user->id)
                    ->where('is_read', 0)
                    ->latest()
                    ->take(5)
                    ->get();

                $view->with('unreadMessages', $unreadMessages);
            }
        });

    }
}
