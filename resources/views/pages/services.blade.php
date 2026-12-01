@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Hortinstcrest offers Plant Science Skills Diagnostic, Greenhouse Metrics Coaching, Botany Literacy Block, 6th Street Greenhouse Lab, Urban Horticulture Cohort, and Master Gardener Progress Review across Minneapolis, St. Paul, Bloomington, Edina & Twin Cities.</p>
        <div class="grid-3">
            @foreach([
                ['plant-science-skills-diagnostic','Plant Science Skills Diagnostic','https://images.unsplash.com/photo-1416879595882-3373a0487849?auto=format&fit=crop&w=1600&q=80'],
                ['greenhouse-metrics-coaching','Greenhouse Metrics Coaching','https://images.unsplash.com/photo-1500595046746-582f583059b9?auto=format&fit=crop&w=1600&q=80'],
                ['botany-literacy-block','Botany Literacy Block','https://images.unsplash.com/photo-1574260005581-c59508cbe1f8?auto=format&fit=crop&w=1600&q=80'],
                ['6th-street-greenhouse-lab','6th Street Greenhouse Lab','https://images.unsplash.com/photo-1592981875416-692b132d3acb?auto=format&fit=crop&w=1600&q=80'],
                ['urban-horticulture-cohort','Urban Horticulture Cohort','https://images.unsplash.com/photo-1625246336181-795cccefd822?auto=format&fit=crop&w=1600&q=80'],
                ['master-gardener-progress-review','Master Gardener Progress Review','https://images.unsplash.com/photo-1500938285247-1b8cc3da44db?auto=format&fit=crop&w=1600&q=80'],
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
