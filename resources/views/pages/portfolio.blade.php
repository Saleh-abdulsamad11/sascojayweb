@extends('layouts.app')

@section('title', 'Portfolio | Sasco Jay Ltd')

@section('content')
<section class="site-section">
    <div class="site-container">
        <span class="site-kicker">Portfolio</span>
        <h1>Selected work that demonstrates our approach to digital product delivery.</h1>
    </div>
</section>

<section class="site-section" style="padding-top: 0;">
    <div class="site-container site-grid site-grid-2">
        @foreach([
            ['InsightHub CRM','A modular CRM that helped a service business unify sales, support, and reporting.','Laravel, Vue, PostgreSQL','Client: Brightlane','Results: 35% faster reporting and 2x better visibility.'],
            ['Northstar Analytics','A board-ready analytics suite for operations teams managing multiple business units.','React, Node.js, MySQL','Client: Northstar Group','Results: Reduced reporting overhead by 60%.'],
            ['BrightCare Mobile','A resilient mobile experience focused on reliability, offline support, and rapid onboarding.','Flutter, Firebase','Client: BrightCare','Results: Increased engagement by 40% in the first quarter.'],
            ['CommercePilot','An e-commerce support platform used by operations teams to manage customer requests professionally.','Laravel, Tailwind','Client: CommercePilot','Results: Cut support ticket handling time by 50%.'],
        ] as $project)
            <article class="site-card">
                <h2>{{ $project[0] }}</h2>
                <p>{{ $project[1] }}</p>
                <p><strong>Technologies:</strong> {{ $project[2] }}</p>
                <p>{{ $project[3] }}</p>
                <p>{{ $project[4] }}</p>
            </article>
        @endforeach
    </div>
</section>
@endsection
