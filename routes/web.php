<?php
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return '<h1>Bonjour depuis Laravel sur mon PaaS !</h1><p>PHP ' . PHP_VERSION . '</p>';
});
