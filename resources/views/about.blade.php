@extends('layouts.app')
@section('title', 'About')
@section('content')

<div class="page-hero">
    <h2>About Us</h2>
    <p class="subtitle">Learn more about who we are and what we do</p>
</div>

<div class="about-layout">
    <div class="about-text">
        <h3>Our Story</h3>
        <p>This project was developed as part of <strong>Activity 11</strong> for the Web Development
        with PHP Frameworks course. It demonstrates the use of <strong>Laravel Blade templates</strong>
        including layouts, template inheritance, and dynamic active menu highlighting.</p>

        <h3>Technologies Used</h3>
        <ul class="tech-list">
            <li>🐘 <strong>PHP 8.x</strong> – Server-side language</li>
            <li>🔴 <strong>Laravel 11</strong> – PHP Web Framework</li>
            <li>🎨 <strong>Blade</strong> – Laravel's template engine</li>
            <li>💅 <strong>CSS3</strong> – Styling and layout</li>
            <li>🐙 <strong>Git / GitHub</strong> – Version control</li>
        </ul>
    </div>

    <div class="about-stats">
        <div class="stat-box"><span class="stat-num">4</span><span class="stat-label">Views</span></div>
        <div class="stat-box"><span class="stat-num">1</span><span class="stat-label">Layout</span></div>
        <div class="stat-box"><span class="stat-num">4</span><span class="stat-label">Routes</span></div>
        <div class="stat-box"><span class="stat-num">1</span><span class="stat-label">Controller</span></div>
    </div>
</div>

@endsection