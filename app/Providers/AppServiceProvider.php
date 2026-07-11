<?php

namespace App\Providers;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\ServiceProvider;
use Statamic\Facades\GlobalSet;
use Statamic\Statamic;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Statamic::script('app', 'cp');
        // Statamic::style('app', 'cp');
        try {
            $redirects = GlobalSet::find('redirects')->fileData()['data']['redirects'];
            Config::set('missing-page-redirector.redirects', $redirects);
        } catch (\Throwable $exception) {
//            dd($exception);
        }
    }
}
