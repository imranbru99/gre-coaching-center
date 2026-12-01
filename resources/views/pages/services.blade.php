@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Quantgrove offers GRE Baseline Diagnostic, Quant Foundations Track, Verbal Strategy Cohort, Adaptive Drill Pack, Full-Length Mock Lab, Grad School App Planning across Palo Alto, Mountain View, Menlo Park, Redwood City & South Bay.</p>
        <div class="grid-3">
            @foreach([
                ['gre-baseline-diagnostic','GRE Baseline Diagnostic','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80'],
                ['quant-foundations-track','Quant Foundations Track','https://images.unsplash.com/photo-1553877522-43269d4ea984?auto=format&fit=crop&w=1600&q=80'],
                ['verbal-strategy-cohort','Verbal Strategy Cohort','https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1600&q=80'],
                ['adaptive-drill-pack','Adaptive Drill Pack','https://images.unsplash.com/photo-1517245380407-10de1393bdab?auto=format&fit=crop&w=1600&q=80'],
                ['full-length-mock-lab','Full-Length Mock Lab','https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1600&q=80'],
                ['grad-school-app-planning','Grad School App Planning','https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1600&q=80'],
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
