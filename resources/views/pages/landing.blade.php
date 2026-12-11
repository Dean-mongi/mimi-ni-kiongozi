@extends('layouts.site')
@section('title', 'Welcome')
@section('body-class', 'landing-page')
@section('content')
<section class="landing-hero container">
    <div class="hero-copy reveal">
        <p class="eyebrow"><span class="dot"></span> A leader lives in every one of us</p>
        <h1>Mimi Ni<br><span class="underlined">Kiongozi.</span></h1>
        <p class="swahili">“Kila Mtu ni Kiongozi”</p>
        <p class="hero-description">Inspiring youth, women and children to discover their self-worth, find their voice and lead positive change.</p>
        <div class="actions"><a class="button" href="{{ route('home') }}">Discover our work <span aria-hidden="true">↗</span></a><a class="text-link" href="{{ route('about') }}">Meet our purpose <span aria-hidden="true">→</span></a></div>
        <div class="hero-note"><span class="note-line"></span><span>Rooted in care. Driven by possibility.</span></div>
    </div>
    <div class="hero-visual reveal">
        <span class="sun-circle" aria-hidden="true"></span>
        <figure class="hero-photo"><img src="{{ asset('images/community.jpg') }}" alt="Women and children gathered together, waving and smiling" width="1800" height="1202" fetchpriority="high" decoding="async"><figcaption>Illustrative community photography · Unsplash</figcaption></figure>
        <div class="photo-note"><span class="spark" aria-hidden="true">✳</span><span>Stronger voices.<br><strong>Stronger communities.</strong></span></div>
        <span class="orbit-text" aria-hidden="true">GROW • LEAD • GIVE BACK</span>
    </div>
</section>
<section class="belief-strip"><div class="container belief-inner"><p>Small beginnings.<br><strong>Meaningful change.</strong></p><div><span>01 /</span> Empower individuals</div><div><span>02 /</span> Build equality</div><div><span>03 /</span> Care for community</div></div></section>
<section class="container welcome-intro"><p class="eyebrow">This is where possibility begins</p><h2>A more caring world starts<br>with the leader in <em>you.</em></h2><a class="text-link" href="{{ route('home') }}">Step inside Mimi Ni Kiongozi <span aria-hidden="true">→</span></a></section>
@endsection
