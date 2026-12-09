<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('about-practica', function () {
    $this->comment('Pràctica de proves del mòdul M0487.');
})->purpose('Mostra informació de la pràctica');
