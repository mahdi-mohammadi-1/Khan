<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::define('manage-content', fn (User $user) => in_array($user->content_role, ['admin','editor'], true) || $user->is_content_admin);
        Gate::define('publish-content', fn (User $user) => $user->content_role === 'admin' || $user->is_content_admin);
        RateLimiter::for('contact-messages', fn (Request $request) => [
            Limit::perMinute(5)->by('contact-ip:'.$request->ip()),
            Limit::perHour(20)->by('contact-hour:'.$request->ip()),
        ]);
        RateLimiter::for('content-login', function (Request $request) {
            $candidate = $request->input('email');
            $email = is_string($candidate) ? mb_strtolower(trim(mb_substr($candidate, 0, 255))) : '';

            return [
                Limit::perMinute(20)->by('ip:'.$request->ip()),
                Limit::perMinute(5)->by('account:'.hash('sha256', $email).'|'.$request->ip()),
            ];
        });
    }
}
