<?php

namespace App\Providers;

use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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
        Carbon::setLocale(config('app.locale'));

        // Ловим ошибки «тихого» присвоения неразрешённых полей в разработке
        Model::preventSilentlyDiscardingAttributes(! $this->app->isProduction());

        RateLimiter::for('auth', fn (Request $request) => Limit::perMinute(5)->by(
            mb_strtolower((string) $request->input('email')).'|'.$request->ip()
        ));

        // Настройки сайта доступны во всех публичных шаблонах как $site
        View::composer(['components.*', 'pages.*', 'events.*', 'speakers.*', 'archive.*', 'account.*', 'auth.*', 'registration.*'], function ($view) {
            $view->with('site', Setting::allValues());
        });
    }
}
