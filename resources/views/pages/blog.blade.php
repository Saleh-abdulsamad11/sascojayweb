@extends('layouts.app')

@section('title', 'Blog | Sasco Jay Ltd')

@section('content')
<section class="site-section">
    <div class="site-container">
        <span class="site-kicker">Blog</span>
        <h1>Practical insights for modern software teams.</h1>
        <p class="site-lead">This section is ready for future Laravel-powered content, categories, tags, and search.</p>
    </div>
</section>

<section class="site-section" style="padding-top: 0;">
    <div class="site-container site-grid site-grid-3">
        @foreach([
            ['Building resilient software systems','A practical look at architecture decisions that support sustained growth.'],
            ['Why modern teams invest in training','The business impact of continuous learning and mentorship.'],
            ['Designing APIs for long-term scale','What to consider as your platform grows in complexity.'],
        ] as $post)
            <article class="site-card">
                <h2>{{ $post[0] }}</h2>
                <p>{{ $post[1] }}</p>
            </article>
        @endforeach
    </div>
</section>
@endsection
