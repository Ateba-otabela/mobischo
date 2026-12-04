@extends('public.layout')

@section('title', 'Mobischo — Une gestion scolaire simplifiée')
@section('description', 'Mobischo met en relation les parents, les enseignants et les responsables scolaires grâce à des outils numériques pour le suivi des présences, les informations scolaires, les devoirs et la communication.')
@section('landing-page', 'true')
@section('body-class', 'landing-home')
@section('page-styles')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,400,0,0&display=block">
    <link rel="stylesheet" href="{{ asset('site/css/mobischo-home.css') }}">
@endsection

@section('content')
    <section class="landing-hero" id="top" role="region" aria-roledescription="carrousel" aria-label="À la découverte de Mobischo">
        <div class="landing-hero-slides" aria-hidden="true">
            <img class="landing-hero-image is-active" src="{{ asset('app-assets/images/main/parent.png') }}" alt="" data-hero-image loading="eager">
            <img class="landing-hero-image" src="{{ asset('app-assets/images/main/attendace.png') }}" alt="" data-hero-image loading="eager">
            <img class="landing-hero-image" src="{{ asset('app-assets/images/main/student.png') }}" alt="" data-hero-image loading="eager">
        </div>
        <div class="landing-hero-overlay" aria-hidden="true"></div>
        <div class="container landing-hero-grid">
            <div class="landing-hero-copy">
                <article class="landing-hero-content is-active" data-hero-content aria-hidden="false" aria-roledescription="diapositive" aria-label="1 sur 3">
                    <p class="landing-eyebrow landing-eyebrow-pill"><span aria-hidden="true"></span> La plateforme de la communauté scolaire <b aria-hidden="true">•</b> Application Android sur Google Play</p>
                    <h1>Une gestion scolaire plus simple.</h1>
                    <p class="landing-lead">Mobischo met en relation les parents, les enseignants et les responsables scolaires grâce à des outils numériques pour le suivi des présences, les informations scolaires, les devoirs et la communication.</p>
                    <div class="landing-button-row">
                        <a class="landing-button landing-button-primary" href="{{ $googlePlayUrl }}" target="_blank" rel="noopener noreferrer">
                            <img class="store-badge" src="{{ asset('app-assets/images/main/playstore.jpeg') }}" alt="Google Play" loading="eager">
                            <span><small>TÉLÉCHARGER SUR</small>Google Play</span>
                        </a>
                        <a class="landing-button landing-button-secondary" href="#capabilities">Découvrir les fonctionnalités <span aria-hidden="true">→</span></a>
                    </div>
                    <p class="landing-proof"><span aria-hidden="true">✓</span> Disponible sur smartphones et tablettes Android <b aria-hidden="true">•</b> Synchronisation directe avec le portail scolaire</p>
                </article>
                <article class="landing-hero-content" data-hero-content aria-hidden="true" inert aria-roledescription="diapositive" aria-label="2 sur 3">
                    <p class="landing-eyebrow landing-eyebrow-pill"><span aria-hidden="true"></span> La plateforme de la communauté scolaire <b aria-hidden="true">•</b> Application Android sur Google Play</p>
                    <h1>Une journée scolaire toujours bien suivie.</h1>
                    <p class="landing-lead">Mobischo aide les enseignants à enregistrer les présences et permet aux parents et aux responsables scolaires de suivre la journée de chaque élève.</p>
                    <div class="landing-button-row">
                        <a class="landing-button landing-button-primary" href="{{ $googlePlayUrl }}" target="_blank" rel="noopener noreferrer">
                            <img class="store-badge" src="{{ asset('app-assets/images/main/playstore.jpeg') }}" alt="Google Play" loading="eager">
                            <span><small>TÉLÉCHARGER SUR</small>Google Play</span>
                        </a>
                        <a class="landing-button landing-button-secondary" href="#capabilities">Découvrir les fonctionnalités <span aria-hidden="true">→</span></a>
                    </div>
                    <p class="landing-proof"><span aria-hidden="true">✓</span> Disponible sur smartphones et tablettes Android <b aria-hidden="true">•</b> Synchronisation directe avec le portail scolaire</p>
                </article>
                <article class="landing-hero-content" data-hero-content aria-hidden="true" inert aria-roledescription="diapositive" aria-label="3 sur 3">
                    <p class="landing-eyebrow landing-eyebrow-pill"><span aria-hidden="true"></span> La plateforme de la communauté scolaire <b aria-hidden="true">•</b> Application Android sur Google Play</p>
                    <h1>Accompagner la réussite de chaque élève.</h1>
                    <p class="landing-lead">Réunissez les dossiers des élèves, les actualités scolaires, les devoirs et les échanges au sein d’une communauté éducative connectée.</p>
                    <div class="landing-button-row">
                        <a class="landing-button landing-button-primary" href="{{ $googlePlayUrl }}" target="_blank" rel="noopener noreferrer">
                            <img class="store-badge" src="{{ asset('app-assets/images/main/playstore.jpeg') }}" alt="Google Play" loading="eager">
                            <span><small>TÉLÉCHARGER SUR</small>Google Play</span>
                        </a>
                        <a class="landing-button landing-button-secondary" href="#capabilities">Découvrir les fonctionnalités <span aria-hidden="true">→</span></a>
                    </div>
                    <p class="landing-proof"><span aria-hidden="true">✓</span> Disponible sur smartphones et tablettes Android <b aria-hidden="true">•</b> Synchronisation directe avec le portail scolaire</p>
                </article>
            </div>
            <div class="landing-hero-indicators" role="group" aria-label="Choisir une diapositive">
                <button class="landing-hero-indicator is-active" type="button" data-hero-target="0" aria-label="Afficher la diapositive sur les parents et les élèves" aria-pressed="true"></button>
                <button class="landing-hero-indicator" type="button" data-hero-target="1" aria-label="Afficher la diapositive sur le suivi des présences en classe" aria-pressed="false"></button>
                <button class="landing-hero-indicator" type="button" data-hero-target="2" aria-label="Afficher la diapositive sur le suivi des progrès des élèves" aria-pressed="false"></button>
            </div>
        </div>
    </section>
    <script>
        (() => {
            const hero = document.querySelector('.landing-hero');
            if (!hero) return;

            const images = Array.from(hero.querySelectorAll('[data-hero-image]'));
            const contents = Array.from(hero.querySelectorAll('[data-hero-content]'));
            const indicators = Array.from(hero.querySelectorAll('[data-hero-target]'));
            const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
            let activeIndex = 0;
            let autoplayTimer = null;
            let contentTimer = null;

            if (!images.length || images.length !== contents.length || images.length !== indicators.length) return;

            const showSlide = (index) => {
                if (index === activeIndex) return;

                contents[activeIndex].classList.remove('is-active');
                contents[activeIndex].setAttribute('aria-hidden', 'true');
                contents[activeIndex].inert = true;
                images[activeIndex].classList.remove('is-active');

                activeIndex = index;
                images[activeIndex].classList.add('is-active');
                indicators.forEach((indicator, indicatorIndex) => {
                    const isActive = indicatorIndex === activeIndex;
                    indicator.classList.toggle('is-active', isActive);
                    indicator.setAttribute('aria-pressed', String(isActive));
                });

                window.clearTimeout(contentTimer);
                const activateContent = () => {
                    contents[activeIndex].inert = false;
                    contents[activeIndex].setAttribute('aria-hidden', 'false');
                    contents[activeIndex].classList.add('is-active');
                };

                if (reducedMotion.matches) activateContent();
                else contentTimer = window.setTimeout(activateContent, 850);
            };

            const resetAutoplay = () => {
                window.clearInterval(autoplayTimer);
                autoplayTimer = null;
                if (!reducedMotion.matches) {
                    autoplayTimer = window.setInterval(() => showSlide((activeIndex + 1) % images.length), 10000);
                }
            };

            indicators.forEach((indicator) => {
                indicator.addEventListener('click', () => {
                    showSlide(Number(indicator.dataset.heroTarget));
                    resetAutoplay();
                });
            });

            reducedMotion.addEventListener('change', resetAutoplay);
            resetAutoplay();
        })();
    </script>

    <section class="landing-section landing-overview" id="platform">
        <div class="container">
            <div class="landing-section-heading">
                <p class="landing-eyebrow">Le numérique au service de l’éducation</p>
                <h2>Toutes les informations de la communauté<br>scolaire réunies</h2>
                <p>Mobischo organise les informations scolaires utiles et facilite les échanges entre les responsables, le personnel éducatif et les familles.</p>
            </div>
            <div class="landing-grid landing-grid-four">
                <article class="landing-card overview-card">
                    <span class="landing-icon material-symbol" aria-hidden="true">account_balance</span>
                    <h3>Gestion des établissements et des classes</h3>
                    <p>Organisez les classes, les départements et les matières, et attribuez les autorisations selon les rôles de chacun.</p>
                </article>
                <article class="landing-card overview-card">
                    <span class="landing-icon material-symbol" aria-hidden="true">fact_check</span>
                    <h3>Suivi des présences des élèves</h3>
                    <p>Enregistrez les appels en temps réel, signalez les retards et suivez les tendances pour l’ensemble des élèves.</p>
                </article>
                <article class="landing-card overview-card">
                    <span class="landing-icon material-symbol" aria-hidden="true">grade</span>
                    <h3>Suivi transparent des résultats scolaires</h3>
                    <p>Communiquez rapidement aux élèves et aux parents les notes vérifiées, le détail des évaluations et les classements trimestriels.</p>
                </article>
                <article class="landing-card overview-card">
                    <span class="landing-icon material-symbol" aria-hidden="true">forum</span>
                    <h3>Dialogue entre les parents et l’établissement</h3>
                    <p>Les circulaires, les justifications d’absence et les avis des enseignants sont centralisés pour éviter les messages égarés.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="landing-section landing-section-soft" id="capabilities">
        <div class="container">
            <div class="landing-section-heading">
                <p class="landing-eyebrow">Des fonctionnalités complètes</p>
                <h2>Des outils conçus pour simplifier la gestion scolaire</h2>
                <p>Chaque outil répond aux besoins quotidiens des équipes éducatives et des familles.</p>
            </div>
            <div class="landing-grid landing-grid-three">
                <article class="landing-card capability-card"><div class="capability-card-heading"><span class="landing-icon material-symbol" aria-hidden="true">groups</span><h3>Gestion des élèves</h3></div><p>Consultez et organisez les dossiers des élèves, les affectations aux classes, les identifiants et les parcours scolaires dans un registre centralisé.</p></article>
                <article class="landing-card capability-card"><div class="capability-card-heading"><span class="landing-icon material-symbol" aria-hidden="true">checklist</span><h3>Suivi des présences</h3></div><p>Enregistrez et suivez les présences quotidiennes, les appels, les retards et les indicateurs récapitulatifs destinés aux responsables scolaires.</p></article>
                <article class="landing-card capability-card"><div class="capability-card-heading"><span class="landing-icon material-symbol" aria-hidden="true">insights</span><h3>Résultats scolaires</h3></div><p>Consultez les évaluations trimestrielles, les notes par matière pondérées par les coefficients, les contrôles continus et les relevés numériques authentifiés.</p></article>
                <article class="landing-card capability-card"><div class="capability-card-heading"><span class="landing-icon material-symbol" aria-hidden="true">assignment</span><h3>Devoirs et travaux</h3></div><p>Consultez les consignes, les dates limites, les supports de cours joints et les étapes du programme communiquées par les enseignants.</p></article>
                <article class="landing-card capability-card"><div class="capability-card-heading"><span class="landing-icon material-symbol" aria-hidden="true">description</span><h3>Justification des absences</h3></div><p>Les parents peuvent expliquer officiellement une absence et joindre un certificat médical ou une note justificative pour vérification par l’administration.</p></article>
                <article class="landing-card capability-card"><div class="capability-card-heading"><span class="landing-icon material-symbol" aria-hidden="true">campaign</span><h3>Notifications de l’établissement</h3></div><p>Diffusez directement sur les téléphones des parents les alertes urgentes, les changements d’horaires, les avis de paiement et les circulaires de l’établissement.</p></article>
                <article class="landing-card capability-card"><div class="capability-card-heading"><span class="landing-icon material-symbol" aria-hidden="true">mark_email_read</span><h3>Échanges entre parents et établissement</h3></div><p>Permettez aux parents et au personnel d’échanger des informations par des canaux officiels et traçables, sans partager de numéros personnels.</p></article>
                <article class="landing-card capability-card"><div class="capability-card-heading"><span class="landing-icon material-symbol" aria-hidden="true">calendar_today</span><h3>Emploi du temps et organisation scolaire</h3></div><p>Gérez les emplois du temps des classes, la répartition des matières, l’attribution des salles et la rotation des enseignants au fil des trimestres.</p></article>
                <article class="landing-card capability-card"><div class="capability-card-heading"><span class="landing-icon material-symbol" aria-hidden="true">admin_panel_settings</span><h3>Accès selon le rôle</h3></div><p>Veillez à ce que les responsables, enseignants, parents et encadreurs ne consultent que les données autorisées conformément aux règles de l’établissement.</p></article>
            </div>
        </div>
    </section>

    <section class="landing-section" id="workflow">
        <div class="container">
            <div class="landing-section-heading">
                <p class="landing-eyebrow">Des processus connectés</p>
                <h2>Toutes vos informations scolaires réunies.</h2>
                <p>Mobischo rassemble les informations scolaires utiles et les outils numériques pour les parents, les enseignants et les responsables d’établissement.</p>
            </div>
            <div class="workflow-grid">
                <article class="workflow-card">
                    <div class="workflow-card-heading"><strong>Registre des présences du matin</strong><span>Vue de la classe</span></div>
                    <p class="workflow-sample-label">Exemple illustratif</p>
                    <ul class="attendance-list">
                        <li><span>Élève 01</span><b>Présent</b></li>
                        <li><span>Élève 02</span><b>Présent</b></li>
                        <li><span>Élève 03</span><b>En retard · 08:12</b></li>
                        <li><span>Élève 04</span><b>Absent</b></li>
                    </ul>
                    <div class="workflow-card-footer"><strong>Présence globale : 96,2 %</strong><span>Soumis à 08:30</span></div>
                </article>
                <article class="workflow-card">
                    <div class="workflow-card-heading"><strong>Justificatif d’absence</strong><span class="review-pill">En cours d’examen</span></div>
                    <p class="workflow-sample-label">Exemple illustratif</p>
                    <div class="justification-note"><span class="note-icon" aria-hidden="true">+</span><strong>Pièce justificative jointe</strong></div>
                    <p class="workflow-quote">« L’explication de l’absence de l’élève a été transmise à l’établissement pour examen. »</p>
                    <div class="attachment-chip"><span aria-hidden="true">▤</span> Document justificatif</div>
                    <div class="workflow-card-actions"><span>État du traitement</span><span>En attente d’examen</span></div>
                </article>
                <article class="workflow-card results-card">
                    <div class="workflow-card-heading"><strong>Bilan des évaluations du trimestre</strong><span>Vue d’ensemble du trimestre</span></div>
                    <p class="workflow-sample-label">Exemple illustratif</p>
                    <div class="result-row"><span>Physique et chimie</span><strong>16,5 / 20</strong></div>
                    <div class="result-row"><span>Littérature et français</span><strong>15,0 / 20</strong></div>
                    <div class="result-row"><span>Anglais</span><strong>18,5 / 20</strong></div>
                    <div class="workflow-card-footer"><strong>Moyenne trimestrielle : 16,6 / 20</strong><span>Rang : 3 / 38</span></div>
                </article>
            </div>
        </div>
    </section>

    <section class="landing-section landing-onboarding" id="onboarding">
        <div class="container">
            <div class="landing-section-heading">
                <p class="landing-eyebrow">Une prise en main simple</p>
                <h2>Commencez en 3 étapes</h2>
                <p>Un accès rapide aux informations de l’établissement de votre enfant.</p>
            </div>
            <div class="landing-grid landing-grid-three">
                <article class="step-card"><span class="step-number">01</span><span class="step-icon material-symbol" aria-hidden="true">download</span><h3>Téléchargez l’application</h3><p>Téléchargez l’application Android officielle Mobischo sur Google Play depuis votre smartphone ou votre tablette.</p></article>
                <article class="step-card"><span class="step-number">02</span><span class="step-icon material-symbol" aria-hidden="true">domain_add</span><h3>Connectez-vous avec vos identifiants scolaires</h3><p>Accédez à votre compte avec les identifiants vérifiés fournis par l’administration de votre établissement.</p><a href="{{ route('login') }}">Se connecter <span aria-hidden="true">→</span></a></article>
                <article class="step-card"><span class="step-number">03</span><span class="step-icon material-symbol" aria-hidden="true">groups</span><h3>Restez informés</h3><p>Consultez les présences, les notes, les circulaires et les outils de communication adaptés à votre rôle.</p></article>
            </div>
            <div class="landing-center-action"><a class="landing-button landing-button-primary" href="{{ $googlePlayUrl }}" target="_blank" rel="noopener noreferrer"><img class="store-badge" src="{{ asset('app-assets/images/main/playstore.jpeg') }}" alt="Google Play" loading="eager">Télécharger Mobischo sur Google Play</a></div>
        </div>
    </section>

    <section class="landing-section" id="roles">
        <div class="container">
            <div class="landing-section-heading">
                <p class="landing-eyebrow">Une expérience adaptée à chacun</p>
                <h2>Au service de chaque membre de la communauté<br>scolaire</h2>
                <p>Des outils pensés pour les responsables scolaires, les équipes éducatives et les familles.</p>
            </div>
            <div class="landing-grid landing-grid-two">
                <article class="role-card" id="parents"><span class="role-icon material-symbol" aria-hidden="true">groups</span><h3>Pour les parents et tuteurs</h3><p>Suivez en temps réel la scolarité de votre enfant. Consultez les présences quotidiennes et les devoirs corrigés, recevez les avis officiels urgents et justifiez les absences depuis votre appareil Android.</p><div class="role-card-media"><img src="{{ asset('app-assets/images/main/parent.png') }}" alt="Un parent et son enfant consultent ensemble des informations scolaires sur un téléphone." loading="lazy"></div><ul><li>Notification immédiate des présences et des absences non justifiées</li><li>Accès aux résultats publiés des contrôles et aux bulletins trimestriels</li><li>Envoi simple d’une justification d’absence avec un justificatif médical</li></ul><a href="{{ route('public.parents') }}">Découvrir Mobischo pour les parents <span aria-hidden="true">→</span></a></article>
                <article class="role-card"><span class="role-icon material-symbol" aria-hidden="true">co_present</span><h3>Pour les enseignants</h3><p>Consacrez moins de temps aux tâches administratives et davantage à l’enseignement. Faites l’appel d’une classe en moins de 60 secondes, publiez des devoirs avec leurs pièces jointes et saisissez les notes dans le registre scolaire.</p><div class="role-card-media"><img src="{{ asset('app-assets/images/main/attendace.png') }}" alt="Un enseignant utilise les outils de suivi des présences et des élèves de sa classe." loading="lazy"></div><ul><li>Appel en un geste avec enregistrement de l’heure d’arrivée des retardataires</li><li>Distribution des devoirs avec référence au programme</li><li>Saisie des notes et évaluations pour les classes attribuées</li></ul><a href="{{ route('public.features') }}">Découvrir les fonctionnalités pour les enseignants <span aria-hidden="true">→</span></a></article>
                <article class="role-card" id="schools"><span class="role-icon material-symbol" aria-hidden="true">admin_panel_settings</span><h3>Pour les responsables scolaires</h3><p>Organisez les informations scolaires et les tâches administratives quotidiennes avec des outils conçus pour les responsables et le personnel autorisé.</p><div class="role-card-media"><img src="{{ asset('app-assets/images/main/student.png') }}" alt="Vue d’ensemble des dossiers des élèves et de la gestion scolaire pour les responsables." loading="lazy"></div><ul><li>Organisation de l’établissement et des classes</li><li>Suivi des présences et des résultats scolaires</li><li>Accès aux informations selon le rôle</li></ul><a href="{{ route('public.schools') }}">Découvrir les outils de gestion scolaire <span aria-hidden="true">→</span></a></article>
                <article class="role-card"><span class="role-icon material-symbol" aria-hidden="true">supervisor_account</span><h3>Pour les encadreurs et surveillants</h3><p>Donnez aux surveillants des outils rapides pour contrôler les entrées et les sorties, vérifier les autorisations et suivre les retards en temps réel.</p><ul><li>Enregistrement immédiat des retards à l’entrée de l’établissement</li><li>Suivi des appels dans les couloirs et les salles d’étude</li><li>Notification directe des responsables administratifs</li></ul><a href="{{ route('public.features') }}">Découvrir les outils de suivi <span aria-hidden="true">→</span></a></article>
            </div>
        </div>
    </section>

    <section class="landing-section landing-section-soft landing-benefits">
        <div class="container">
            <div class="landing-section-heading">
                <p class="landing-eyebrow">Les avantages clés</p>
                <h2>Pourquoi les établissements choisissent Mobischo</h2>
                <p>Plus de clarté et de fiabilité dans la gestion scolaire au quotidien.</p>
            </div>
            <div class="landing-grid landing-grid-three">
                <article class="landing-card benefit-card"><div class="benefit-card-heading"><span class="landing-icon material-symbol" aria-hidden="true">bolt</span><h3>Accès immédiat aux informations</h3></div><p>Réduisez les retards liés aux documents papier. Les dossiers des élèves, les emplois du temps et les circulaires sont rapidement mis à jour en ligne.</p></article>
                <article class="landing-card benefit-card"><div class="benefit-card-heading"><span class="landing-icon material-symbol" aria-hidden="true">touch_app</span><h3>Un suivi simple des présences</h3></div><p>En quelques gestes, les enseignants enregistrent les présences, les absences et les retards sans tenir de listes manuellement.</p></article>
                <article class="landing-card benefit-card"><div class="benefit-card-heading"><span class="landing-icon material-symbol" aria-hidden="true">timeline</span><h3>Suivi continu des progrès</h3></div><p>Les parents sont informés des interrogations, contrôles et examens tout au long du trimestre, sans mauvaise surprise en fin de période.</p></article>
                <article class="landing-card benefit-card"><div class="benefit-card-heading"><span class="landing-icon material-symbol" aria-hidden="true">connect_without_contact</span><h3>Des échanges organisés</h3></div><p>Des canaux officiels préservent la vie privée des enseignants et permettent aux parents d’adresser leurs questions et demandes à l’établissement.</p></article>
                <article class="landing-card benefit-card"><div class="benefit-card-heading"><span class="landing-icon material-symbol" aria-hidden="true">shield_person</span><h3>Confidentialité selon le rôle</h3></div><p>Chaque utilisateur accède uniquement aux dossiers nécessaires à ses fonctions au sein de l’établissement.</p></article>
                <article class="landing-card benefit-card"><div class="benefit-card-heading"><span class="landing-icon material-symbol" aria-hidden="true">speed</span><h3>Une application Android légère</h3></div><p>Conçue pour fonctionner avec une connexion limitée et préserver la batterie sur les appareils Android récents.</p></article>
            </div>
        </div>
    </section>

    <section class="landing-section landing-schools" id="schools-using-mobischo" data-school-showcase>
        <div class="container">
            <div class="landing-section-heading">
                <p class="landing-eyebrow">Notre communauté scolaire</p>
                <h2>Des établissements font confiance à Mobischo</h2>
                <p>Découvrez les établissements qui utilisent Mobischo pour faciliter leur gestion scolaire et maintenir le lien au sein de leur communauté.</p>
            </div>
            <div class="school-experience" data-school-experience>
                <span class="school-experience-icon material-symbol" aria-hidden="true">verified</span>
                <span class="school-experience-copy"><strong>Depuis 2022</strong><span>Au service de la gestion scolaire.</span></span>
            </div>
            <div class="school-showcase-grid">
                <article class="school-card" data-school-card>
                    <div class="school-card-media">
                        <img src="{{ asset('app-assets/images/main/advantise.jpeg') }}" alt="Entrée du Complexe scolaire Adventis Odza" loading="lazy">
                    </div>
                    <div class="school-card-body">
                        <h3>COMPLEXE SCOLAIRE ADVENTIS ODZA</h3>
                    </div>
                </article>
                <article class="school-card" data-school-card>
                    <div class="school-card-media">
                        <img src="{{ asset('app-assets/images/main/adventiseyde.jpeg') }}" alt="Façade du Collège Adventiste de Yaoundé" loading="lazy">
                    </div>
                    <div class="school-card-body">
                        <h3>COLLÈGE ADVENTISTE DE YAOUNDÉ</h3>
                    </div>
                </article>
            </div>
        </div>
    </section>
    <script>
        (() => {
            const section = document.querySelector('[data-school-showcase]');
            if (!section || !('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

            const onboarding = document.querySelector('#onboarding');
            const stepIcons = onboarding ? Array.from(onboarding.querySelectorAll('.step-icon')) : [];
            const revealItems = [
                ...Array.from(section.querySelectorAll('[data-school-card], [data-school-experience]')),
                ...stepIcons
            ];
            if (!revealItems.length) return;

            section.classList.add('school-showcase-ready');
            if (stepIcons.length) onboarding.classList.add('step-icons-ready');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                });
            }, { threshold: 0.15 });

            revealItems.forEach((item) => observer.observe(item));
        })();
    </script>

    <section class="landing-privacy" id="privacy">
        <div class="container privacy-panel">
            <span class="privacy-icon material-symbol" aria-hidden="true">verified_user</span>
            <div><p class="landing-eyebrow">Confidentialité et accès</p><h2>Une gestion responsable des données et de la vie privée des élèves</h2><p>Mobischo applique des règles strictes de minimisation des données. Les évaluations, les dossiers personnels et l’historique des présences sont réservés aux membres authentifiés de l’établissement. Nous ne vendons pas les données et ne transmettons pas les profils des élèves à des réseaux commerciaux tiers.</p></div>
            <a href="{{ route('public.privacy') }}">Lire la politique de confidentialité <span aria-hidden="true">→</span></a>
        </div>
    </section>

    <section class="landing-section landing-faq" id="faq">
        <div class="container">
            <div class="landing-section-heading">
                <p class="landing-eyebrow">Des réponses claires</p>
                <h2>Questions fréquentes</h2>
                <p>Retrouvez les réponses aux questions courantes sur l’application Mobischo et son utilisation dans les établissements scolaires.</p>
            </div>
            <div class="landing-faq-list">
                @foreach ($faqs as $faq)
                    <details class="landing-faq-item">
                        <summary>{{ $faq['question'] }}<span aria-hidden="true"></span></summary>
                        <p>{{ $faq['answer'] }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    <section class="landing-cta" id="contact-cta">
        <div class="container landing-cta-inner">
            <div class="landing-cta-copy"><h2>Rapprochez votre communauté scolaire avec Mobischo.</h2><p>Découvrez une nouvelle façon de gérer la vie scolaire. Téléchargez l’application Android ou contactez notre équipe d’accompagnement des établissements.</p></div>
            <div class="landing-button-row">
                <a class="landing-button landing-button-light" href="{{ $googlePlayUrl }}" target="_blank" rel="noopener noreferrer"><img class="store-badge" src="{{ asset('app-assets/images/main/playstore.jpeg') }}" alt="Google Play" loading="eager"><span><small>TÉLÉCHARGER SUR</small>Google Play</span></a>
                <a class="landing-button landing-button-outline-light" href="{{ route('public.contact') }}">Parler de votre établissement <span aria-hidden="true">→</span></a>
            </div>
        </div>
    </section>
@endsection
