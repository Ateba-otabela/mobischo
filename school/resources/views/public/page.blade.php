@extends('public.layout')

@section('title', $page['title'] . ' — Mobischo')
@section('description', $page['intro'])

@section('content')
    <section class="page-hero {{ isset($page['hero_image']) ? 'page-hero-background' : '' }}" @isset($page['hero_image']) style="--hero-image: url('{{ asset($page['hero_image']) }}')" @endisset>
        <div class="container page-hero-inner">
            <div class="page-hero-copy">
                <p class="eyebrow">Mobischo</p>
                <h1>{{ $page['title'] }}</h1>
                <p class="lead">{{ $page['intro'] }}</p>
                @isset($page['notice'])
                    <p class="draft-notice">{{ $page['notice'] }}</p>
                @endisset
            </div>
        </div>
    </section>

    @if (!empty($page['cards']))
        <section class="section">
            <div class="container card-grid card-grid-three">
                @foreach ($page['cards'] as $card)
                    <article class="feature-card">
                        <span class="card-index" aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span>
                        <h2>{{ $card['title'] }}</h2>
                        <p>{{ $card['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    @foreach ($page['sections'] ?? [] as $section)
        <section class="section {{ $loop->even ? 'section-muted' : '' }}">
            <div class="container content-section">
                <div class="content-heading">
                    <p class="eyebrow">Mobischo</p>
                    <h2>{{ $section['title'] }}</h2>
                </div>
                <div class="content-body">
                    <p>{{ $section['text'] }}</p>
                    @isset($section['steps'])
                        <div class="steps-grid compact-steps">
                            @foreach ($section['steps'] as $step)
                                <article class="step-card"><span>{{ sprintf('%02d', $loop->iteration) }}</span><h3>{{ $step['title'] }}</h3><p>{{ $step['text'] }}</p></article>
                            @endforeach
                        </div>
                    @endisset
                </div>
            </div>
        </section>
    @endforeach

    @isset($page['faqs'])
        <section class="section">
            <div class="container faq-list">
                @foreach ($page['faqs'] as $faq)
                    <details class="faq-item">
                        <summary>{{ $faq['question'] }}</summary>
                        <p>{{ $faq['answer'] }}</p>
                    </details>
                @endforeach
            </div>
        </section>
    @endisset

    <section class="final-cta">
        <div class="container cta-inner">
            <div><p class="eyebrow">Découvrez Mobischo</p><h2>Pour une communauté scolaire plus connectée.</h2><p>Téléchargez l’application Android ou connectez-vous à votre compte.</p></div>
            <div class="button-row">
                <a class="button button-light" href="{{ $googlePlayUrl }}">Télécharger sur Google Play</a>
                <a class="button button-outline-light" href="{{ route('login') }}">Se connecter</a>
            </div>
        </div>
    </section>
@endsection
