@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Hearthlane bakes country loaves, baguettes, seeded batards, focaccia trays, wholesale cafe packs, and subscription bread clubs across Portland.</p>
        <div class="grid-3">
            @foreach([
                ['country-loaf','Country Loaf','https://images.unsplash.com/photo-1549931319-a545dcf3bc73?auto=format&fit=crop&w=1600&q=80'],
                ['baguette','Daily Baguettes','https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=1600&q=80'],
                ['seeded-batard','Seeded Batard','https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=1600&q=80'],
                ['focaccia-tray','Focaccia Tray','https://images.unsplash.com/photo-1608198399988-341f712c3711?auto=format&fit=crop&w=1600&q=80'],
                ['cafe-wholesale','Cafe Wholesale Pack','https://images.unsplash.com/photo-1586444248902-2f64eddc13df?auto=format&fit=crop&w=1600&q=80'],
                ['bread-club','Weekly Bread Club','https://images.unsplash.com/photo-1517433670267-08bbd4be890f?auto=format&fit=crop&w=1600&q=80'],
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
