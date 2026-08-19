@extends('layouts.app')

@section('title', 'Services | Sasco Jay Ltd')

@section('content')
<section class="site-section">
    <div class="site-container">
        <span class="site-kicker">Services</span>
        <h1>A complete set of technology services for growth-minded organizations.</h1>
    </div>
</section>

<section class="site-section" style="padding-top: 0;">
    <div class="site-container site-grid site-grid-3">
        @foreach([
            ['Software Development','Building reliable web, desktop, and mobile products with modern engineering standards.'],
            ['Custom Systems','Designing workflows and systems tailored to the way your business operates.'],
            ['Web Development','Responsive and high-performing applications with a strong user experience.'],
            ['Mobile Development','Native and cross-platform apps for modern product teams.'],
            ['API Development','Secure integrations, backend services, and partner connectivity.'],
            ['Cloud Solutions','Scalable hosting, deployment automation, and modern infrastructure.'],
            ['Technical Consulting','Architecture review, digital transformation strategy, and mentoring.'],
            ['IT Training','Corporate workshops, upskilling sessions, and mentorship.'],
            ['Maintenance & Support','Reliable operations support, issue resolution, and continuous improvement.'],
        ] as $service)
            <div class="site-card">
                <h2>{{ $service[0] }}</h2>
                <p>{{ $service[1] }}</p>
            </div>
        @endforeach
    </div>
</section>
@endsection
