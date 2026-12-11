@extends('layouts.site')
@section('title', 'About us')
@section('description', 'Learn about Mimi ni Kiongozi Foundation, our vision, mission, values, programs and the communities we serve.')
@section('content')
<section class="container page-heading">
    <p class="eyebrow">About us</p>
    <h1>Inspiring leaders.<br>Building <em>stronger communities.</em></h1>
    <p class="heading-description">Mimi ni Kiongozi Foundation is dedicated to inspiring and empowering youth, women and children to discover their leadership potential and to build a just, inclusive and sustainable society. Through leadership training, mentorship, skills development and community-based programs, we work to build self-confidence, advance gender equality, protect the environment and support those in need.</p>
</section>

<section class="purpose-section" aria-label="Our vision and mission">
    <div class="container purpose-grid">
        <article class="vision-block"><span class="purpose-number">01 / Our vision</span><h2>The future<br>we believe in.</h2><p>{{ config('ngo.vision') }}</p><span class="purpose-decoration" aria-hidden="true">↗</span></article>
        <article class="mission-block"><span class="purpose-number">02 / Our mission</span><h2>The work<br>that gets us there.</h2><p>{{ config('ngo.mission') }}</p></article>
    </div>
</section>

<section class="container identity-section about-identity">
    <div><p class="eyebrow">Meaning of the name</p><h2>Mimi ni Kiongozi.<br><em>I am a leader.</em></h2><p>Mimi ni Kiongozi is a Swahili phrase meaning “I Am a Leader.” It reflects self-belief, responsibility, and the idea that leadership begins with oneself.</p><div class="value-tags"><span>Integrity</span><span>Equality</span><span>Care</span><span>Sustainability</span></div></div>
    <figure class="logo-photo"><img src="{{ asset('images/brand-logo.png') }}" alt="Mimi Ni Kiongozi logo with the motto Kila Mtu ni Kiongozi" width="564" height="548" loading="lazy" decoding="async"><figcaption>Our name. Our belief. Our shared purpose.</figcaption></figure>
</section>

<section class="about-band">
    <div class="container about-section">
        <div class="about-section-heading"><p class="eyebrow">What guides us</p><h2>Our core values</h2><p>These principles shape how we lead, serve and work alongside our communities.</p></div>
        <ol class="about-card-grid values-grid">
            <li><span>01</span><h3>Leadership by Example</h3><p>We embody the change we seek to create.</p></li>
            <li><span>02</span><h3>Integrity and Accountability</h3><p>We uphold honesty, transparency and responsibility in all we do.</p></li>
            <li><span>03</span><h3>Empowerment and Self-Confidence</h3><p>We affirm the dignity, worth and potential of every person.</p></li>
            <li><span>04</span><h3>Gender Equality and Social Inclusion</h3><p>We champion equal rights, opportunities and participation for all.</p></li>
            <li><span>05</span><h3>Compassion, Gratitude and Service</h3><p>We serve vulnerable communities with empathy and a spirit of thanksgiving.</p></li>
            <li><span>06</span><h3>Environmental Stewardship</h3><p>We are committed to protecting and restoring the environment for present and future generations.</p></li>
            <li><span>07</span><h3>Child-Centered Development</h3><p>We prioritize the protection, well-being, education and empowerment of children.</p></li>
            <li><span>08</span><h3>Collaboration and Commitment</h3><p>We foster teamwork, partnerships and sustained commitment for lasting impact.</p></li>
        </ol>
    </div>
</section>

