@extends('layouts.app')

@section('title', 'Palmspan Snowbird Travel')
@section('meta_description', 'Phoenix snowbird seasons with arrival boards, lodging windows, and return holds on one chart - not a flyer that loses the next warm-month rate.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Palmspan<br>Snowbird Travel</h1>
        <p>Phoenix snowbird seasons with arrival boards, lodging windows, and return holds on one chart - not a flyer that loses the next warm-month rate.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan a snowbird season</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse snowbird services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Palmspan provides seasonal briefs, lodging-match desks, sunbelt stacks, comfort routing, transfer logistics, and trip-week support across Phoenix snowbird corridors.</p>
        <div class="grid-3">
            @foreach([
                ['seasonal-brief','Seasonal Brief','Dates and climate first.','https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1600&q=80'],
                ['lodging-match-desk','Lodging Match Desk','HOA notes before tickets.','https://images.unsplash.com/photo-1516483638261-f4dbaf036cab?auto=format&fit=crop&w=1600&q=80'],
                ['sunbelt-stack','Sunbelt Stack','Months through last warm return.','https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Phoenix snowbirds choose Palmspan</h2>
        <p class="lede">A snowbird travel agency that treats seasonal briefs, lodging desks, and return logistics as one continuum winter migrants can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Seasonal boards that stick</h3>
                <p>Arrival dates and lodging notes live with the trip.</p>
            </div>
            <div class="panel">
                <h3>Lodging windows that do not drift</h3>
                <p>Return holds sit beside transfer maps.</p>
            </div>
            <div class="panel">
                <h3>ERP-run snowbird ops</h3>
                <p>Trips, comfort packs, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Palmspan ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>48</strong> Snowbird seasons in pipeline</div>
                    <div class="metric"><strong>$920k</strong> Booking pipeline</div>
                    <div class="metric"><strong>19</strong> Open brief slots</div>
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
