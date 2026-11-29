@extends('layouts.app')

@section('title', 'Vesperlane Mission Travel')
@section('meta_description', 'Dallas mission trips with congregation boards, lodging windows, and host holds on one chart - not a group text that loses the next passport check.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Vesperlane<br>Mission Travel</h1>
        <p>Dallas mission trips with congregation boards, lodging windows, and host holds on one chart - not a group text that loses the next passport check.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan a mission trip</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse mission services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Vesperlane provides congregation briefs, lodging-match desks, host stacks, kit routing, transfer logistics, and trip-week support across Dallas mission corridors.</p>
        <div class="grid-3">
            @foreach([
                ['congregation-brief','Congregation Brief','Teams and passports first.','https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1600&q=80'],
                ['lodging-match-desk','Lodging Match Desk','Campus notes before tickets.','https://images.unsplash.com/photo-1488085061387-422e29b40080?auto=format&fit=crop&w=1600&q=80'],
                ['host-stack','Host Stack','Days through last send-off.','https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Dallas churches choose Vesperlane</h2>
        <p class="lede">A faith-based mission travel agency that treats congregation briefs, lodging desks, and host logistics as one continuum teams can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Congregation boards that stick</h3>
                <p>Rosters and lodging notes live with the trip.</p>
            </div>
            <div class="panel">
                <h3>Lodging windows that do not drift</h3>
                <p>Host holds sit beside transfer maps.</p>
            </div>
            <div class="panel">
                <h3>ERP-run mission ops</h3>
                <p>Trips, kit packs, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Vesperlane ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>35</strong> Mission trips in pipeline</div>
                    <div class="metric"><strong>$640k</strong> Booking pipeline</div>
                    <div class="metric"><strong>13</strong> Open brief slots</div>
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
