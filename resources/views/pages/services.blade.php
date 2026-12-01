@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Microschoolwell offers Micro-Class Skills Diagnostic, Mastery Math Coaching, Guided Reading Block, Broadway Studio Lab, Tiny-Group Learner Cohort, and Guide Progress Review across Denver, Aurora, Lakewood, Boulder & Front Range.</p>
        <div class="grid-3">
            @foreach([
                ['micro-class-skills-diagnostic','Micro-Class Skills Diagnostic','https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1600&q=80'],
                ['mastery-math-coaching','Mastery Math Coaching','https://images.unsplash.com/photo-1556761175-5973dc3718d1?auto=format&fit=crop&w=1600&q=80'],
                ['guided-reading-block','Guided Reading Block','https://images.unsplash.com/photo-1560868782122-28d2b8a9f1e1?auto=format&fit=crop&w=1600&q=80'],
                ['broadway-studio-lab','Broadway Studio Lab','https://images.unsplash.com/photo-1532187860170-429bf4b68bba?auto=format&fit=crop&w=1600&q=80'],
                ['tiny-group-learner-cohort','Tiny-Group Learner Cohort','https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1600&q=80'],
                ['guide-progress-review','Guide Progress Review','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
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
