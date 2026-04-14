@extends('adminlte::page')
@section('title', 'Home')
@section('content_header')
    <h1>Home</h1>
@endsection
@section('content')

<div class="row">
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-rocket fa-3x mb-3 text-primary"></i>
                <h5 class="card-title">Get Started</h5>
                <p class="card-text">Explore the different sections using the side menu.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-camera fa-3x mb-3 text-success"></i>
                <h5 class="card-title">Photo Gallery</h5>
                <p class="card-text">Check out our curated collection of stunning photographs.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-envelope fa-3x mb-3 text-warning"></i>
                <h5 class="card-title">Get in Touch</h5>
                <p class="card-text">Have a question? Reach out through our contact section.</p>
            </div>
        </div>
    </div>
</div>

@endsection

@section('footer')
    <strong></strong>
@endsection