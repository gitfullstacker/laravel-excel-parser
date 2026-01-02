<?php

namespace GitFullStacker\ExcelParser;

use Illuminate\Support\ServiceProvider;

class ExcelParserServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/excel-parser.php',
            'excel-parser'
        );

        $this->app->singleton(Contracts\ExcelParserInterface::class, function ($app) {
            return new ExcelParser();
        });
    }

    public function boot()
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/excel-parser.php' => config_path('excel-parser.php'),
            ], 'config');
        }
    }
}
