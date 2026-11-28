@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Lumenpath Course Lab delivers curriculum design, video production packages, cohort launch ops, membership funnels, student success retainers, and course audits for Austin and remote US creators.</p>
        <div class="grid-3">
            @foreach([
                ['curriculum-design','Curriculum Design','https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1600&q=80'],
                ['video-production-pack','Video Production Pack','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['cohort-launch','Cohort Launch','https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1600&q=80'],
                ['membership-funnel','Membership Funnel','https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=1600&q=80'],
                ['student-success-retainer','Student Success Retainer','https://images.unsplash.com/photo-1588196749598-78bd1ebae6d0?auto=format&fit=crop&w=1600&q=80'],
                ['course-audit','Course Audit','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80'],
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
