@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Aispans offers AI Foundations Diagnostic, Linear Algebra Coaching, Model Documentation Block, Sand Hill Research Lab, AI Research Cohort, and Principal Researcher Review across Palo Alto, Menlo Park, Mountain View, Redwood City & Peninsula.</p>
        <div class="grid-3">
            @foreach([
                ['ai-foundations-diagnostic','AI Foundations Diagnostic','https://images.unsplash.com/photo-1526374965328-7f61d4dc18e9?auto=format&fit=crop&w=1600&q=80'],
                ['linear-algebra-coaching','Linear Algebra Coaching','https://images.unsplash.com/photo-1555949963-aa79daea5317?auto=format&fit=crop&w=1600&q=80'],
                ['model-documentation-block','Model Documentation Block','https://images.unsplash.com/photo-1563986768605-322da13575f3?auto=format&fit=crop&w=1600&q=80'],
                ['sand-hill-research-lab','Sand Hill Research Lab','https://images.unsplash.com/photo-1503676260728-1c00da237a0e?auto=format&fit=crop&w=1600&q=80'],
                ['ai-research-cohort','AI Research Cohort','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
                ['principal-researcher-review','Principal Researcher Review','https://images.unsplash.com/photo-1556756384-088ef2be4d70?auto=format&fit=crop&w=1600&q=80'],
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
