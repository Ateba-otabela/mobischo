@extends('public.layout')

@section('title', 'Contact — Mobischo')
@section('description', 'Contactez Mobischo à l’aide du formulaire de contact.')

@section('content')
    <section class="page-hero page-hero-background" style="--hero-image: url('{{ asset('app-assets/images/main/contact.jpg') }}')">
        <div class="container page-hero-inner">
            <p class="eyebrow">Nous sommes à votre écoute</p>
            <h1>Contacter Mobischo</h1>
            <p class="lead">Vous avez des questions sur Mobischo ? Envoyez-nous un message à l’aide du formulaire de contact.</p>
        </div>
    </section>
    <section class="section">
        <div class="container contact-grid">
            <div>
                <h2>Nous contacter</h2>
                <p>Utilisez le formulaire pour adresser votre message à l’équipe Mobischo.</p>
            </div>
            <form class="contact-form" action="{{ route('public.contact.submit') }}" method="POST">
                @csrf
                @if (session('contact_success'))
                    <div class="notice-card" role="status">{{ session('contact_success') }}</div>
                @endif
                @if (session('contact_error'))
                    <div class="notice-card" role="alert">{{ session('contact_error') }}</div>
                @endif
                <label for="contact-name">Nom</label>
                <input id="contact-name" name="name" type="text" autocomplete="name" value="{{ old('name') }}" required>
                @error('name')<p class="fine-print">{{ $message }}</p>@enderror
                <label for="contact-email">Adresse e-mail</label>
                <input id="contact-email" name="email" type="email" autocomplete="email" value="{{ old('email') }}" required>
                @error('email')<p class="fine-print">{{ $message }}</p>@enderror
                <label for="contact-subject">Objet</label>
                <input id="contact-subject" name="subject" type="text" value="{{ old('subject') }}">
                @error('subject')<p class="fine-print">{{ $message }}</p>@enderror
                <label for="contact-message">Votre message</label>
                <textarea id="contact-message" name="message" rows="5" required>{{ old('message') }}</textarea>
                @error('message')<p class="fine-print">{{ $message }}</p>@enderror
                <button class="button button-primary" type="submit">Envoyer</button>
            </form>
        </div>
    </section>
@endsection
