@extends('layouts.app')

@section('title', 'Lumenpath Course Lab')
@section('meta_description', 'Austin course studio for curriculum design, cohort launches, and student success — modules, waitlists, and invoices live in one ERP so creators ship courses, not spreadsheets.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Lumenpath<br>Course Lab</h1>
        <p>Austin course studio for curriculum design, cohort launches, and student success — modules, waitlists, and invoices live in one ERP so creators ship courses, not spreadsheets.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a course consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore creator services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Lumenpath Course Lab delivers curriculum design, video production packages, cohort launch ops, membership funnels, student success retainers, and course audits for Austin and remote US creators.</p>
        <div class="grid-3">
            @foreach([
                ['curriculum-design','Curriculum Design','Outcome maps that survive production.','https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1600&q=80'],
                ['cohort-launch','Cohort Launch','Waitlists and kickoffs with capacity.','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['video-production-pack','Video Production Pack','Script-to-caption module packages.','https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Austin creators build with Lumenpath</h2>
        <p class="lede">A course lab that treats outline, production, and cohort ops as one pipeline — so launch day is not a scavenger hunt.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Sprint-visible delivery</h3>
                <p>Outlines, modules, and assessments sit on the same engagement card.</p>
            </div>
            <div class="panel">
                <h3>Cohort-ready ops</h3>
                <p>Waitlists, kickoffs, and office hours schedule against real capacity.</p>
            </div>
            <div class="panel">
                <h3>ERP-run launches</h3>
                <p>Assets, invoices, and student tickets share one timeline from draft to replay.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Lumenpath ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>18</strong> Active courses</div>
                    <div class="metric"><strong>$142k</strong> Launch pipeline</div>
                    <div class="metric"><strong>6</strong> Cohorts live</div>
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
