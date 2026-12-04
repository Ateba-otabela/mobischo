<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PublicWebsiteController extends Controller
{
    private const GOOGLE_PLAY_URL = 'https://play.google.com/store/apps/details?id=com.application.mobischo';

    private function featureCards(): array
    {
        return [
            ['title' => 'Informations sur les élèves', 'description' => 'Consultez les informations sur les élèves correspondant à votre rôle dans l’établissement.'],
            ['title' => 'Suivi des présences', 'description' => 'Enregistrez et suivez les présences avec les outils accessibles depuis votre compte.'],
            ['title' => 'Résultats scolaires', 'description' => 'Consultez les notes et informations scolaires disponibles pour les élèves et les classes associés à votre compte.'],
            ['title' => 'Devoirs et travaux', 'description' => 'Accédez aux devoirs et aux informations relatives au travail scolaire.'],
            ['title' => 'Justification des absences', 'description' => 'Lorsque cette fonction est activée, les parents peuvent expliquer une absence et joindre des pièces justificatives.'],
            ['title' => 'Notifications', 'description' => 'Recevez les notifications utiles concernant l’établissement et les présences.'],
            ['title' => 'Communication entre les parents et l’établissement', 'description' => 'Utilisez les outils de communication disponibles pour suivre la vie scolaire.'],
            ['title' => 'Gestion des classes et des études', 'description' => 'Accédez aux informations sur les classes et les études correspondant à votre rôle.'],
            ['title' => 'Accès selon le rôle', 'description' => 'Consultez les informations et utilisez les outils autorisés pour votre compte.'],
        ];
    }

    private function homeFaqs(): array
    {
        return [
            ['question' => 'Qu’est-ce que Mobischo ?', 'answer' => 'Mobischo est une plateforme numérique qui aide les communautés scolaires à accéder aux informations utiles et aux outils mis à leur disposition.'],
            ['question' => 'Qui peut utiliser Mobischo ?', 'answer' => 'Les parents, enseignants, proviseurs, encadreurs et administrateurs peuvent utiliser les fonctionnalités activées pour leur rôle.'],
            ['question' => 'Comment les parents accèdent-ils aux informations de leurs enfants ?', 'answer' => 'Les parents se connectent en suivant la procédure fournie par leur établissement et consultent les informations associées à leur compte.'],
            ['question' => 'Comment les enseignants peuvent-ils enregistrer les présences ?', 'answer' => 'Les enseignants se connectent et utilisent les outils de suivi des présences disponibles pour les classes qui leur sont attribuées.'],
            ['question' => 'Comment les parents peuvent-ils justifier une absence ?', 'answer' => 'Lorsque cette fonction est activée, les parents peuvent expliquer une absence et joindre des pièces justificatives depuis l’application.'],
            ['question' => 'Où télécharger Mobischo ?', 'answer' => 'Mobischo est disponible sur Google Play pour les appareils Android.'],
            ['question' => 'Comment obtenir de l’aide ?', 'answer' => 'Consultez la page Aide et assistance pour obtenir des conseils sur votre compte. Les coordonnées d’assistance confirmées y seront publiées.'],
        ];
    }

    public function home(): View
    {
        return view('public.home', [
            'features' => $this->featureCards(),
            'faqs' => $this->homeFaqs(),
            'googlePlayUrl' => self::GOOGLE_PLAY_URL,
        ]);
    }

    private function showPage(string $slug): View
    {
        $pages = [
            'how-it-works' => [
                'title' => 'Comment fonctionne Mobischo',
                'intro' => 'Un moyen simple pour chaque membre de la communauté scolaire d’accéder aux outils et aux informations correspondant à son rôle.',
                'sections' => [
                    ['title' => 'Un accès simplifié à la vie scolaire', 'text' => 'Mobischo relie chaque utilisateur aux informations scolaires utiles au moyen d’un compte fourni ou activé par son établissement.', 'steps' => [
                        ['title' => 'Télécharger Mobischo', 'text' => 'Téléchargez l’application Android sur Google Play.'],
                        ['title' => 'Se connecter', 'text' => 'Utilisez les identifiants et la procédure de connexion fournis par votre établissement ou son administrateur.'],
                        ['title' => 'Accéder à vos outils', 'text' => 'Retrouvez les informations et fonctionnalités scolaires accessibles selon le rôle associé à votre compte.'],
                    ]],
                    ['title' => 'Des accès adaptés à chaque rôle', 'text' => 'Les parents, enseignants, proviseurs, encadreurs et administrateurs disposent d’autorisations différentes. Les encadreurs ne voient que les classes qui leur sont attribuées ; l’application ne donne pas un accès sans restriction aux données scolaires.'],
                ],
            ],
            'features' => [
                'title' => 'Des outils pour des communautés scolaires connectées',
                'intro' => 'Découvrez les informations et les processus scolaires pris en charge par Mobischo. Leur disponibilité dépend de l’établissement et des autorisations associées à chaque compte.',
                'sections' => [
                    ['title' => 'Informations sur les élèves et les études', 'text' => 'Consultez les profils des élèves, les résultats scolaires, les devoirs et les informations sur les classes accessibles selon votre rôle.'],
                    ['title' => 'Présences et suivi', 'text' => 'Utilisez les outils de suivi des présences et consultez les informations correspondant à votre compte et à votre périmètre d’accès.'],
                    ['title' => 'Communications et actualités', 'text' => 'Recevez les notifications utiles, justifiez les absences lorsque cette fonction est activée et utilisez les outils de communication disponibles entre les parents et l’établissement.'],
                ],
                'cards' => $this->featureCards(),
            ],
            'schools' => [
                'title' => 'Mobischo pour les établissements scolaires',
                'intro' => 'Offrez aux responsables scolaires un accès centralisé aux informations utiles et aux processus administratifs pris en charge par une plateforme numérique.',
                'sections' => [
                    ['title' => 'Une vision utile à l’échelle de l’établissement', 'text' => 'Les proviseurs et les administrateurs peuvent utiliser les fonctions de suivi des présences, les informations sur les élèves et les études ainsi que les outils administratifs autorisés pour leur compte.'],
                    ['title' => 'Des processus adaptés à votre établissement', 'text' => 'Utilisez les outils de gestion des classes et des études tout en respectant les autorisations propres à chaque rôle. Mobischo ne donne pas à chaque utilisateur accès à tous les dossiers scolaires.'],
                    ['title' => 'Une communauté scolaire connectée', 'text' => 'Aidez le personnel et les familles à accéder aux informations utiles grâce à l’application mobile et à ses fonctions de communication.'],
                ],
            ],
            'parents' => [
                'title' => 'Mobischo pour les parents',
                'intro' => 'Restez informés des actualités et des informations scolaires accessibles pour vos enfants et votre compte.',
                'sections' => [
                    ['title' => 'Suivez l’essentiel', 'text' => 'Consultez les informations disponibles sur les enfants associés à votre compte et utilisez les outils scolaires adaptés.'],
                    ['title' => 'Des fonctions pour rapprocher familles et établissement', 'text' => 'Selon les options activées, vous pouvez suivre les présences, consulter les résultats scolaires et les devoirs, justifier une absence, recevoir des notifications et communiquer avec l’établissement.'],
                    ['title' => 'Un accès propre à votre compte', 'text' => 'Les informations affichées dans Mobischo dépendent de votre compte et des dossiers qui lui sont associés. Adressez-vous à votre établissement pour obtenir de l’aide sur votre accès ou votre compte.'],
                ],
                'cards' => [
                    ['title' => 'Présences', 'description' => 'Suivez les informations de présence disponibles pour vos enfants.'],
                    ['title' => 'Résultats scolaires', 'description' => 'Consultez les résultats scolaires publiés par l’établissement.'],
                    ['title' => 'Devoirs', 'description' => 'Consultez les devoirs et les informations sur le travail scolaire.'],
                    ['title' => 'Justification des absences', 'description' => 'Expliquez une absence et joignez des pièces justificatives lorsque cette fonction est activée.'],
                    ['title' => 'Notifications', 'description' => 'Recevez les actualités utiles liées aux activités de l’établissement.'],
                    ['title' => 'Communication', 'description' => 'Utilisez les outils disponibles pour rester informés de la vie scolaire.'],
                ],
            ],
            'about' => [
                'title' => 'À propos de Mobischo',
                'intro' => 'Mobischo est une plateforme numérique éducative conçue pour faciliter l’organisation et la communication scolaires.',
                'hero_image' => 'app-assets/images/main/a-propos-de-nous.png',
                'sections' => [
                    ['title' => 'Rendre les informations scolaires plus accessibles', 'text' => 'La plateforme aide les parents, les enseignants, les responsables scolaires et les autres utilisateurs autorisés à consulter les informations utiles et à utiliser les outils numériques disponibles.'],
                    ['title' => 'Conçue pour les différents rôles scolaires', 'text' => 'Mobischo adapte les outils aux autorisations du compte et, pour les encadreurs, aux classes qui leur sont attribuées.'],
                    ['title' => 'Un compagnon numérique au quotidien', 'text' => 'L’application Android donne accès aux fonctions disponibles pour les élèves, les présences, les études et la communication.'],
                ],
            ],
            'faq' => [
                'title' => 'Questions fréquentes',
                'intro' => 'Réponses aux questions courantes sur l’utilisation de Mobischo. Les fonctionnalités disponibles dépendent de votre établissement et des autorisations de votre compte.',
                'hero_image' => 'app-assets/images/main/questions-frequentes-sci.jpg',
                'faqs' => [
                    ['question' => 'Comment commencer ?', 'answer' => 'Téléchargez l’application Android, puis utilisez les identifiants et la procédure de connexion fournis par votre établissement.'],
                    ['question' => 'Qui peut utiliser Mobischo ?', 'answer' => 'Les parents, enseignants, proviseurs, encadreurs et administrateurs peuvent utiliser l’application avec les autorisations correspondant à leur rôle.'],
                    ['question' => 'Comment les parents accèdent-ils aux informations de leurs enfants ?', 'answer' => 'Connectez-vous avec le compte fourni par votre établissement. L’application affiche les informations associées à votre compte et aux enfants qui y sont rattachés. Si des informations manquent, contactez votre établissement.'],
                    ['question' => 'Comment les enseignants enregistrent-ils les présences ?', 'answer' => 'Connectez-vous et utilisez le suivi des présences disponible pour les classes qui vous sont attribuées.'],
                    ['question' => 'Les encadreurs peuvent-ils consulter toutes les classes ?', 'answer' => 'Non. Les encadreurs ont accès uniquement aux classes qui leur sont attribuées.'],
                    ['question' => 'Comment les parents peuvent-ils justifier une absence ?', 'answer' => 'Lorsque cette fonction est activée, utilisez l’outil de justification des absences pour expliquer l’absence et joindre des pièces justificatives.'],
                    ['question' => 'Où télécharger Mobischo ?', 'answer' => 'Téléchargez l’application Android depuis la fiche Mobischo sur Google Play, accessible depuis ce site.'],
                    ['question' => 'Comment obtenir de l’aide pour mon compte ?', 'answer' => 'Commencez par contacter votre établissement ou son administrateur. Les coordonnées d’assistance confirmées seront publiées sur la page Aide et assistance.'],
                ],
            ],
            'privacy-policy' => [
                'title' => 'Politique de confidentialité',
                'intro' => 'Projet d’informations sur la confidentialité et les accès. Cette page doit être vérifiée et validée par Mobischo avant publication.',
                'notice' => 'Projet — cette politique de confidentialité n’est ni définitive ni validée sur le plan juridique.',
                'sections' => [
                    ['title' => 'Informations et contexte scolaire', 'text' => 'Mobischo permet d’accéder aux informations scolaires et aux données sur les élèves associées à un compte. Les informations disponibles dépendent de l’utilisation de la plateforme par l’établissement et des autorisations attribuées à ce compte.'],
                    ['title' => 'Contrôle des accès', 'text' => 'L’application présente les informations et les fonctions selon le rôle de l’utilisateur et son périmètre d’accès. Cette description ne constitue pas une déclaration de certification de sécurité ni de conformité réglementaire.'],
                    ['title' => 'Questions et demandes', 'text' => 'Pour toute question sur les informations liées à votre compte, contactez votre établissement ou l’administrateur du service. Les coordonnées de contact relatives à la confidentialité et les modalités de traitement des données doivent être vérifiées avant publication de ce projet.'],
                ],
            ],
            'terms-of-service' => [
                'title' => 'Conditions d’utilisation',
                'intro' => 'Projet d’informations sur le service. Les conditions présentées sur cette page ne sont pas contractuelles et n’ont pas été validées sur le plan juridique.',
                'notice' => 'Projet — à faire vérifier par les équipes juridiques et produit avant publication.',
                'sections' => [
                    ['title' => 'Utilisation de Mobischo', 'text' => 'Mobischo fournit des outils numériques pour consulter les informations scolaires et utiliser les processus pris en charge. Les fonctions disponibles varient selon l’établissement, le rôle du compte et les autorisations attribuées.'],
                    ['title' => 'Accès au compte', 'text' => 'Les utilisateurs doivent suivre les consignes de connexion et de gestion du compte fournies par leur établissement ou son administrateur. L’accès dépend des autorisations associées au compte.'],
                    ['title' => 'Vérification avant publication', 'text' => 'Mobischo doit confirmer les conditions définitives du service, les coordonnées et les dispositions juridiques applicables avant que cette page puisse servir d’accord contractuel.'],
                ],
            ],
            'help-support' => [
                'title' => 'Aide et assistance',
                'intro' => 'Commencez par ces vérifications courantes concernant votre compte et l’application. Les moyens de contacter l’assistance seront ajoutés après vérification.',
                'sections' => [
                    ['title' => 'Je n’arrive pas à me connecter', 'text' => 'Vérifiez que vous utilisez les identifiants fournis par votre établissement. Si vous devez réinitialiser ou modifier votre mot de passe, contactez l’administrateur de votre établissement.'],
                    ['title' => 'Certaines informations ne s’affichent pas', 'text' => 'Mobischo affiche les informations associées à votre compte et à vos autorisations. Demandez à votre établissement de vérifier que le bon élève, la bonne classe ou le bon rôle est associé à votre compte.'],
                    ['title' => 'Dépannage de l’application', 'text' => 'Vérifiez votre connexion Internet et utilisez la dernière version de l’application disponible. Si le problème persiste, notez les actions effectuées et contactez l’administrateur de votre établissement.'],
                    ['title' => 'Contacter l’assistance', 'text' => 'Les numéros de téléphone, adresses e-mail et horaires d’assistance seront publiés ici après confirmation.'],
                ],
            ],
        ];

        abort_unless(isset($pages[$slug]), 404);

        return view('public.page', [
            'page' => $pages[$slug],
            'googlePlayUrl' => self::GOOGLE_PLAY_URL,
        ]);
    }

    public function howItWorks(): View
    {
        return $this->showPage('how-it-works');
    }

    public function features(): View
    {
        return $this->showPage('features');
    }

    public function schools(): View
    {
        return $this->showPage('schools');
    }

    public function parents(): View
    {
        return $this->showPage('parents');
    }

    public function about(): View
    {
        return $this->showPage('about');
    }

    public function faq(): View
    {
        return $this->showPage('faq');
    }

    public function contact(): View
    {
        return view('public.contact', ['googlePlayUrl' => self::GOOGLE_PLAY_URL]);
    }

    public function submitContact(Request $request): RedirectResponse
    {
        $contact = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:254'],
            'subject' => ['nullable', 'string', 'max:200'],
            'message' => ['required', 'string', 'max:10000'],
        ]);

        try {
            Mail::to('mobischo2022@gmail.com')->send(new ContactMessage($contact));
        } catch (\Throwable $exception) {
            report($exception);

            return back()->withInput()->with('contact_error', 'Votre message n’a pas pu être envoyé. Veuillez réessayer plus tard.');
        }

        return redirect()->route('public.contact')->with('contact_success', 'Votre message a été transmis à Mobischo. Merci de nous avoir contactés.');
    }

    public function privacy(): View
    {
        return $this->showPage('privacy-policy');
    }

    public function terms(): View
    {
        return $this->showPage('terms-of-service');
    }

    public function support(): View
    {
        return $this->showPage('help-support');
    }
}
