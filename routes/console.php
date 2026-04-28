<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment('Build useful things, then make them clear.');
})->purpose('Display an inspiring quote');
