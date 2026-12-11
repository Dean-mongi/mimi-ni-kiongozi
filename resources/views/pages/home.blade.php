@extends('layouts.site')
@section('title', 'Home')
@section('content')
<section class="container page-heading split-heading"><div><p class="eyebrow">Our community. Our shared future.</p><h1>Helping potential<br>become <em>possibility.</em></h1></div><p>We inspire, equip and empower youth, women and children to find their confidence and contribute to a just, inclusive and sustainable society.</p></section>
<section class="container home-intro">
    <figure class="wide-photo"><img src="{{ asset('images/together.jpg') }}" alt="A smiling community group standing together" width="1800" height="1200" loading="eager" decoding="async"><figcaption>Illustrative community photography · Unsplash</figcaption></figure>
    <div class="intro-panel"><p class="eyebrow">Who we are</p><h2>Leadership isn’t a title.<br>It’s a way of <em>living.</em></h2><p>Mimi Ni Kiongozi brings leadership, self-worth and community care together. Through training, mentorship, skills development and community-based programs, we help people unlock their potential to lead positive change.</p><a class="text-link" href="{{ route('about') }}">Read our vision & mission <span aria-hidden="true">→</span></a></div>
</section>
<section class="programs-section"><div class="container"><div class="section-heading"><div><p class="eyebrow">What guides our work</p><h2>Five paths.<br>One shared purpose.</h2></div><p>Growing confident leaders.<br>Building thriving communities.</p></div><div class="program-list">
    @foreach(config('ngo.programs') as $program)
    <article class="program-row"><span class="program-number">0{{ $loop->iteration }}</span><h3>{{ $program['name'] }}</h3><p>{{ $program['description'] }}</p><span class="program-symbol" aria-hidden="true">↗</span></article>
    @endforeach
</div></div></section>
<section class="container contact-banner"><div><p class="eyebrow">Be part of something meaningful</p><h2>Let’s make a<br>difference, together.</h2></div><div><p>Speak with {{ config('ngo.contact_name') }} about getting involved.</p><a class="phone-link" href="tel:{{ config('ngo.phone_link') }}">{{ config('ngo.phone') }}</a><a class="button" href="{{ route('contact') }}">Get in touch <span aria-hidden="true">↗</span></a></div></section>
@endsection
