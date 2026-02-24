<?php

use App\Http\Controllers\api\TicketController;
use Illuminate\Support\Facades\Route;

Route::post('/tickets', [TicketController::class, 'create']);
Route::get('/tickets/{id}', [TicketController::class, 'details']);
