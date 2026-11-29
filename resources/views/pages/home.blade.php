@extends('layouts.app')

@section('title', 'Shutterquay Workshop Circuits')
@section('meta_description', 'Asheville photography workshops with critique boards, light windows, and lodging holds on one chart - not a scattered DM thread that loses the next golden-hour slot.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Shutterquay<br>Workshop Circuits</h1>
        <p>Asheville photography workshops with critique boards, light windows, and lodging holds on one chart - not a scattered DM thread that loses the next golden-hour slot.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan a workshop</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse workshop services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Shutterquay provides intake briefs, mentor-match desks, workshop itinerary stacks, gear packet routing, critique lodging logistics, and travel-week support across Asheville photography corridors.</p>
        <div class="grid-3">
            @foreach([
                ['intake-brief','Intake Brief','Genres and light goals first.','https://images.unsplash.com/photo-1452587925148-ce544e77eef1?auto=format&fit=crop&w=1600&q=80'],
                ['mentor-match-desk','Mentor Match Desk','Protocol notes before tickets.','https://images.unsplash.com/photo-1492693422560-2217c75128bf?auto=format&fit=crop&w=1600&q=80'],
                ['workshop-itinerary','Workshop Itinerary','Days through last critique close.','https://images.unsplash.com/photo-1493863641943-9b698ee4e4e0?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Asheville shooters choose Shutterquay</h2>
        <p class="lede">A photography workshop desk that treats intake briefs, mentor desks, and critique logistics as one continuum shooters can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Critique boards that stick</h3>
                <p>Light notes and mentor windows live with the trip.</p>
            </div>
            <div class="panel">
                <h3>Light windows that do not drift</h3>
                <p>Travel holds sit beside location maps.</p>
            </div>
            <div class="panel">
                <h3>ERP-run workshop ops</h3>
                <p>Workshops, kit packs, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Shutterquay ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>19</strong> Circuits in pipeline</div>
                    <div class="metric"><strong>$640k</strong> Booking pipeline</div>
                    <div class="metric"><strong>10</strong> Open intake slots</div>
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
