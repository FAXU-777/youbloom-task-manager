<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;


Route::redirect('/', '/tasks');

Route :: resource('tasks', TaskController::class) ->except(['show']);;

Route :: patch('tasks/{task}/toggle-status', [TaskController::class, 'toggleStatus']) -> name('tasks.toggleStatus');

