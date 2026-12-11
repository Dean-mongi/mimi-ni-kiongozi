<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#123e62">
    <title>@yield('title') | Mimi Ni Kiongozi</title>
    <meta name="description" content="@yield('description', 'Inspiring, equipping and empowering youth, women and children to lead with integrity and build caring communities.')">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preload" href="{{ asset('fonts/poppins-400.ttf') }}" as="font" type="font/ttf" crossorigin>
    <link rel="preload" href="{{ asset('fonts/poppins-600.ttf') }}" as="font" type="font/ttf" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v=2">
    <script src="{{ asset('js/site.js') }}?v=2" defer></script>
</head>
<body class="@yield('body-class')">
<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="{{ route('landing') }}" aria-label="Mimi Ni Kiongozi — welcome">
            <span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 54 60"><path d="M37 4C10 4 0 25 10 44c5 10 17 14 31 10" fill="none" stroke="currentColor" stroke-width="4"/><circle cx="29" cy="17" r="7" fill="#188456"/><path d="M17 29q13 7 30-4L35 44H20l-7 10 8-20z" fill="#188456"/></svg></span>
            <span class="brand-type">MIMI NI<br>KIONGOZI<span>Kila Mtu ni Kiongozi</span></span>
        </a>
        <button class="menu-toggle" aria-expanded="false" aria-controls="main-navigation">Menu <span aria-hidden="true">☰</span></button>
        <nav id="main-navigation" aria-label="Main navigation">
            @foreach(['landing' => 'Welcome', 'home' => 'Home', 'about' => 'About us', 'programmes' => 'Programmes', 'news-and-events' => 'News and events', 'contact' => 'Contact'] as $route => $label)
            <a href="{{ route($route) }}" @if(request()->routeIs($route)) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
            <a class="button button-small" href="{{ route('contact') }}">Get involved <span aria-hidden="true">↗</span></a>
        </nav>
    </div>
</header>
<main id="main">@yield('content')</main>
<footer class="site-footer">
    <div class="container footer-top">
        <div><a class="footer-brand" href="{{ route('landing') }}">Mimi Ni Kiongozi<span>.</span></a><p>Every person has the potential to lead.</p></div>
        <div class="footer-links"><a href="{{ route('home') }}">Home</a><a href="{{ route('about') }}">About us</a><a href="{{ route('programmes') }}">Programmes</a><a href="{{ route('news-and-events') }}">News and events</a><a href="{{ route('contact') }}">Contact</a></div>
        <div class="footer-contact"><span>Let’s connect</span><a href="tel:{{ config('ngo.phone_link') }}">{{ config('ngo.phone') }} ↗</a></div>
    </div>
    <div class="container footer-bottom"><span>© {{ date('Y') }} Mimi Ni Kiongozi. All rights reserved.</span><span>Leadership. Equality. Community.</span></div>
</footer>
</body>
</html>
