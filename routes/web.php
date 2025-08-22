<?php

use App\Livewire\TaskManager;
use App\Livewire\UpdateTask;
use Illuminate\Support\Facades\Route;

Route::get('/', TaskManager::class)->name('home_page');
Route::get('/task/{task}/update', UpdateTask::class)->name('task_update');
