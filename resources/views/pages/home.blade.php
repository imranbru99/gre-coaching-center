@extends('layouts.app')

@section('title', 'Quantgrove GRE Coach')
@section('meta_description', 'Quantgrove connects gre baseline diagnostic, quant foundations track, verbal strategy cohort, adaptive drill pack, and planning sessions on one ERP — so practice scores, coach notes, and invoices stop living in scattered spreadsheets.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Quantgrove<br>GRE Coaching Center</h1>
        <p>Quantgrove connects gre baseline diagnostic, quant foundations track, verbal strategy cohort, adaptive drill pack, and planning sessions on one ERP — so practice scores, coach notes, and invoices stop living in scattered spreadsheets.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a GRE baseline</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore GRE tracks</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Quantgrove offers GRE Baseline Diagnostic, Quant Foundations Track, Verbal Strategy Cohort, Adaptive Drill Pack, Full-Length Mock Lab, Grad School App Planning across Palo Alto, Mountain View, Menlo Park, Redwood City & South Bay.</p>
        <div class="grid-3">
            @foreach([
                ['gre-baseline-diagnostic','GRE Baseline Diagnostic','Plans families can follow week to week.','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80'],
                ['quant-foundations-track','Quant Foundations Track','Plans families can follow week to week.','https://images.unsplash.com/photo-1553877522-43269d4ea984?auto=format&fit=crop&w=1600&q=80'],
                ['verbal-strategy-cohort','Verbal Strategy Cohort','Plans families can follow week to week.','https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Redwood City learners choose Quantgrove</h2>
        <p class="lede">A GRE coaching center that treats diagnostics, weekly coaching, and practice logs as one plan — not a stack of unmarked booklets.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Diagnostic-first paths</h3>
                <p>Baselines map gaps before the calendar fills with generic drills.</p>
            </div>
            <div class="panel">
                <h3>Coach notes teachers trust</h3>
                <p>Session summaries stay on the learner record for parents and advisers.</p>
            </div>
            <div class="panel">
                <h3>ERP-run enrollments</h3>
                <p>Hours, materials, invoices, and test dates stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Quantgrove ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>72</strong> Active learners</div>
                    <div class="metric"><strong>$124k</strong> Pipeline</div>
                    <div class="metric"><strong>18</strong> Slots open</div>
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
