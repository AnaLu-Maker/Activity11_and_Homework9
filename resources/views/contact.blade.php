@extends('adminlte::page')
@section('title', 'Contact')
@section('content_header')
    <h1>Contact Us</h1>
@endsection
@section('content')

<div class="row">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Send a Message</h3></div>
            <div class="card-body">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" class="form-control" placeholder="Your name">
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" class="form-control" placeholder="your@email.com">
                </div>
                <div class="form-group">
                    <label>Message</label>
                    <textarea class="form-control" rows="4" placeholder="Write your message here..."></textarea>
                </div>
                <button class="btn btn-primary btn-block">Send Message</button>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Direct Contact</h3></div>
            <div class="card-body">
                <p><i class="fas fa-envelope text-primary mr-2"></i> tu@email.com</p>
                <p><i class="fas fa-phone text-success mr-2"></i> +52 667 123 4567</p>
                <p><i class="fas fa-map-marker-alt text-danger mr-2"></i> Culiacán, Sinaloa</p>
            </div>
        </div>
    </div>
</div>

@endsection

@section('footer')
    <strong></strong>
@endsection