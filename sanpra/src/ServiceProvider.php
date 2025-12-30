<?php

namespace Sanpra;

use Illuminate\Support\ServiceProvider as LaravelServiceProvider;
use Sanpra\Commands\ModuleGenerateCommand;

class ServiceProvider extends LaravelServiceProvider
{
    protected $defer = true;

    public function boot()
    {
        if ($this->app->runningInConsole()) {
            $this->commands(ModuleGenerateCommand::class);
        }
    }
}
