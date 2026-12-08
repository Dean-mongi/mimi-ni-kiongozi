@extends('layouts.site')
@section('title', 'Programmes')
@section('description', 'Explore the leadership, empowerment, equality, child welfare and community programmes of Mimi ni Kiongozi Foundation.')
@section('content')
<section class="container page-heading">
    <p class="eyebrow">Our programmes</p>
    <h1>Practical work.<br><em>Lasting change.</em></h1>
    <p class="heading-description">We turn our mission into action through programmes that build leadership, expand opportunity and strengthen inclusive communities.</p>
</section>

<section class="about-band">
    <div class="container about-section">
        <div class="about-section-heading"><p class="eyebrow">What we do</p><h2>Programmes for people and communities</h2><p>Our work responds to community priorities and supports people to lead, grow and participate.</p></div>
        <article class="featured-programme">
            <div class="featured-programme-heading"><span class="programme-index">01 / Youth leadership</span><h3>Kijana na Uongozi</h3><p class="programme-translation">Youth and Leadership</p></div>
            <div class="featured-programme-copy">
                <p>Kijana na Uongozi (Youth and Leadership) is a coaching and mentorship programme that equips young Tanzanians to lead with confidence, skills and service for their communities.</p>
                <p>Whether you are a university student, a young person eager to grow, or a partner who believes in the next generation, we warmly invite you to walk with us.</p>
                <p>Every participant will leave with more than inspiration, They will leave with a personal commitment to lead and to make a difference where they live.</p>
                <div class="subprogramme"><span class="subprogramme-label">Sub-programme</span><h4>Kiongozi Masterclass</h4></div>
            </div>
        </article>

    </div>
</section>

<section class="container simple-cta"><h2>Let’s build stronger<br><em>communities.</em></h2><a class="button" href="{{ route('contact') }}">Work with us <span aria-hidden="true">↗</span></a></section>
@endsection
