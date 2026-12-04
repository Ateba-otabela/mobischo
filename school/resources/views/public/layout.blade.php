<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('description', 'Mobischo aide les communautés scolaires à accéder aux informations utiles et aux outils numériques de leur établissement.')">
    <title>@yield('title', 'Mobischo — Une communauté scolaire connectée')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('site/css/mobischo-public.css') }}">
    @yield('page-styles')
</head>
<body class="@yield('body-class')">
    <a class="skip-link" href="#main-content">Aller au contenu</a>
    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="{{ route('public.home') }}" aria-label="Accueil Mobischo">
                <span class="brand-logo" aria-hidden="true">
                    <img src="{{ asset('app-assets/images/main/logo.png') }}" alt="" loading="eager">
                </span>
                <span class="brand-name">Mobischo</span>
            </a>
            <nav class="site-nav" id="site-navigation" aria-label="Navigation principale">
                @hasSection('landing-page')
                    <a href="#top">Accueil</a>
                    <a href="{{ route('public.about') }}">À propos</a>
                    <a href="#faq">Questions fréquentes</a>
                    <a href="{{ route('public.contact') }}">Contact</a>
                    <a class="landing-mobile-login" href="{{ route('login') }}">Se connecter</a>
                @else
                    <a href="{{ route('public.home') }}">Accueil</a>
                    <a href="{{ route('public.about') }}">À propos</a>
                    <a href="{{ route('public.faq') }}">Questions fréquentes</a>
                    <a href="{{ route('public.contact') }}">Contact</a>
                    <div class="nav-actions">
                        <a class="button button-outline button-small" href="{{ route('login') }}">Se connecter</a>
                        <a class="button button-primary button-small" href="{{ $googlePlayUrl }}" target="_blank" rel="noopener noreferrer">Télécharger l’application</a>
                    </div>
                @endif
            </nav>
            @hasSection('landing-page')
                <div class="landing-header-actions">
                    <a class="button button-outline button-small" href="{{ route('login') }}">Se connecter</a>
                    <a class="button button-primary button-small" href="{{ $googlePlayUrl }}" target="_blank" rel="noopener noreferrer">Télécharger l’application</a>
                </div>
            @endif
            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-navigation">
                <span class="sr-only">Afficher ou masquer la navigation</span>
                <span></span><span></span><span></span>
            </button>
        </div>
    </header>

    <main id="main-content">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container footer-grid">
            <div class="footer-brand">
                <a class="brand brand-footer" href="{{ route('public.home') }}" aria-label="Accueil Mobischo">
                    <span class="brand-logo" aria-hidden="true">
                        <img src="{{ asset('app-assets/images/main/logo.png') }}" alt="" loading="lazy">
                    </span>
                    <span class="brand-name">Mobischo</span>
                </a>
                <p>Des outils numériques pour une communauté scolaire plus connectée.</p>
            </div>
            <div>
                <h2>La plateforme</h2>
                <a href="{{ route('public.home') }}">Accueil</a>
                <a href="{{ route('public.how-it-works') }}">Comment ça marche</a>
                <a href="{{ route('public.features') }}">Fonctionnalités</a>
                <a href="{{ route('public.schools') }}">Pour les établissements</a>
                <a href="{{ route('public.parents') }}">Pour les parents</a>
            </div>
            <div>
                <h2>Mobischo</h2>
                <a href="{{ route('public.about') }}">À propos</a>
                <a href="{{ route('public.contact') }}">Contact</a>
                <a href="{{ route('public.faq') }}">Questions fréquentes</a>
                <a href="{{ route('public.support') }}">Aide et assistance</a>
                <a href="{{ route('register') }}">Créer un compte</a>
            </div>
            <div>
                <h2>Informations légales et application</h2>
                <a href="{{ route('public.privacy') }}">Politique de confidentialité</a>
                <a href="{{ route('public.terms') }}">Conditions d’utilisation</a>
                <a href="{{ $googlePlayUrl }}">Télécharger sur Google Play</a>
                <a href="{{ route('login') }}">Se connecter</a>
            </div>
        </div>
        <div class="container footer-bottom">
            <span>&copy; {{ date('Y') }} Mobischo</span>
            <span>Les informations scolaires accessibles dépendent du rôle et des autorisations du compte.</span>
        </div>
    </footer>
    <script src="{{ asset('site/js/mobischo-public.js') }}" defer></script>
</body>
</html>
