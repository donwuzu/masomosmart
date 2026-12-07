<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::view('/academic-support', 'pages.academic-support')->name('academic-support');

Route::view('/homeschooling', 'pages.public', [
    'eyebrow' => 'Learning at home',
    'title' => 'Homeschooling',
    'description' => 'Flexible online learning for your family, with thoughtful guidance and a plan shaped around your learner.',
    'tagline' => 'Flexible online learning for your family.',
])->name('homeschooling');

Route::view('/skills-development', 'pages.public', [
    'eyebrow' => 'Build your future',
    'title' => 'Skills Development',
    'description' => 'Build practical, future-ready skills for life and work with support from expert tutors.',
    'tagline' => 'Build future-ready skills for life and work.',
])->name('skills');

Route::view('/swahili', 'pages.public', [
    'eyebrow' => 'Language connects us',
    'title' => 'Learn Swahili',
    'description' => 'Speak Swahili with confidence through supportive, personalised lessons that connect you with the world.',
    'tagline' => 'Speak the language. Connect with the world.',
])->name('swahili');

Route::view('/about', 'pages.public', [
    'eyebrow' => 'About Masomo',
    'title' => 'Better learning. Anywhere.',
    'description' => 'Masomo Smart Online School helps learners understand more, build confidence and develop skills for the future.',
    'tagline' => 'Personalised online education for learners everywhere.',
])->name('about');

Route::view('/tutors', 'pages.public', [
    'eyebrow' => 'Learn with a great match',
    'title' => 'Meet our tutors',
    'description' => 'Our friendly tutors bring subject expertise, encouragement and a personal approach to every lesson.',
    'tagline' => 'Friendly experts, ready to help you move forward.',
])->name('tutors');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
