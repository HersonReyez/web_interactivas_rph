<?php

use App\Livewire\ContactPage;
use App\Livewire\ExperiencePage;
use App\Livewire\HomePage;
use App\Livewire\TechnologiesPage;
use Illuminate\Support\Facades\Route;

Route::get('/', HomePage::class)->name('home');
Route::get('/tecnologias', TechnologiesPage::class)->name('technologies');
Route::get('/experiencia', ExperiencePage::class)->name('experience');
Route::get('/contacto', ContactPage::class)->name('contact');
