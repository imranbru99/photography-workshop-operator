@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Shutterquay provides intake briefs, mentor-match desks, workshop itinerary stacks, gear packet routing, critique lodging logistics, and travel-week support across Asheville photography corridors.</p>
        <div class="grid-3">
            @foreach([
                ['intake-brief','Intake Brief','https://images.unsplash.com/photo-1452587925148-ce544e77eef1?auto=format&fit=crop&w=1600&q=80'],
                ['mentor-match-desk','Mentor Match Desk','https://images.unsplash.com/photo-1492693422560-2217c75128bf?auto=format&fit=crop&w=1600&q=80'],
                ['workshop-itinerary','Workshop Itinerary','https://images.unsplash.com/photo-1493863641943-9b698ee4e4e0?auto=format&fit=crop&w=1600&q=80'],
                ['gear-packet','Gear Packet','https://images.unsplash.com/photo-1506157786151-b37430bbf66b?auto=format&fit=crop&w=1600&q=80'],
                ['critique-lodging','Critique Lodging','https://images.unsplash.com/photo-1488459716781-31db52582fe9?auto=format&fit=crop&w=1600&q=80'],
                ['travel-week-support','Travel-Week Support','https://images.unsplash.com/photo-1488900128323-21503983a07e?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
