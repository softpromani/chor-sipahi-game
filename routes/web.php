<?php

use Illuminate\Support\Facades\Route;

use App\Livewire\Home;
use App\Livewire\Lobby;
use App\Livewire\Game;
use App\Livewire\Leaderboard;

Route::get('/', Home::class)->name('home');
Route::get('/room/{code}', Lobby::class)->name('lobby');
Route::get('/game/{code}', Game::class)->name('game');
Route::get('/leaderboard/{code}', Leaderboard::class)->name('leaderboard');
