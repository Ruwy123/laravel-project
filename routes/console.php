<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('about:tracker', function (): void {
    $this->info('Support Activity Tracker is installed.');
});
