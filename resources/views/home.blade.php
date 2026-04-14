@extends('layouts.app')
@section('title', 'Home')
@section('content')

<div class="page-hero">
    <h2>Welcome to My Website</h2>
    <p class="subtitle">Your personal space on the web</p>
</div>

<div class="cards-grid">
    <div class="card">
        <span class="card-icon">🚀</span>
        <h3>Get Started</h3>
        <p>Explore the different sections of this website using the navigation menu above.</p>
    </div>
    <div class="card">
        <span class="card-icon">📸</span>
        <h3>Photo Gallery</h3>
        <p>Check out our curated collection of stunning photographs from around the world.</p>
    </div>
    <div class="card">
        <span class="card-icon">📬</span>
        <h3>Get in Touch</h3>
        <p>Have a question or want to collaborate? Reach out through our contact section.</p>
    </div>
</div>

@endsection