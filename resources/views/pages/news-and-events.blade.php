@extends('layouts.site')
@section('title', 'News and events')
@section('description', 'News, announcements and upcoming events from Mimi ni Kiongozi Foundation.')
@section('content')
<section class="container page-heading">
    <p class="eyebrow">News and events</p>
    <h1>Stories, updates<br>and <em>what’s next.</em></h1>
    <p class="heading-description">Follow the latest news, announcements and events from Mimi ni Kiongozi Foundation.</p>
</section>

<section class="container news-empty">
    <span class="news-mark" aria-hidden="true">✳</span>
    <p class="eyebrow">Stay connected</p>
    <h2>New updates<br>are on the way.</h2>
    <p>There are no news stories or events to share just yet. Please check back for updates about our work and community activities.</p>
    <a class="button" href="{{ route('contact') }}">Contact us <span aria-hidden="true">↗</span></a>
</section>
@endsection
