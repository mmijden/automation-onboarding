<?php

namespace App\Providers;

use App\Console\Commands\ServeWithSchedulerCommand;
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
        if ($this->app->runningInConsole() && $this->app->bound('command.serve')) {
            $this->app->extend('command.serve', function ($command, $app) {
                return new ServeWithSchedulerCommand();
            });
        }
    }
}
