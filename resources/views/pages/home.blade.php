@extends('layouts.app')

@section('title', 'Lenspaw Studio')
@section('meta_description', 'Pet portrait sessions across Portland — outdoor adventures, calm studio sets, and gallery delivery that keeps breeders and families on one booking record.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Lenspaw<br>Studio</h1>
        <p>Pet portrait sessions across Portland — outdoor adventures, calm studio sets, and gallery delivery that keeps breeders and families on one booking record.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a session</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View photography packages</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Lenspaw offers outdoor pet sessions, studio portraits, multi-pet family shoots, breeder litters, event coverage, and fine-art print packages across greater Portland.</p>
        <div class="grid-3">
            @foreach([
                ['outdoor-session','Outdoor Session','Soft-light park and trail portraits.','https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1600&q=80'],
                ['studio-portrait','Studio Portrait','Clean breed and headshot sets.','https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=1600&q=80'],
                ['print-package','Fine-Art Prints','Archival prints from gallery selects.','https://images.unsplash.com/photo-1450778869180-41d0601e046e?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Portland books Lenspaw</h2>
        <p class="lede">Photographers who treat temperament, lighting, and gallery deadlines as one system — not a chaotic inbox of phone snaps.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Temperament-first shoots</h3>
                <p>We pace sessions around your pet\'s energy so portraits look natural, not forced.</p>
            </div>
            <div class="panel">
                <h3>Gallery on schedule</h3>
                <p>Selects and retouches stay on the job record so you are not chasing files.</p>
            </div>
            <div class="panel">
                <h3>ERP-run bookings</h3>
                <p>Deposits, props, and print orders sync for studio staff and clients.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Lenspaw ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>16</strong> Sessions</div>
                    <div class="metric"><strong>$74k</strong> Pipeline</div>
                    <div class="metric"><strong>28</strong> Print kits</div>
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
