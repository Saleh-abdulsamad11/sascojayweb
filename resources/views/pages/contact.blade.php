@extends('layouts.app')

@section('title', 'Contact | Sasco Jay Ltd')

@section('content')
<section class="site-section">
    <div class="site-container">
        <span class="site-kicker">Contact</span>
        <h1>Let’s discuss your next software or training initiative.</h1>
        <p class="site-lead">Whether you need a new platform, technical guidance, or training for your team, we are ready to help.</p>
    </div>
</section>

<section class="site-section" style="padding-top: 0;">
    <div class="site-container site-grid site-grid-2">
        <div class="site-panel-dark">
            <h2>Get in touch</h2>
            <ul class="site-list">
                <li><strong>Email:</strong> hello@sascojay.com</li>
                <li><strong>Phone:</strong> +234 800 000 0000</li>
                <li><strong>Office:</strong> Lagos, Nigeria</li>
            </ul>
        </div>
        <div class="site-card">
            @if (session('status'))
                <div class="site-message">{{ session('status') }}</div>
            @endif

            <form action="{{ route('contact.submit') }}" method="POST" class="site-form" style="margin-top: 1rem;">
                @csrf
                <div class="site-grid site-grid-2">
                    <div>
                        <label for="name">Name</label>
                        <input id="name" name="name" value="{{ old('name') }}" />
                        @error('name')<p class="site-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" />
                        @error('email')<p class="site-error">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="site-grid site-grid-2">
                    <div>
                        <label for="phone">Phone</label>
                        <input id="phone" name="phone" value="{{ old('phone') }}" />
                    </div>
                    <div>
                        <label for="company">Company</label>
                        <input id="company" name="company" value="{{ old('company') }}" />
                    </div>
                </div>
                <div>
                    <label for="message">Project details</label>
                    <textarea id="message" name="message" rows="5">{{ old('message') }}</textarea>
                    @error('message')<p class="site-error">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="site-btn site-btn-primary">Send message</button>
            </form>
        </div>
    </div>
</section>
@endsection
