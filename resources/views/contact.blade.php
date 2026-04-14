@extends('layouts.app')
@section('title', 'Contact')
@section('content')

<div class="page-hero">
    <h2>Contact Us</h2>
    <p class="subtitle">We'd love to hear from you</p>
</div>

<div class="contact-layout">
    <div class="contact-form">
        <h3>Send a Message</h3>
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" placeholder="Your name" class="form-input">
        </div>
        <div class="form-group">
            <label>Email Address</label>
            <input type="email" placeholder="your@email.com" class="form-input">
        </div>
        <div class="form-group">
            <label>Message</label>
            <textarea placeholder="Write your message here..." class="form-textarea"></textarea>
        </div>
        <button class="btn-submit">Send Message</button>
    </div>

    <div class="contact-info">
        <h3>Direct Contact</h3>
        <div class="info-item">tu@email.com</div>
        <div class="info-item">+52 667 123 4567</div>
        <div class="info-item">Culiacán, Sinaloa</div>
    </div>
</div>

@endsection