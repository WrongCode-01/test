<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SpkController;


Route::get("/", [SpkController::class, "index"])->name("spk.index");
Route::post("/", [SpkController::class, "store"])->name("spk.store");
Route::post("/ubah-status", [SpkController::class, "ubahStatus"])->name("spk.ubahStatus");
Route::get("/create", [SpkController::class, "create"])->name("spk.create");
Route::delete("/", [SpkController::class, "delete"])->name("spk.delete");
