<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\homecontroller;
use App\Http\Controllers\Frontend\servicecontroller;
use App\Http\Controllers\Frontend\projectcontroller;


Route::get('/', [homecontroller::class, 'index'])->name('home');
Route::get('/service', [servicecontroller::class, 'index'])->name('service');
Route::get('/project', [projectcontroller::class, 'index'])->name('project');
Route::get('/project/{slug}', [projectcontroller::class, 'show'])->name('project.show');
