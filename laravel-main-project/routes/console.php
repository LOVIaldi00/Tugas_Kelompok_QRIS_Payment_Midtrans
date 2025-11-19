<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('hello-world', function () {
    $this->comment('ini adalah komen hello world...');
    $this->info('comandline hello-world sukses dijalankan.');
})->purpose('Menampilkan hello world di command line');