<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioMainController;

// Home / Landing Page
Route::get('/', [PortfolioMainController::class, 'home'])
    ->name('home');

// Portfolio Personal Page
Route::get('/portofolio', [PortfolioMainController::class, 'portofolio'])
    ->name('portofolio');

// Projects Showcase Page
Route::get('/projects', [PortfolioMainController::class, 'projects'])
    ->name('projects');

// Contact Page
Route::get('/contact', [PortfolioMainController::class, 'contact'])
    ->name('contact');

// Contact Form Submission
Route::post('/contact/submit', [PortfolioMainController::class, 'contactSubmit'])
    ->name('contact.submit');


// API untuk mendapatkan daftar projects (JSON)
Route::get('/api/projects', [PortfolioMainController::class, 'getProjectsApi'])
    ->name('api.projects');


