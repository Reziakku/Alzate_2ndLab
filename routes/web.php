<?php

use App\Http\Controllers\Inventory_Controller;
use Illuminate\Support\Facades\Route;


Route::get('/', [Inventory_Controller::class, 'index']);
Route::resource('Inventory', Inventory_Controller::class);