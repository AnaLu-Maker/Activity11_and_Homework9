@extends('layouts.app')
@section('title', 'Photos')
@section('content')

<div class="page-hero">
    <h2>📷 Photo Gallery</h2>
    <p class="subtitle">A collection of beautiful moments captured through the lens</p>
</div>

<div class="photo-grid">
    @foreach([
        ['https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=400&h=250&fit=crop', 'Sunset at the Beach', 'Mazatlán, Sinaloa'],
        ['https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=400&h=250&fit=crop', 'Mountain Peak', 'Sierra Madre, Durango'],
        ['https://images.unsplash.com/photo-1448375240586-882707db888b?w=400&h=250&fit=crop', 'Forest Path', 'El Palmito, Sinaloa'],
        ['https://images.unsplash.com/photo-1505118380757-91f5f5632de0?w=400&h=250&fit=crop', 'Ocean Waves', 'Los Cabos, BCS'],
        ['https://images.unsplash.com/photo-1477959858617-67f85cf4f1df?w=400&h=250&fit=crop', 'City Buildings', 'New York, Sinaloa'],
        ['https://images.unsplash.com/photo-1468327768560-75b778cbb551?w=400&h=250&fit=crop', 'Tropical Flowers', 'Mazatlán, Sinaloa'],
    ] as $photo)
    <div class="photo-card">
        <img src="{{ $photo[0] }}" alt="{{ $photo[1] }}">
        <div class="photo-info">
            <h4>{{ $photo[1] }}</h4>
            <p>📍 {{ $photo[2] }}</p>
        </div>
    </div>
    @endforeach
</div>

@endsection