<?php

use App\Http\Controllers\MascotaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('mascotas.index');
});

Route::resource('mascotas',MascotaController::class);
