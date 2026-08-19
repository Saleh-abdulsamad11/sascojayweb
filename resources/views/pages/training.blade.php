@extends('layouts.app')

@section('title', 'Training | Sasco Jay Ltd')

@section('content')
<section class="site-section">
    <div class="site-container">
        <span class="site-kicker">Training</span>
        <h1>Practical training programs designed to help teams and individuals grow faster.</h1>
    </div>
</section>

<section class="site-section" style="padding-top: 0;">
    <div class="site-container site-grid site-grid-2">
        @foreach([
            ['Laravel','4 weeks','Intermediate','Hands-on development patterns, architecture, testing, and deployment.','Build a production-ready Laravel application.'],
            ['PHP','3 weeks','Beginner to Intermediate','Core programming, modern syntax, best practices, and coding standards.','Write clean and maintainable PHP solutions.'],
            ['React','4 weeks','Intermediate','State management, component design, and API consumption.','Create responsive frontend experiences.'],
            ['System Design','6 weeks','Advanced','Scalable architecture, trade-offs, and service design.','Approach complex engineering problems confidently.'],
        ] as $program)
            <article class="site-card">
                <h2>{{ $program[0] }}</h2>
                <p><strong>Duration:</strong> {{ $program[1] }}</p>
                <p><strong>Level:</strong> {{ $program[2] }}</p>
                <p>{{ $program[3] }}</p>
                <p><strong>Learning outcome:</strong> {{ $program[4] }}</p>
                <p style="margin-top: 1rem;"><a href="{{ route('contact') }}" class="site-btn site-btn-primary">Register interest</a></p>
            </article>
        @endforeach
    </div>
</section>
@endsection
