<?php

use App\Http\Controllers\Vendor\TechPackController;
use App\Models\TechPack;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $techPacks = TechPack::all();
    return view('index', compact('techPacks'));
});

Route::get('/vendor/tech-packs/{id}', [TechPackController::class, 'show'])
    ->name('vendor.tech-packs.show');