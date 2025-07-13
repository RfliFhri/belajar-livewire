<?php

use App\Livewire\About;
use App\Livewire\Contact;
use App\Livewire\Counter;
use App\Livewire\Home;
use App\Livewire\Users;
use Illuminate\Support\Facades\Route;


Route::get('/counter', Counter::class);

Route::get('/', Home::class)->name('Home');
Route::get('/user', Users::class)->name('Users');
Route::get('/about', About::class)->name('About');
Route::get('/contact', Contact::class)->name('Contact');