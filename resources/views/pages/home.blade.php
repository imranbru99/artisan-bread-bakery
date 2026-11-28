@extends('layouts.app')

@section('title', 'Hearthlane Bakery')
@section('meta_description', 'Country loaves, baguettes, and seeded batards for Portland tables — preferments, bake slots, and cafe wholesale tracked from mix to morning load.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Hearthlane<br>Bakery</h1>
        <p>Country loaves, baguettes, and seeded batards for Portland tables — preferments, bake slots, and cafe wholesale tracked from mix to morning load.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Order loaves</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View bread menu</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Hearthlane bakes country loaves, baguettes, seeded batards, focaccia trays, wholesale cafe packs, and subscription bread clubs across Portland.</p>
        <div class="grid-3">
            @foreach([
                ['country-loaf','Country Loaf','Leavened boules with open crumb.','https://images.unsplash.com/photo-1549931319-a545dcf3bc73?auto=format&fit=crop&w=1600&q=80'],
                ['cafe-wholesale','Cafe Wholesale','Pre-dawn packs for Portland cafes.','https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=1600&q=80'],
                ['baguette','Baguettes','Same-day sandwich loaves.','https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Portland trusts Hearthlane</h2>
        <p class="lede">A Division Street bakery that protects fermentation timing and cafe delivery windows as carefully as crust color.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Preferment discipline</h3>
                <p>Levain and poolish schedules keep flavor consistent across bake days.</p>
            </div>
            <div class="panel">
                <h3>Cafe-ready loads</h3>
                <p>Wholesale bags staged before 8am with loaf counts on the ticket.</p>
            </div>
            <div class="panel">
                <h3>ERP bake board</h3>
                <p>Mix plans, flour inventory, and invoices live in one ops stack.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Hearthlane ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>26</strong> Open bake orders</div>
                    <div class="metric"><strong>$84k</strong> Pipeline</div>
                    <div class="metric"><strong>1.1k</strong> Loaves/week</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
