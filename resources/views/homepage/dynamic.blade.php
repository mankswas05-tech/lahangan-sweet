{{-- Integrasikan section loop ini ke layout homepage publik milik aplikasi. --}}
@extends('layouts.public')

@section('content')
@foreach ($sections as $section)
    @continue(!$section->is_active)

    @switch($section->section_key)
        @case('hero')
            <section id="beranda" class="hero" @if($section->image_url) style="background-image:linear-gradient(90deg,rgba(10,28,20,.82),rgba(10,28,20,.18)),url('{{ $section->image_url }}')" @endif>
                <div class="hero-content">
                    @if($section->eyebrow)<div class="eyebrow">{{ $section->eyebrow }}</div>@endif
                    <h1>{{ $section->title }}</h1>
                    @if($section->body)<p>{{ $section->body }}</p>@endif
                    @if($section->button_label)<a class="btn" href="{{ $section->button_url ?: '#' }}">{{ $section->button_label }} ↗</a>@endif
                </div>
            </section>
            @break

        @case('about')
            <section id="tentang" class="intro">
                @if($section->image_url)<img src="{{ $section->image_url }}" alt="{{ $section->title }}" class="intro-image">@endif
                <div>
                    @if($section->eyebrow)<div class="section-kicker">{{ $section->eyebrow }}</div>@endif
                    <h2>{{ $section->title }}</h2>
                    <p>{{ $section->body }}</p>
                </div>
            </section>
            @break

        @case('experiences')
            <section id="pengalaman" class="experiences">
                <header class="section-head">
                    @if($section->eyebrow)<div class="section-kicker">{{ $section->eyebrow }}</div>@endif
                    <h2>{{ $section->title }}</h2>
                    <p>{{ $section->body }}</p>
                </header>
                <div class="cards">
                    @foreach(data_get($section->extra, 'cards', []) as $card)
                        <article class="experience">
                            <h3>{{ $card['title'] ?? '' }}</h3>
                            <p>{{ $card['body'] ?? '' }}</p>
                        </article>
                    @endforeach
                </div>
            </section>
            @break

        @case('quote')
            <section class="quote">
                <blockquote>{{ $section->title }}</blockquote>
                <span>{{ $section->subtitle }}</span>
            </section>
            @break

        @case('booking')
            <section id="reservasi" class="booking">
                <div>
                    @if($section->eyebrow)<div class="section-kicker">{{ $section->eyebrow }}</div>@endif
                    <h2>{{ $section->title }}</h2>
                    <p>{{ $section->body }}</p>
                </div>
                @if($section->button_label)<a class="btn" href="{{ $section->button_url ?: route('reservasi.index') }}">{{ $section->button_label }} ↗</a>@endif
            </section>
            @break

        @case('footer')
            <footer>
                <strong>{{ $section->title }}</strong>
                <p>{{ $section->body }}</p>
                <small>{{ $section->subtitle }}</small>
            </footer>
            @break
    @endswitch
@endforeach
@endsection
