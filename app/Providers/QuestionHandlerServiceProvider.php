<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\QuestionHandlerManager;

class QuestionHandlerServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton('QuestionHandler', function () {
            return new QuestionHandlerManager();
        });
    }

    public function boot()
    {
        //
    }
}
