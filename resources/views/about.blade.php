@extends('adminlte::page')
@section('title', 'About')
@section('content_header')
    <h1>About Us</h1>
@endsection
@section('content')

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Our Story</h3></div>
            <div class="card-body">
                <p>This project was developed for the Web Development
                with PHP Frameworks course. It demonstrates the use of <strong>Laravel Blade templates</strong>
                including layouts, template inheritance, and dynamic active menu highlighting.</p>

                <h5 class="mt-4">Technologies Used</h5>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item"><i class="fab fa-php text-primary mr-2"></i> <strong>PHP 8.x</strong></li>
                    <li class="list-group-item"><i class="fas fa-code text-danger mr-2"></i> <strong>Laravel</strong></li>
                    <li class="list-group-item"><i class="fas fa-palette text-warning mr-2"></i> <strong>Blade Templates</strong></li>
                    <li class="list-group-item"><i class="fab fa-css3 text-info mr-2"></i> <strong>CSS3</strong></li>
                    <li class="list-group-item"><i class="fab fa-github text-dark mr-2"></i> <strong>Git / GitHub</strong></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="info-box bg-primary">
            <span class="info-box-icon"><i class="fas fa-eye"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Views</span>
                <span class="info-box-number">4</span>
            </div>
        </div>
        <div class="info-box bg-success">
            <span class="info-box-icon"><i class="fas fa-layer-group"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Layout</span>
                <span class="info-box-number">1</span>
            </div>
        </div>
        <div class="info-box bg-warning">
            <span class="info-box-icon"><i class="fas fa-route"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Routes</span>
                <span class="info-box-number">4</span>
            </div>
        </div>
        <div class="info-box bg-danger">
            <span class="info-box-icon"><i class="fas fa-cogs"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Controller</span>
                <span class="info-box-number">1</span>
            </div>
        </div>
    </div>
</div>

@endsection

@section('footer')
    <strong></strong>
@endsection