<section class="container about-section">
    <div class="about-section-heading"><p class="eyebrow">Where we are headed</p><h2>Strategic objectives</h2><p>Our objectives turn our mission into practical, lasting action.</p></div>
    <ol class="about-card-grid objectives-grid">
        <li><span>01</span><h3>Leadership Development</h3><p>Provide transformative leadership training and mentorship programs for youth and women.</p></li>
        <li><span>02</span><h3>Personal Development</h3><p>Strengthen self-confidence, resilience and life skills through workshops, seminars and coaching.</p></li>
        <li><span>03</span><h3>Women’s Economic Empowerment</h3><p>Advance the socio-economic empowerment of women and youth through entrepreneurship training, vocational skills, financial literacy and access to opportunities, while engaging men and boys as partners in building equal and inclusive communities.</p></li>
        <li><span>04</span><h3>Gender Equality</h3><p>Promote gender equality and enhance the meaningful participation of women and girls in leadership and decision-making.</p></li>
        <li><span>05</span><h3>Child Welfare and Protection</h3><p>Support children’s holistic development through access to education, mentorship, health and nutrition awareness, psychosocial support, child protection and basic needs.</p></li>
        <li><span>06</span><h3>Environmental Conservation</h3><p>Drive environmental sustainability through tree planting, community clean-up initiatives, climate awareness and conservation education.</p></li>
        <li><span>07</span><h3>Philanthropy and Social Support</h3><p>Implement charitable, thanksgiving and community support initiatives for vulnerable populations, such as orphans, widows and the elderly, including health awareness and wellbeing support.</p></li>
        <li><span>08</span><h3>Civic Engagement</h3><p>Promote a culture of volunteerism, active citizenship and community engagement.</p></li>
        <li><span>09</span><h3>Strategic Partnerships</h3><p>Build and sustain local, national and international partnerships and leadership networks for collective impact.</p></li>
    </ol>
</section>

<section class="container about-section audience-approach">
    <div>
        <div class="about-section-heading"><p class="eyebrow">Who we serve</p><h2>Our target groups</h2></div>
        <div class="audience-card"><h3>Primary target groups</h3><ul>
            <li><strong>Youth:</strong> Girls, boys, young women and young men, for leadership, mentorship, self-confidence and life skills.</li>
            <li><strong>Women:</strong> For economic empowerment, leadership and participation in decision-making.</li>
            <li><strong>Children:</strong> For education, protection, health and nutrition awareness, psychosocial support and basic needs.</li>
            <li><strong>Communities in need:</strong> Orphans, widows and older people reached through charitable and social support initiatives.</li>
        </ul></div>
        <div class="audience-card"><h3>Secondary target groups</h3><ul>
            <li><strong>Men and boys:</strong> Engaged as partners in promoting gender equality and inclusive communities.</li>
            <li><strong>Communities:</strong> Reached through environmental conservation, clean-up campaigns, volunteerism and civic engagement.</li>
            <li><strong>Schools, local leaders and institutions:</strong> Partners for training, awareness and outreach.</li>
        </ul></div>
    </div>
    <div>
        <div class="about-section-heading"><p class="eyebrow">How we work</p><h2>Our approach</h2></div>
        <div class="approach-list">
            <article><span>01</span><div><h3>Training and Mentorship</h3><p>Leadership training, workshops, seminars and one-to-one mentoring.</p></div></article>
            <article><span>02</span><div><h3>Community-Based Programs</h3><p>Activities designed with and for the communities we serve.</p></div></article>
            <article><span>03</span><div><h3>Volunteerism and Partnerships</h3><p>Working with volunteers, institutions and partners for collective impact.</p></div></article>
            <article><span>04</span><div><h3>Inclusion and Integrity</h3><p>Equal participation for all, and transparent, accountable practice.</p></div></article>
        </div>
    </div>
</section>

<section class="container partnership-callout">
    <div><p class="eyebrow">Partnerships</p><h2>Let’s create lasting<br><em>impact together.</em></h2><p>We welcome partnerships with government institutions, non-governmental organizations, schools, community groups, businesses and development partners who share our vision of a just, inclusive and sustainable society.</p></div>
    <a class="button button-yellow" href="{{ route('contact') }}">Partner with us <span aria-hidden="true">↗</span></a>
</section>

<section class="container simple-cta"><h2>A shared purpose is<br>stronger with <em>you.</em></h2><a class="button" href="{{ route('contact') }}">Connect with us <span aria-hidden="true">↗</span></a></section>
@endsection
