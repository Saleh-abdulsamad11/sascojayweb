@extends('layouts.app')

@section('title', 'Sasco Jay Ltd | Software Development & Consulting')

@section('content')
<section class="site-section">
    <div class="site-container site-hero">
        <div>
            <span class="site-pill">Technology consultancy and software engineering</span>
            <h1>We build software that helps ambitious teams move faster.</h1>
            <p class="site-lead">Sasco Jay Ltd partners with founders, SMEs, and enterprises to design resilient products, modernize digital operations, and unlock measurable growth through technology.</p>
            <div class="site-hero-actions">
                <a href="{{ route('contact') }}" class="site-btn site-btn-primary">Book a consultation</a>
                <a href="{{ route('portfolio') }}" class="site-btn site-btn-secondary">Explore our work</a>
            </div>
            <div class="site-grid site-grid-3" style="margin-top: 1.5rem;">
                <div class="site-card">
                    <strong>120+</strong>
                    <p>Projects delivered</p>
                </div>
                <div class="site-card">
                    <strong>15 yrs</strong>
                    <p>Combined expertise</p>
                </div>
                <div class="site-card">
                    <strong>24/7</strong>
                    <p>Technical support</p>
                </div>
            </div>
        </div>
        <div class="site-panel-dark">
            <span class="site-kicker">What we offer</span>
            <ul class="site-list">
                <li>Custom software development and product strategy.</li>
                <li>Web and mobile applications built for scale.</li>
                <li>Corporate IT training and mentorship programs.</li>
                <li>Digital transformation and technical support.</li>
            </ul>
        </div>
    </div>
</section>

<section class="site-section">
    <div class="site-container">
        <div class="site-actions" style="margin-top:0; justify-content:space-between; align-items:center;">
            <div>
                <span class="site-kicker">Services overview</span>
                <h2>Specialists in modern digital delivery</h2>
            </div>
            <a href="{{ route('services') }}">View all services</a>
        </div>
        <div class="site-grid site-grid-4" style="margin-top: 1.5rem;">
            @foreach([
                ['Software Development','End-to-end product engineering for startups and enterprises.'],
                ['Technical Consulting','Architecture, modernization, and delivery coaching.'],
                ['Cloud Solutions','Scalable infrastructure and reliable operations.'],
                ['IT Training','Hands-on mentoring for teams and individual developers.'],
            ] as $service)
                <div class="site-card">
                    <h3>{{ $service[0] }}</h3>
                    <p>{{ $service[1] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="site-section" style="padding-top: 0;">
    <div class="site-container site-panel-dark">
        <div class="site-grid site-grid-2">
            <div>
                <span class="site-kicker">Why choose us</span>
                <h2>Built on clarity, quality, and measurable outcomes</h2>
            </div>
            <div class="site-grid site-grid-2">
                @foreach([
                    ['Trusted delivery','We combine strategic thinking with practical execution.'],
                    ['Secure engineering','We follow strong coding, testing, and deployment practices.'],
                    ['Supportive partnership','You get a team that stays close to your goals.'],
                    ['Future-ready','We prepare your systems for growth and change.'],
                ] as $item)
                    <div class="site-card" style="background: rgba(255,255,255,0.92);">
                        <h3>{{ $item[0] }}</h3>
                        <p>{{ $item[1] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="site-section">
    <div class="site-container">
        <div class="site-actions" style="margin-top:0; justify-content:space-between; align-items:center;">
            <div>
                <span class="site-kicker">Featured projects</span>
                <h2>A sample of what we have built</h2>
            </div>
            <a href="{{ route('portfolio') }}">See portfolio</a>
        </div>
        <div class="site-grid site-grid-3" style="margin-top: 1.5rem;">
            @foreach([
                ['InsightHub CRM','A modular CRM platform for a fast-growing service provider.','Laravel, Vue, Tailwind'],
                ['BrightCare Mobile','A patient engagement app designed for reliable offline workflows.','Flutter, Firebase'],
                ['Northstar Analytics','A modern reporting dashboard for operational forecasting.','React, Node.js, PostgreSQL'],
            ] as $project)
                <article class="site-card">
                    <h3>{{ $project[0] }}</h3>
                    <p>{{ $project[1] }}</p>
                    <p><strong>{{ $project[2] }}</strong></p>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="site-section">
    <div class="site-container site-card">
        <div class="site-actions" style="margin-top:0; justify-content:space-between; align-items:center;">
            <div>
                <span class="site-kicker">Ready to move forward?</span>
                <h2>Let’s build your next digital advantage.</h2>
            </div>
            <a href="{{ route('contact') }}" class="site-btn site-btn-primary">Start a conversation</a>
        </div>
    </div>
</section>
@endsection
