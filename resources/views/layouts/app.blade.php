<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Sasco Jay Ltd delivers modern software development, consultancy, training, and technical support for ambitious businesses.">
        <meta property="og:title" content="Sasco Jay Ltd | Software Development & Technology Consulting">
        <meta property="og:description" content="We build reliable digital products and help teams grow with modern engineering practices.">
        <meta property="og:type" content="website">
        <meta name="twitter:card" content="summary_large_image">
        <title>@yield('title', 'Sasco Jay Ltd')</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

        <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    </head>
    <body class="site-shell">
        <header class="site-header">
            <div class="site-container">
                <a href="{{ route('home') }}" class="site-brand">
                    <span class="site-brand-mark">SJ</span>
                    <span>
                        <strong>Sasco Jay Ltd</strong>
                        <span>Technology consultancy & engineering</span>
                    </span>
                </a>
                <nav class="site-nav">
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                    <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a>
                    <a href="{{ route('services') }}" class="{{ request()->routeIs('services') ? 'active' : '' }}">Services</a>
                    <a href="{{ route('portfolio') }}" class="{{ request()->routeIs('portfolio') ? 'active' : '' }}">Portfolio</a>
                    <a href="{{ route('training') }}" class="{{ request()->routeIs('training') ? 'active' : '' }}">Training</a>
                    <a href="{{ route('blog') }}" class="{{ request()->routeIs('blog') ? 'active' : '' }}">Blog</a>
                    <a href="{{ route('contact') }}" class="site-btn site-btn-primary">Contact</a>
                </nav>
            </div>
        </header>

        <main class="site-main">
            @yield('content')
        </main>

        <footer class="site-footer">
            <div class="site-container">
                <div>
                    <h3>Sasco Jay Ltd</h3>
                    <p>Modern software engineering, digital transformation, and practical IT training for businesses building the next generation of products.</p>
                </div>
                <div>
                    <h4>Quick links</h4>
                    <ul>
                        <li><a href="{{ route('about') }}">About</a></li>
                        <li><a href="{{ route('services') }}">Services</a></li>
                        <li><a href="{{ route('portfolio') }}">Portfolio</a></li>
                        <li><a href="{{ route('contact') }}">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Services</h4>
                    <ul>
                        <li>Custom software</li>
                        <li>Cloud solutions</li>
                        <li>Technical consulting</li>
                        <li>Corporate training</li>
                    </ul>
                </div>
                <div>
                    <h4>Reach us</h4>
                    <ul>
                        <li>hello@sascojay.com</li>
                        <li>+234 800 000 0000</li>
                        <li>Lagos, Nigeria</li>
                    </ul>
                </div>
            </div>
        </footer>
    </body>
</html>
