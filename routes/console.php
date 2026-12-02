<?php
use Illuminate\Support\Facades\Artisan;
Artisan::command('about-store', function () {
    $this->info('Stationary Hub BD is ready for local development.');
});
