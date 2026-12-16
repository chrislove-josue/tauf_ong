<?php

namespace Database\Seeders;

use App\Models\Album;
use App\Models\Category;
use App\Models\Event;
use App\Models\Formation;
use App\Models\Media;
use App\Models\Page;
use App\Models\Partner;
use App\Models\Post;
use App\Models\Program;
use App\Models\Project;
use App\Models\Setting;
use App\Models\Slide;
use App\Models\Stat;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->settings();
        $admin = $this->users();
        $categories = $this->categories();
        $this->pages();
        $this->programs();
        $this->formations();
        $this->projects();
        $this->posts($admin, $categories);
        $this->events();
        $this->media();
        $this->partners();
        $this->testimonials();
        $this->slides();
        $this->team();
        $this->stats();
    }

    protected function settings(): void
    {
        $settings = [
            'site_name' => 'ONG TAUF',
            'site_tagline' => "Ensemble pour les sciences, les mathématiques et l'éducation au Bénin",
            'site_description' => "L'ONG TAUF est une organisation non gouvernementale béninoise dédiée à la promotion des sciences et des mathématiques et à l'éducation des jeunes, notamment à travers la Dictée PGL Bénin, le Test TAUF et des formations à forte valeur ajoutée.",
            'about_mission' => "L'ONG TAUF œuvre pour la promotion des sciences et des mathématiques et pour l'épanouissement des jeunes au Bénin, à travers des programmes éducatifs, culturels et sociaux : Dictée PGL Bénin, Test TAUF, formations et accompagnement des écoles.",
            'about_vision' => 'Un Bénin où chaque jeune maîtrise les sciences et les mathématiques, s\'exprime avec aisance et dispose des compétences pour bâtir son avenir.',
            'about_values' => "Éducation\nSciences\nMathématiques\nExcellence\nFrancophonie\nIntégrité\nEngagement\nSolidarité",
            'president_name' => 'Narcisse SAMBIENI',
            'president_email' => 'narcissesambieni@gmail.com',
            'president_photo' => 'data/president_tauf.png',
            'president_bio' => "Narcisse SAMBIENI : un jeune leader engagé pour le développement durable\n\nDe l’engagement associatif à la coopération internationale, Narcisse SAMBIENI incarne une jeunesse béninoise ambitieuse, déterminée à transformer les idées en actions concrètes.\n\nTitulaire d’une licence en économie, option Analyse des politiques économiques, obtenue à la Faculté des Sciences Économiques et de Gestion de l’Université de Parakou (FASEG-UP) en 2018, Narcisse SAMBIENI s’engage très tôt dans le monde associatif.\n\nLe 11 novembre 2021, il fonde l’ONG TAUF (Tout Arbre, Une Forêt), portée par une vision ambitieuse : « Passer du désert à la forêt ». À travers cette organisation, il œuvre pour la protection de l’environnement, la promotion de l’éducation et l’entrepreneuriat des jeunes.\n\nSous son leadership, TAUF développe plusieurs initiatives, notamment le reboisement dans les établissements scolaires et le Test TAUF dans le nord du Bénin. Il privilégie une gouvernance axée sur les résultats, le travail en équipe et la valorisation des compétences. Son engagement contribue également à la construction de partenariats avec le ministère des Enseignements maternel et primaire, le ministère chargé des enseignements secondaires et la mairie de Parakou.\n\nEn décembre 2024, une audience avec le président de la Fondation PGL à Cotonou marque un tournant dans son parcours. Cette rencontre ouvre la voie au déploiement du projet Dictée PGL au Bénin et le conduit au Canada en mai 2026, dans le cadre de cette dynamique de coopération éducative.\n\nSoucieux de renforcer ses compétences en gestion des organisations et des projets de développement, il obtient en juin 2026 un Master en Management des projets à l’École Supérieure de Gestion et de Technologie (ESGT) de Cotonou, avec la mention Très Bien.\n\nFort de 05 années d’expérience dans le secteur associatif et l’entrepreneuriat des jeunes, ainsi que de 05 années à la présidence du Conseil d’administration d’une ONG, Narcisse SAMBIENI poursuit son engagement en faveur d’un développement inclusif et durable.\n\nAu-delà des diplômes et des responsabilités, son parcours traduit une conviction profonde : le changement durable commence par une vision, se construit par l’engagement et se concrétise par l’action.\n\n« Passer du désert à la forêt » : bien plus qu’une devise, une vision pour l’avenir.",
            'president_message' => "Chers jeunes, chers partenaires,\n\nL'ONG TAUF croit en votre potentiel. Les sciences et les mathématiques ne sont pas réservées à une élite : elles sont un langage universel, une clé pour comprendre le monde et pour agir sur lui. C'est cette conviction qui guide notre action au quotidien.\n\nQue vous soyez élève, étudiant, enseignant ou porteur de projet, je vous encourage à cultiver la curiosité, l'effort et le goût d'apprendre. Chaque pas compte. Chaque question posée est un progrès. Avec nos programmes — la Dictée PGL Bénin, le Test TAUF, nos formations — nous sommes à vos côtés pour vous accompagner, vous valoriser et vous ouvrir de nouvelles perspectives.\n\nEnsemble, faisons des sciences et des mathématiques une force accessible à tous, au service du Bénin et de son avenir.\n\nBien à vous,\nLe Président de l'ONG TAUF",
            'footer_text' => 'ONG TAUF — Sciences, mathématiques et éducation. Dictée PGL Bénin, Test TAUF et formations.',
            'registration_number' => 'ONG-365786',
            'ifu_number' => '6202323950382',
            'intervention_domains' => 'Recherche en environnement/Reboisement ; Éducation (Dictée PGL Bénin et Test TAUF)',
            'contact_email' => 'ongtauf2022@gmail.com',
            'contact_recipient_email' => 'admin@ong-tauf-benin.bj',
            'contact_phone' => '01 95 07 55 09',
            'contact_phone2' => '01 96 15 75 68',
            'contact_phone3' => '01 67 90 39 86',
            'contact_address' => "Quartier Albarika (Parakou), route Parakou-Djougou, en face de l'Usine 3 avant la pharmacie Albarika, à droite en venant du Centre ville",
            'contact_hours' => 'Lundi - Vendredi : 08h30 - 17h30',
            'contact_map' => '',
            'facebook_url' => 'https://facebook.com/groups/181544474612599',
            'instagram_url' => '',
            'linkedin_url' => '',
            'youtube_url' => '',
            'twitter_url' => '',
            'tiktok_url' => '',
            'donation_info' => 'Vos dons financent nos programmes éducatifs et scientifiques : promotion des sciences et des mathématiques, Dictée PGL Bénin, Test TAUF, dotation en fournitures scolaires, accompagnement des écoles et des jeunes.',
            'donation_url' => '',
            'donation_account_name' => 'GUEDEGUE Awesso',
            'donation_moov' => '01 95 06 78 43',
            'donation_mtn' => '01 67 90 39 86',
            'donation_celtiis' => '01 48 90 97 43',
            'join_info' => "Rejoignez l'ONG TAUF en tant que bénévole, adhérent, stagiaire ou collaborateur. Votre énergie et vos compétences sont précieuses pour faire vivre nos programmes.",
            'join_email' => 'ongtauf2022@gmail.com',
            'seo_keywords' => 'ONG TAUF, Narcisse SAMBIENI, président Narcisse SAMBIENI, sciences, mathématiques, éducation, Dictée PGL Bénin, Test TAUF, Bénin, ONG béninoise',
            'google_analytics' => '',
            'cookie_notice' => 'Ce site utilise des cookies pour améliorer votre expérience de navigation. En continuant, vous acceptez notre politique de confidentialité.',
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        Setting::flush();
    }

    protected function users(): User
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@ongtauf.org'],
            [
                'name' => 'Administrateur TAUF',
                'password' => 'password',
                'role' => 'super_admin',
                'is_active' => true,
                'phone' => '+229 01 00 00 00',
                'bio' => "Administrateur principal du site de l'ONG TAUF.",
            ],
        );

        User::firstOrCreate(
            ['email' => 'editeur@ongtauf.org'],
            [
                'name' => 'Éditeur TAUF',
                'password' => 'password',
                'role' => 'editeur',
                'is_active' => true,
            ],
        );

        return $admin;
    }

    /**
     * @return array<string, Category>
     */
    protected function categories(): array
    {
        $data = [
            'Actualités' => 'actualite',
            'Communiqués' => 'actualite',
            'Dictée PGL Bénin' => 'actualite',
            'Événements' => 'evenement',
        ];

        $categories = [];

        foreach ($data as $name => $type) {
            $categories[$name] = Category::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'type' => $type],
            );
        }

        return $categories;
    }

    protected function pages(): void
    {
        $pages = [
            ['title' => 'À propos', 'slug' => 'a-propos', 'subtitle' => "Découvrez l'ONG TAUF", 'body' => '<p>L\'ONG TAUF est une organisation non gouvernementale béninoise dédiée à la promotion des sciences et des mathématiques et à l\'éducation des jeunes. Au cœur de son action : donner aux jeunes Béninois les outils pour comprendre, raisonner, créer et réussir.</p><p>À travers ses programmes éducatifs, culturels et sociaux — la Dictée PGL Bénin, le Test TAUF, les formations et l\'accompagnement des écoles — l\'ONG TAUF œuvre pour l\'épanouissement des jeunes, la maîtrise du français et le rayonnement de la francophonie au Bénin.</p><p>Ses actions de terrain, ses partenariats et ses réalisations visent à faire des sciences et des mathématiques une force accessible à tous, au service du développement individuel et collectif.</p>'],
            ['title' => 'Notre histoire', 'slug' => 'notre-histoire', 'subtitle' => 'Qui sommes-nous ?', 'body' => "<p>Fondée au Bénin, l'ONG TAUF est née de la volonté d'accompagner les jeunes dans leur parcours éducatif et de promouvoir la langue française.</p><p>Au fil des années, l'organisation a fédéré des milliers de participants autour de la passion des mots.</p><h2>Nos grandes étapes</h2><ul><li>Création de l'ONG TAUF.</li><li>Lancement de la Dictée PGL Bénin.</li><li>Déploiement de nouveaux programmes.</li><li>Développement de partenariats.</li></ul>"],
            ['title' => 'Mission, vision et valeurs', 'slug' => 'mission-vision-valeurs', 'subtitle' => 'Ce qui nous guide', 'body' => ''],
            ['title' => 'Nous soutenir', 'slug' => 'nous-soutenir', 'subtitle' => 'Faire un don', 'body' => "<p>Chaque contribution, quelle qu'elle soit, contribue à changer la vie de nombreux jeunes.</p><p>Vous pouvez soutenir l'ONG TAUF par un don financier, un don en nature, ou un partenariat.</p>"],
            ['title' => 'Nous rejoindre', 'slug' => 'nous-rejoindre', 'subtitle' => 'Bénévolat, adhésion, recrutement', 'body' => "<p>Vous souhaitez vous engager à nos côtés ? Plusieurs possibilités s'offrent à vous :</p><ul><li>Devenir bénévole lors de nos événements ;</li><li>Adhérer à l'association ;</li><li>Effectuer un stage ;</li><li>Postuler à nos offres d'emploi.</li></ul>"],
            ['title' => 'Mentions légales', 'slug' => 'mentions-legales', 'subtitle' => 'Informations légales du site de l’ONG TAUF', 'body' => '<h2>Éditeur du site</h2><p><strong>ONG TAUF</strong> (Organisation Non Gouvernementale), «&nbsp;Tout arbre, une forêt&nbsp;».<br>Siège : Quartier Albarika (Parakou), route Parakou-Djougou, en face de l\'Usine 3 avant la pharmacie Albarika, à droite en venant du Centre ville.<br>Téléphone : <a href="tel:+2290195075509">01 95 07 55 09</a><br>E-mail : <a href="mailto:ongtauf2022@gmail.com">ongtauf2022@gmail.com</a></p><p>Directeur de la publication : Narcisse SAMBIENI, Président de l’ONG TAUF.</p><h2>Hébergement</h2><p>L’hébergement du site est assuré par un prestataire technique. Les informations relatives à l’hébergeur peuvent être communiquées sur demande auprès de l’éditeur.</p><h2>Propriété intellectuelle</h2><p>L’ensemble des contenus présents sur ce site (textes, images, photographies, logos, vidéos, documents et éléments graphiques) est la propriété de l’ONG TAUF ou de ses partenaires, sauf mention contraire. Toute reproduction, représentation, adaptation ou diffusion, totale ou partielle, sur quelque support que ce soit, sans autorisation écrite préalable de l’ONG TAUF est interdite.</p><h2>Responsabilité</h2><p>L’ONG TAUF s’efforce de publier des informations exactes et mises à jour. Elle ne saurait toutefois être tenue responsable des omissions, inexactitudes ou d’un défaut de mise à jour, ni de l’utilisation qui pourrait être faite des informations diffusées sur le site.</p><h2>Liens externes</h2><p>Le site peut contenir des liens vers des sites tiers. L’ONG TAUF n’exerce aucun contrôle sur ces sites et décline toute responsabilité quant à leur contenu ou à leurs pratiques.</p><h2>Contact</h2><p>Pour toute question concernant le site, vous pouvez écrire à <a href="mailto:ongtauf2022@gmail.com">ongtauf2022@gmail.com</a> ou utiliser la <a href="/contact">page de contact</a>.</p>'],
            ['title' => 'Politique de confidentialité', 'slug' => 'politique-de-confidentialite', 'subtitle' => 'Comment l’ONG TAUF collecte et protège vos données', 'body' => '<h2>Données collectées</h2><p>L’ONG TAUF collecte uniquement les données que vous nous transmettez volontairement lorsque vous utilisez le site, notamment :</p><ul><li><strong>Formulaire de contact :</strong> nom, adresse e-mail, sujet et message.</li><li><strong>Inscription à la newsletter :</strong> adresse e-mail.</li><li><strong>Inscriptions aux programmes et formations</strong> (Dictée PGL Bénin, Test TAUF, formations) : identité, coordonnées, informations liées à l’inscription et, le cas échéant, référence ou preuve de paiement.</li></ul><h2>Finalités</h2><p>Ces données sont utilisées pour :</p><ul><li>répondre à vos messages et demandes d’information ;</li><li>gérer les inscriptions, la participation aux activités et le suivi administratif ;</li><li>vous envoyer les informations auxquelles vous vous êtes abonné(e) (newsletter) ;</li><li>assurer le bon fonctionnement et la sécurité du site.</li></ul><h2>Base légale et conservation</h2><p>Le traitement repose sur votre démarche (demande de contact, inscription, abonnement) et sur l’intérêt légitime de l’ONG TAUF à organiser ses activités. Les données sont conservées pendant la durée nécessaire au traitement de votre demande et au suivi des activités concernées, puis archivées ou supprimées lorsque leur conservation n’est plus nécessaire.</p><h2>Partage des données</h2><p>Les données sont destinées aux membres habilités de l’ONG TAUF. Elles ne sont ni vendues ni cédées à des tiers. Elles peuvent être communiquées uniquement lorsque la loi l’exige ou lorsqu’un prestataire technique intervient pour le fonctionnement du site, dans le strict cadre de sa mission.</p><h2>Cookies</h2><p>Le site utilise des cookies nécessaires à son fonctionnement. Selon votre choix, des cookies de mesure d’audience peuvent également être utilisés pour améliorer l’expérience de navigation. Vous pouvez accepter ou refuser les cookies non essentiels via le bandeau affiché lors de votre visite.</p><h2>Vos droits</h2><p>Vous pouvez demander l’accès, la rectification ou la suppression des données vous concernant, ainsi que vous opposer à leur traitement dans les cas prévus par la réglementation applicable. Pour exercer vos droits, contactez l’ONG TAUF à <a href="mailto:ongtauf2022@gmail.com">ongtauf2022@gmail.com</a> ou par courrier à l’adresse : ONG TAUF, Parakou, République du Bénin.</p>'],
            ['title' => 'Bibliographie du président', 'slug' => 'bibliographie-du-president', 'subtitle' => 'Publications, ouvrages et contributions du président de l’ONG TAUF', 'body' => '<p>Le président de l’ONG TAUF accompagne depuis plusieurs années les jeunes, les enseignants et les acteurs de l’éducation au Bénin. Cette rubrique rassemble ses publications, ouvrages et contributions en faveur de la langue française, de la lecture et de l’entrepreneuriat jeunesse.</p><h2>Ouvrage</h2><h3>Réussir l’épreuve de dictée</h3><p><strong>Auteur :</strong> ONG TAUF<br><strong>Année d’édition :</strong> août 2025</p><p>Le livre intitulé «&nbsp;Réussir l’épreuve de dictée&nbsp;», publié par l’ONG TAUF, a été élaboré à la suite de la première édition de la Dictée PGL au Bénin.</p><p>Cet ouvrage constitue une modeste contribution de l’ONG TAUF à la promotion de la qualité de l’éducation et au relèvement du niveau des apprenants dans les différents sous-secteurs de l’enseignement maternel, primaire et secondaire, notamment en matière de lecture et d’écriture.</p><p>À travers ce document, l’ONG TAUF entend mettre à la disposition des apprenants et des enseignants un outil pédagogique pratique pour améliorer les compétences en orthographe et favoriser la maîtrise de la langue française.</p><p>L’ouvrage aborde notamment les points suivants :</p><ul><li>La définition de la dictée ;</li><li>Les différents types de dictées ;</li><li>Les méthodes et techniques pour réussir une épreuve de dictée ;</li><li>Les règles d’orthographe et de grammaire ;</li><li>Des exercices pratiques et des dictées d’entraînement ;</li><li>Un répertoire des mots invariables.</li></ul><h2>Articles et communications</h2><p>Textes, interventions et communications publiés dans le cadre des activités de l’ONG TAUF et de ses partenaires.</p><h2>Interventions et conférences</h2><p>Conférences, panels et rencontres éducatives animées au Bénin et dans la francophonie.</p><p><a href="'.route('programs.index').'">Découvrir nos programmes</a> · <a href="'.route('projects.index').'">Voir nos réalisations</a></p>'],
            ['title' => 'Questions fréquentes', 'slug' => 'faq', 'body' => ''],
        ];

        foreach ($pages as $i => $page) {
            Page::updateOrCreate(['slug' => $page['slug']], $page + ['status' => 'publie', 'order' => $i]);
        }
    }

    protected function programs(): void
    {
        $programs = [
            ['slug' => 'dictee-pgl-benin', 'title' => 'Dictée PGL Bénin', 'subtitle' => 'Programme phare', 'cover' => 'data/dictee_35_edition.png', 'excerpt' => 'La grande dictée qui rassemble les élèves du Bénin autour de la langue française.', 'body' => "<p>La Dictée PGL Bénin est le programme phare de l'ONG TAUF. Elle rassemble chaque année des milliers d'élèves autour de la passion des mots et de la maîtrise de la langue française.</p><p>Ce programme a pour ambition de promouvoir l'excellence linguistique, de développer le goût de la lecture et de valoriser le français chez les jeunes Béninois, du primaire au secondaire. Il s'agit d'un véritable outil pédagogique et d'un moment de convivialité qui fédère toute la communauté éducative.</p><h2>Le règlement</h2><p>Les participants sont répartis par niveau. La dictée est organisée en plusieurs tours, jusqu'à la grande finale nationale. Chaque tour permet de sélectionner les meilleurs candidats qui accèdent au niveau suivant.</p><h2>Le palmarès</h2><p>Chaque édition récompense les meilleurs élèves avec des prix et des bourses scolaires. Au-delà des récompenses, ce sont la confiance en soi, l'effort et la persévérance qui sont valorisés.</p><h2>Notre impact</h2><p>Depuis sa création, ce programme a touché des milliers d'élèves et a contribué à améliorer significativement leurs compétences orthographiques et rédactionnelles.</p>", 'featured' => true, 'order' => 1],
            ['slug' => 'eveil-a-la-lecture', 'title' => 'Éveil à la lecture', 'subtitle' => 'Éducation', 'cover' => 'data/dictee_internationale_2026.png', 'excerpt' => 'Des ateliers pour donner le goût de la lecture aux plus jeunes.', 'body' => '<p>Ce programme propose des ateliers de lecture animés dans les écoles et les bibliothèques pour éveiller les enfants au plaisir de lire.</p>', 'featured' => true, 'order' => 2],
            ['slug' => 'concours-idees-entrepreneuriales', 'title' => 'Concours d’idées entrepreneuriales', 'subtitle' => 'Innovation', 'cover' => 'data/meeting.png', 'excerpt' => "Un concours qui valorise l'esprit d'initiative et les idées entrepreneuriales des jeunes.", 'body' => "<p>Le Concours d’idées entrepreneuriales accompagne les jeunes qui imaginent des solutions concrètes aux défis de leur communauté. Il valorise la créativité, l'esprit d'initiative, la capacité à construire un projet et à le présenter clairement.</p><p>Les participants sont guidés pour transformer une idée en projet viable : identification du besoin, conception de la solution, modèle simple et pitch devant un jury. Au-delà de la compétition, le programme vise à cultiver l'autonomie, la confiance et la culture de l'entrepreneuriat chez les jeunes Béninois.</p>", 'featured' => true, 'order' => 3],
            ['slug' => 'bibliotheques-solidaires', 'title' => 'Bibliothèques solidaires', 'subtitle' => 'Social', 'excerpt' => "Dotation en livres et création d'espaces de lecture dans les écoles.", 'body' => '<p>Nous collectons et distribuons des livres pour créer des espaces de lecture accessibles aux élèves des zones rurales.</p>', 'featured' => false, 'order' => 4],
        ];

        $stale = Program::whereIn('slug', ['concours-deloquence', 'concours-didees-entrepreneuriales'])->get();
        if ($stale->isNotEmpty()) {
            if (Program::where('slug', 'concours-idees-entrepreneuriales')->exists()) {
                $stale->each->delete();
            } else {
                $stale->first()->update([
                    'slug' => 'concours-idees-entrepreneuriales',
                    'title' => 'Concours d’idées entrepreneuriales',
                ]);
            }
        }

        foreach ($programs as $program) {
            Program::updateOrCreate(['slug' => $program['slug']], $program + ['status' => 'publie']);
        }
    }

    protected function formations(): void
    {
        $formations = [
            ['title' => 'Financement de micros-projets', 'subtitle' => 'Formation', 'excerpt' => 'Accompagnement au montage et au financement de micros-projets pour les jeunes, les entrepreneurs et les acteurs locaux.', 'body' => '<p>Le financement reste l\'un des principaux obstacles auxquels se heurtent les jeunes porteurs de projets, les associations et les initiatives locales au Bénin. Cette formation vous accompagne pas à pas, de l\'idée initiale à la présentation d\'un dossier crédible et convaincant devant des partenaires et des financeurs.</p><h2>Pourquoi cette formation ?</h2><p>Un projet bien pensé ne suffit pas : il faut encore savoir le formuler, le chiffrer, l\'inscrire dans une démarche crédible et le défendre. Cette formation vous donne les outils pour passer de l\'intention à l\'action et pour transformer une bonne idée en projet financé et accompagné.</p><h2>Objectifs pédagogiques</h2><ul><li>Définir précisément un besoin, une cible et des résultats attendus.</li><li>Construire un budget réaliste, cohérent et défendable.</li><li>Élaborer un plan d\'action clair et un calendrier de réalisation.</li><li>Identifier les sources de financement adaptées : subventions, mécénat, partenariats, microcrédit.</li><li>Rédiger un dossier de financement et un argumentaire convaincants.</li><li>Présenter et défendre son projet avec assurance devant un jury ou un partenaire.</li><li>Mettre en place un suivi simple et une reddition de comptes crédible.</li></ul><h2>Au programme</h2><ul><li>Diagnostic du projet et clarification du besoin.</li><li>Étude de faisabilité et analyse des risques.</li><li>Budget, plan de trésorerie et indicateurs de suivi.</li><li>Cartographie des financeurs et lecture des appels à projets.</li><li>Rédaction du dossier et structuration de l\'argumentaire.</li><li>Simulation de pitch et retour d\'expérience.</li></ul><h2>Public et prérequis</h2><p>Porteurs de projets, jeunes entrepreneurs, responsables associatifs, étudiants et toute personne souhaitant monter et financer un microprojet. Aucun prérequis technique n\'est exigé : la formation est accessible aux débutants comme aux porteurs de projets déjà avancés.</p><h2>Modalités</h2><p>Formation animée en présentiel par des formateurs expérimentés, en petits groupes, avec des cas pratiques et des ateliers d\'application. La durée et le calendrier de chaque session sont communiqués lors de l\'ouverture des inscriptions. Une attestation de participation est délivrée en fin de session.</p><h2>Ce que vous saurez faire à l\'issue</h2><p>À l\'issue de la formation, vous serez capable de monter un dossier de financement complet, de dialoguer avec des partenaires et de piloter votre projet dans la durée, avec rigueur et transparence.</p>', 'order' => 1],
            ['title' => 'Développement des affaires - Partenariats', 'subtitle' => 'Formation', 'excerpt' => 'Stratégies de développement commercial et mise en place de partenariats durables pour entrepreneurs et acteurs associatifs.', 'body' => '<p>Développer des affaires et construire des partenariats durables suppose à la fois une vision claire, une bonne connaissance du terrain et une capacité à négocier et à collaborer. Cette formation vous donne les méthodes et les outils pour structurer votre stratégie commerciale et mettre en place des partenariats féconds.</p><h2>Pourquoi cette formation ?</h2><p>Beaucoup de projets et d\'initiatives peinent à se développer faute de stratégie commerciale et de partenariats solides. Cette formation vous aide à passer d\'une logique de survie à une logique de développement, en vous appuyant sur des partenariats gagnant-gagnant et une présence crédible auprès des acteurs économiques.</p><h2>Objectifs pédagogiques</h2><ul><li>Comprendre les fondamentaux du développement des affaires.</li><li>Définir une stratégie commerciale et des objectifs réalistes.</li><li>Identifier et qualifier des partenaires potentiels.</li><li>Conduire une négociation équilibrée et durable.</li><li>Formaliser un partenariat (convention, engagements, suivi).</li><li>Évaluer et faire évoluer la relation partenariale.</li></ul><h2>Au programme</h2><ul><li>Diagnostic de votre activité et de votre marché.</li><li>Stratégie commerciale et positionnement.</li><li>Prospection et qualification des partenaires.</li><li>Négociation et gestion des objections.</li><li>Formalisation et suivi des partenariats.</li><li>Mise en situation et études de cas.</li></ul><h2>Public et prérequis</h2><p>Entrepreneurs, porteurs de projets, responsables d\'ONG, chargés de partenariats et tout professionnel souhaitant renforcer ses compétences commerciales. Ouverte à tous niveaux ; une expérience professionnelle est un plus.</p><h2>Modalités</h2><p>Formation interactive en présentiel, alternant apports théoriques, études de cas et mises en situation. Durée et calendrier communiqués à l\'ouverture des inscriptions. Attestation de participation délivrée en fin de session.</p><h2>Ce que vous saurez faire à l\'issue</h2><p>Vous serez en mesure de définir une stratégie de développement, d\'initier et de conclure des partenariats durables et de piloter une relation partenariale dans la durée.</p>', 'order' => 2],
            ['title' => 'Management des ONG naissantes', 'subtitle' => 'Formation', 'excerpt' => 'Outils de gestion, de gouvernance et d’organisation pour les ONG en phase de création.', 'body' => '<p>Créer et faire vivre une ONG suppose bien plus que de la bonne volonté : il faut une gouvernance claire, des outils de gestion, une planification rigoureuse et un suivi des actions. Cette formation s\'adresse aux ONG en phase de création et à leurs équipes, pour les aider à poser des bases solides et durables.</p><h2>Pourquoi cette formation ?</h2><p>De nombreuses ONG naissantes échouent faute de structure, de gouvernance et d\'outils de gestion. Cette formation vous aide à éviter les pièges classiques et à mettre en place, dès le départ, une organisation saine, transparente et efficace, capable d\'attirer des partenaires et de porter des projets.</p><h2>Objectifs pédagogiques</h2><ul><li>Comprendre le fonctionnement et les obligations d\'une ONG.</li><li>Mettre en place une gouvernance claire et partagée.</li><li>Organiser la gestion administrative et financière.</li><li>Planifier et suivre les actions et les projets.</li><li>Communiquer et mobiliser autour de la mission.</li><li>Préparer le dépôt de dossiers et la reddition de comptes.</li></ul><h2>Au programme</h2><ul><li>Statut, mission, vision et gouvernance d\'une ONG.</li><li>Organisation et répartition des rôles.</li><li>Gestion administrative et financière de base.</li><li>Planification, suivi et évaluation des actions.</li><li>Communication et mobilisation des ressources.</li><li>Reddition de comptes et bonnes pratiques.</li></ul><h2>Public et prérequis</h2><p>Fondateurs et membres d\'ONG naissantes, responsables associatifs, bénévoles et toute personne impliquée dans la création ou la structuration d\'une organisation à but non lucratif. Aucun prérequis.</p><h2>Modalités</h2><p>Formation en présentiel, alternant apports, ateliers et partage d\'expérience. Durée et calendrier communiqués à l\'ouverture des inscriptions. Attestation de participation délivrée en fin de session.</p><h2>Ce que vous saurez faire à l\'issue</h2><p>Vous disposerez d\'une feuille de route pour structurer votre ONG, de la gouvernance à la reddition de comptes, et pour porter vos projets avec crédibilité.</p>', 'order' => 3],
        ];

        foreach ($formations as $formation) {
            Formation::updateOrCreate(
                ['slug' => Str::slug($formation['title'])],
                $formation + ['status' => 'publie'],
            );
        }
    }

    protected function projects(): void
    {
        $projects = [
            ['title' => 'Édition 2025 de la Dictée PGL Bénin', 'excerpt' => 'Plus de 5 000 élèves mobilisés à travers tout le Bénin.', 'location' => 'Cotonou, Bénin', 'context' => "<p>L'édition 2025 de la Dictée PGL Bénin a rassemblé des élèves de toutes les régions du pays autour d'une même passion : celle de la langue française.</p><p>Cette édition s'est déroulée dans une ambiance conviviale et compétitive, favorisant l'échange, l'émulation et le partage entre élèves, enseignants et partenaires.</p>", 'objectives' => '<p>Promouvoir la langue française, encourager la lecture, développer l\'orthographe et récompenser les meilleurs élèves en valorisant l\'effort et la persévérance.</p>', 'results' => '<p>Plus de 5 000 participants, 200 écoles mobilisées et 30 lauréats récompensés. Cette édition a permis d\'accroître considérablement la motivation des élèves pour l\'apprentissage du français et a renforcé le lien entre les écoles et nos partenaires.</p>', 'indicators' => [['label' => 'Élèves participants', 'value' => '5 000'], ['label' => 'Écoles', 'value' => '200'], ['label' => 'Lauréats', 'value' => '30']], 'started_at' => '2025-02-01', 'ended_at' => '2025-05-30', 'order' => 1],
            ['title' => 'Dotation en fournitures scolaires', 'excerpt' => 'Distribution de kits scolaires aux élèves défavorisés.', 'location' => 'Zou, Bénin', 'context' => '<p>Dans de nombreuses écoles rurales de la région du Zou, les élèves sont confrontés à des difficultés matérielles qui compromettent leur scolarité. Le manque de cahiers, de stylos, de crayons et d\'autres fournitures constitue un frein à leur réussite.</p>', 'objectives' => '<p>Fournir des kits scolaires complets aux élèves défavorisés, contribuer à la lutte contre la déscolarisation et favoriser l\'égalité des chances face à l\'éducation.</p>', 'results' => '<p>1 200 kits distribués dans 15 écoles. Cette action a permis de réduire l\'absentéisme, de renforcer la motivation des élèves et d\'alléger le fardeau financier des familles les plus vulnérables.</p>', 'indicators' => [['label' => 'Kits distribués', 'value' => '1 200'], ['label' => 'Écoles', 'value' => '15']], 'started_at' => '2024-09-01', 'ended_at' => '2024-11-30', 'order' => 2],
            ['title' => 'Ateliers de lecture dans les écoles', 'excerpt' => "Séances d'animation autour du livre pour les plus jeunes.", 'location' => 'Atlantique, Bénin', 'context' => '<p>Le goût de la lecture se développe dès le plus jeune âge. Cependant, dans plusieurs écoles, les espaces de lecture sont inexistants et l\'accès aux livres est limité, ce qui freine le développement du plaisir de lire.</p>', 'objectives' => '<p>Encourager la lecture chez les élèves du primaire, développer leur imagination, enrichir leur vocabulaire et leur donner le goût des livres à travers des animations ludiques.</p>', 'results' => '<p>50 ateliers organisés, 2 000 enfants sensibilisés. Grâce à ces ateliers interactifs, de nombreux élèves ont découvert le plaisir de lire et ont développé une attitude positive vis-à-vis des livres.</p>', 'indicators' => [['label' => 'Ateliers', 'value' => '50'], ['label' => 'Enfants', 'value' => '2 000']], 'started_at' => '2025-01-15', 'ended_at' => '2025-04-15', 'order' => 3],
            ['title' => 'Reboisement et cadre de vie', 'excerpt' => 'Actions de plantation et de sensibilisation pour un cadre de vie sain et durable.', 'location' => 'Bénin', 'context' => "<p>La protection de l'environnement et l'amélioration du cadre de vie figurent parmi les engagements de l'ONG TAUF. À travers des actions de plantation d'arbres et de sensibilisation, l'organisation contribue à un environnement plus sain pour les communautés et les jeunes.</p>", 'objectives' => "<p>Planter et entretenir des arbres, sensibiliser les jeunes et les communautés à la protection de l'environnement, et valoriser un cadre de vie durable.</p>", 'results' => "<p>Les actions menées ont permis de sensibiliser les participants et de renforcer l'engagement en faveur de l'environnement et du cadre de vie.</p>", 'started_at' => '2025-06-01', 'ended_at' => '2025-12-31', 'order' => 4],
        ];

        foreach ($projects as $project) {
            Project::updateOrCreate(['slug' => Str::slug($project['title'])], $project + ['status' => 'publie']);
        }

        $projectMedia = [
            'edition-2025-de-la-dictee-pgl-benin' => [
                'cover' => 'data/dictee_finale_benin_2025.png',
                'gallery' => [
                    'projects/gallery/yS9ga2MCul7NXaxfH4oX-church.png',
                    'data/dictee_35_edition.png',
                    'data/remise_prix_tauf_2025.png',
                    'data/remise_prix_tauf.png',
                    'data/remise_tauf.png',
                    'data/remise_prix.png',
                ],
            ],
            'dotation-en-fournitures-scolaires' => [
                'cover' => 'data/meeting.png',
            ],
            'ateliers-de-lecture-dans-les-ecoles' => [
                'cover' => 'data/dictee_finale_benin_2025.png',
            ],
            'reboisement-et-cadre-de-vie' => [
                'cover' => 'data/plantation.png',
                'gallery' => [
                    'data/plantation.png',
                    'data/cadre_de_vie.png',
                    'data/cadre_vie.png',
                    'data/arbre_cadre_de_vie.png',
                ],
            ],
        ];

        foreach ($projectMedia as $slug => $media) {
            Project::where('slug', $slug)->update($media);
        }
    }

    /**
     * @param  array<string, Category>  $categories
     */
    protected function posts(User $admin, array $categories): void
    {
        $posts = [
            ['title' => 'Lancement officiel de la Dictée PGL Bénin 2026', 'category' => 'Dictée PGL Bénin', 'cover' => 'data/dictee_internationale_2026.png', 'excerpt' => "L'ONG TAUF annonce le lancement de la nouvelle édition de la Dictée PGL Bénin, avec des inscriptions ouvertes dans toutes les écoles partenaires.", 'body' => "<p>C'est officiel : la nouvelle édition de la Dictée PGL Bénin est lancée ! Les inscriptions sont ouvertes dans les écoles partenaires à travers tout le pays. Cette édition marque une étape importante pour l'ONG TAUF qui, depuis plusieurs années, s'attache à faire rayonner la langue française auprès des jeunes Béninois.</p><p>Cette année encore, des milliers d'élèves sont attendus pour célébrer la langue française et la culture. La Dictée PGL Bénin s'inscrit dans une dynamique de valorisation du français, d'encouragement à la lecture et de stimulation de l'esprit critique des élèves du primaire et du secondaire.</p><p>L'objectif est de faire de cet événement un véritable rendez-vous éducatif et culturel qui mobilise enseignants, parents, élèves et partenaires autour d'une même passion : celle des mots. Les modalités d'inscription sont disponibles auprès des chefs d'établissement des écoles partenaires.</p>"],
            ['title' => "Nos actions de terrain pendant l'année scolaire", 'category' => 'Actualités', 'cover' => 'data/plantation.png', 'excerpt' => "Retour sur les activités menées par l'ONG TAUF auprès des écoles.", 'body' => "<p>Toute l'année, l'ONG TAUF mène des actions concrètes auprès des élèves et des enseignants : ateliers de lecture, distributions de fournitures scolaires, accompagnement pédagogique et valorisation de la lecture. Ces actions visent à améliorer la qualité de l'apprentissage et à favoriser l'accès à une éducation inclusive et équitable.</p><p>Grâce à la mobilisation de nos bénévoles, de nos enseignants et de nos partenaires, nous avons pu toucher un grand nombre d'écoles, notamment dans les zones rurales et périurbaines. Chaque intervention est l'occasion de créer un climat de motivation chez les élèves et de les encourager à donner le meilleur d'eux-mêmes.</p><p>Merci à tous nos bénévoles et partenaires pour leur engagement ! Ensemble, nous contribuons à bâtir un avenir meilleur pour les jeunes Béninois.</p>"],
            ['title' => 'Communiqué : résultats de la grande finale', 'category' => 'Communiqués', 'cover' => 'data/remise_prix_tauf.png', 'excerpt' => 'Découvrez le palmarès de la grande finale nationale.', 'body' => "<p>La grande finale nationale de la Dictée PGL Bénin a livré son verdict. Félicitations à tous les lauréats et à leurs encadreurs pour leur engagement, leur rigueur et leur passion pour la langue française.</p><p>Cette édition a été marquée par un niveau exceptionnel et une ambiance chaleureuse qui a réuni élèves, enseignants, parents et partenaires. Nous tenons à exprimer notre gratitude à l'ensemble des acteurs qui ont contribué au succès de cette manifestation.</p><p>Le palmarès complet sera publié sur notre site dans les prochains jours. Nous invitons tous les participants à garder le cap et à se préparer pour la prochaine édition !</p>"],
            ['title' => "Devenir bénévole pour l'ONG TAUF", 'category' => 'Actualités', 'cover' => 'data/meeting.png', 'excerpt' => 'Rejoignez notre équipe de bénévoles et participez à nos programmes.', 'body' => "<p>Vous souhaitez vous engager pour l'éducation ? L'ONG TAUF recrute des bénévoles passionnés pour accompagner ses événements et ses programmes d'alphabétisation, de lecture et de promotion du français.</p><p>Que vous soyez étudiant, enseignant, professionnel ou tout simplement passionné d'éducation, votre contribution compte. Nous recherchons des bénévoles pour l'animation des ateliers, l'organisation des événements, la communication, l'accueil des participants et bien d'autres missions.</p><p>Contactez-nous dès aujourd'hui ! Votre engagement peut changer la vie d'un jeune.</p>"],
        ];

        foreach ($posts as $i => $data) {
            Post::updateOrCreate(
                ['slug' => Str::slug($data['title'])],
                [
                    'title' => $data['title'],
                    'category_id' => $categories[$data['category']]->id ?? null,
                    'user_id' => $admin->id,
                    'excerpt' => $data['excerpt'],
                    'body' => $data['body'],
                    'cover' => $data['cover'] ?? null,
                    'status' => 'publie',
                    'published_at' => now()->subDays($i * 3 + 1),
                ],
            );
        }
    }

    protected function events(): void
    {
        $events = [
            ['title' => 'Grande finale de la Dictée PGL Bénin 2026 - 2027', 'cover' => 'data/dictee_internationale_2026.png', 'excerpt' => 'La finale nationale de la Dictée PGL Bénin réunit les meilleurs finalistes venus de toutes les régions.', 'location' => 'Palais des Congrès, Cotonou', 'starts_at' => now()->addDays(20)->setTime(9, 0), 'ends_at' => now()->addDays(20)->setTime(14, 0), 'body' => "<p>Après plusieurs tours préliminaires organisés dans les régions et les départements, les meilleurs candidats s'affrontent lors de la grande finale nationale de la Dictée PGL Bénin.</p><p>Cette journée est placée sous le signe de la célébration du français, de l'excellence et de la jeunesse. Elle sera marquée par des prestations, la remise des prix et la reconnaissance des efforts fournis par les élèves, leurs enseignants et leurs parents.</p><p>Nous invitons tous les amoureux de la langue française à assister à cet événement qui constitue un véritable rendez-vous culturel au Bénin.</p>"],
            ['title' => 'Atelier de formation des enseignants', 'cover' => 'data/meeting.png', 'excerpt' => 'Renforcement des capacités des encadreurs.', 'location' => 'Cotonou', 'starts_at' => now()->addDays(35)->setTime(8, 30), 'ends_at' => now()->addDays(35)->setTime(16, 0)],
            ['title' => 'Journée de lecture dans les écoles', 'cover' => 'data/dictee_finale_benin_2025.png', 'excerpt' => 'Une journée dédiée au livre et à la lecture.', 'location' => 'Écoles partenaires', 'starts_at' => now()->subDays(15)->setTime(9, 0), 'ends_at' => now()->subDays(15)->setTime(15, 0)],
        ];

        foreach ($events as $event) {
            Event::updateOrCreate(['slug' => Str::slug($event['title'])], $event + ['status' => 'publie']);
        }
    }

    protected function media(): void
    {
        $albums = [
            [
                'name' => 'Dictée PGL Bénin 2025',
                'description' => "Les meilleurs moments de l'édition 2025.",
                'cover' => 'data/dictee_finale_benin_2025.png',
                'photos' => [
                    ['file' => 'data/dictee_finale_benin_2025.png', 'title' => 'Grande finale de la Dictée PGL Bénin 2025'],
                    ['file' => 'data/dictee_35_edition.png', 'title' => '35e édition de la Dictée PGL Bénin'],
                    ['file' => 'data/remise_prix_tauf_2025.png', 'title' => 'Remise des prix 2025'],
                ],
            ],
            [
                'name' => 'Remise de prix',
                'description' => 'Les lauréats à l’honneur.',
                'cover' => 'data/remise_prix_tauf.png',
                'photos' => [
                    ['file' => 'data/remise_prix_tauf.png', 'title' => 'Cérémonie de remise des prix'],
                    ['file' => 'data/remise_prix.png', 'title' => 'Lauréats de la Dictée PGL'],
                    ['file' => 'data/remise_tauf.png', 'title' => 'Remise des prix ONG TAUF'],
                    ['file' => 'data/remise_prix_tauf_2025.png', 'title' => 'Remise des prix 2025'],
                ],
            ],
            [
                'name' => 'Ateliers de lecture',
                'description' => 'Nos ateliers dans les écoles.',
                'cover' => 'images/dictee/francophonie.jpg',
                'photos' => [
                    ['file' => 'images/dictee/francophonie.jpg', 'title' => 'Semaine de la francophonie', 'mime' => 'image/jpeg'],
                    ['file' => 'images/dictee/municipalites.jpeg', 'title' => 'Rencontre avec les municipalités', 'mime' => 'image/jpeg'],
                    ['file' => 'images/dictee/dictee-pgl.jpg', 'title' => 'Dictée PGL Bénin 2025', 'mime' => 'image/jpeg'],
                ],
            ],
            [
                'name' => 'Dictée internationale 2026',
                'description' => 'La Dictée PGL Bénin à l’international.',
                'cover' => 'data/dictee_internationale_2026.png',
                'photos' => [
                    ['file' => 'data/dictee_internationale_2026.png', 'title' => 'Dictée internationale 2026'],
                    ['file' => 'data/dictee_35_edition.png', 'title' => '35e édition de la Dictée PGL Bénin'],
                ],
            ],
            [
                'name' => 'Rencontres & partenariats',
                'description' => 'Rencontres avec les partenaires et les acteurs éducatifs.',
                'cover' => 'data/meeting.png',
                'photos' => [
                    ['file' => 'data/meeting.png', 'title' => 'Rencontre avec les partenaires'],
                ],
            ],
            [
                'name' => 'Cadre de vie & environnement',
                'description' => 'Nos actions pour un cadre de vie sain et durable.',
                'cover' => 'data/plantation.png',
                'photos' => [
                    ['file' => 'data/plantation.png', 'title' => 'Plantation d’arbres'],
                    ['file' => 'data/cadre_de_vie.png', 'title' => 'Cadre de vie'],
                    ['file' => 'data/cadre_vie.png', 'title' => 'Environnement et cadre de vie'],
                    ['file' => 'data/arbre_cadre_de_vie.png', 'title' => 'Arbre et cadre de vie'],
                ],
            ],
        ];

        foreach ($albums as $i => $album) {
            $created = Album::updateOrCreate(
                ['slug' => Str::slug($album['name'])],
                ['name' => $album['name'], 'description' => $album['description'], 'cover' => $album['cover'], 'order' => $i]
            );

            Media::where('album_id', $created->id)->where('type', 'image')->delete();

            foreach ($album['photos'] as $j => $photo) {
                Media::create([
                    'album_id' => $created->id,
                    'title' => $photo['title'],
                    'alt' => $photo['title'],
                    'file_path' => $photo['file'],
                    'type' => 'image',
                    'mime' => $photo['mime'] ?? 'image/png',
                    'order' => $j,
                ]);
            }
        }

        Media::updateOrCreate(
            ['file_path' => 'data/president_tauf.png'],
            ['title' => 'Portrait du président', 'alt' => 'Narcisse SAMBIENI', 'type' => 'image', 'mime' => 'image/png', 'album_id' => null, 'order' => 0],
        );

        Media::updateOrCreate(
            ['file_path' => 'data/presentation.mp4'],
            ['title' => 'Présentation de l’ONG TAUF', 'alt' => 'Vidéo de présentation de l’ONG TAUF', 'type' => 'video', 'mime' => 'video/mp4', 'album_id' => Album::where('slug', 'dictee-pgl-benin-2025')->value('id'), 'order' => 0],
        );
    }

    protected function partners(): void
    {
        Partner::whereIn('name', [
            'Partenaire à confirmer',
            "Ministère de l'Éducation",
            'Ambassade de France',
            'Francophonie',
            'Fondation partenaire',
            'Entreprise mécène',
            'Université partenaire',
        ])->delete();

        $partners = [
            ['name' => 'Fondation PGL', 'category' => 'Éducatif'],
            ['name' => 'NSIA Fondation', 'category' => 'Financier'],
            ['name' => 'Librairie Le Logos', 'category' => 'Librairie'],
            ['name' => 'Restaurant Le Moment', 'category' => 'Restauration'],
            ['name' => 'Tata Média TV', 'category' => 'Média'],
            ['name' => 'Radio Deema', 'category' => 'Média'],
            ['name' => 'Mairie de Parakou', 'category' => 'Institutionnel'],
            ['name' => 'Université de Parakou', 'category' => 'Académique'],
            ['name' => 'CEG Nima', 'category' => 'Établissement scolaire'],
            ['name' => 'FEDAPE', 'category' => "Fédération des parents d'élèves du Borgou"],
        ];

        foreach ($partners as $index => $partner) {
            Partner::updateOrCreate(
                ['name' => $partner['name']],
                $partner + [
                    'is_active' => true,
                    'order' => $index,
                ],
            );
        }
    }

    protected function testimonials(): void
    {
        $items = [
            ['name' => 'Aïcha S.', 'role' => 'Enseignante', 'content' => "La Dictée PGL Bénin motive énormément mes élèves. C'est un formidable outil pédagogique."],
            ['name' => 'Jean-Marc D.', 'role' => 'Parent d\'élève', 'content' => "Cette compétition a transformé le rapport de ma fille aux livres. Merci à l'ONG TAUF !"],
            ['name' => 'Fatou B.', 'role' => 'Lauréate', 'content' => "Participer à la Dictée PGL Bénin a été une expérience inoubliable qui m'a donné confiance en moi."],
        ];

        foreach ($items as $i => $item) {
            Testimonial::updateOrCreate(
                ['name' => $item['name']],
                ['role' => $item['role'], 'content' => $item['content'], 'is_active' => true, 'order' => $i],
            );
        }
    }

    protected function slides(): void
    {
        $slides = [
            ['title' => 'Ensemble pour une éducation de base de qualité au Bénin', 'subtitle' => 'ONG TAUF', 'text' => "Nous œuvrons pour l'épanouissement des jeunes à travers la promotion des sciences et des mathématiques et des programmes éducatifs, culturels et sociaux.", 'image' => 'data/dictee_finale_benin_2025.png', 'button_text' => 'Découvrir nos programmes', 'button_url' => '/programmes'],
        ];

        foreach ($slides as $i => $slide) {
            Slide::updateOrCreate(
                ['order' => $i],
                ['title' => $slide['title'], 'subtitle' => $slide['subtitle'], 'text' => $slide['text'], 'image' => $slide['image'], 'button_text' => $slide['button_text'], 'button_url' => $slide['button_url'], 'is_active' => true],
            );
        }
    }

    protected function team(): void
    {
        TeamMember::updateOrCreate(
            ['name' => 'Prénom Nom', 'role' => 'Président(e)'],
            ['group' => 'bureau', 'photo' => 'images/placeholder.svg', 'is_active' => true, 'order' => 0],
        );

        $council = [
            ['name' => 'SAMBIENI Narcisse', 'role' => "Fondateur, Président du conseil d'administration", 'email' => 'narcissesambieni@gmail.com', 'photo' => 'data/president_tauf.png'],
            ['name' => 'GNAGO Dopo François', 'role' => 'Secrétaire général', 'photo' => 'data/GNAGO_François.png'],
            ['name' => 'GUEDEGUE Awesso Clément', 'role' => 'Trésorier général', 'photo' => 'data/GUEDEGUE_Awesso.png'],
            ['name' => 'ABOUDOU Issifou', 'role' => 'Secrétaire général adjoint, Conseiller technique à la dictée', 'photo' => 'data/aboudou_isifou.jpeg'],
            ['name' => 'SOSSOU BIADJA Childéric', 'role' => 'Conseiller technique à la formation', 'photo' => 'data/SOSSOU.png'],
            ['name' => 'SABI NANTA Djibril', 'role' => 'Conseiller technique à l’environnement', 'photo' => 'images/placeholder.svg'],
            ['name' => 'YOA Mathieu', 'role' => 'Conseiller technique à l’engagement civique', 'photo' => 'data/YOA_Mathieu.png'],
        ];

        TeamMember::where('group', 'conseil')
            ->whereIn('name', [
                'Président TAUF',
                'Vice-président TAUF',
                'Secrétaire générale TAUF',
                'Trésorier TAUF',
                'Directeur Général TAUF',
                'Directeur Technique Chargé à la Formation',
                'Directeur Technique Chargé à la Dictée',
                "Directeur Technique Chargé à l'Environnement",
                'Conseiller pédagogique TAUF',
                'Conseillère jeunesse TAUF',
                'Directeur Général',
                'Directeur Technique à la Formation',
                'Directeur Technique à la Dictée',
                "Directeur Technique à l'Environnement",
            ])
            ->delete();

        foreach ($council as $index => $member) {
            TeamMember::updateOrCreate(
                ['name' => $member['name']],
                $member + [
                    'group' => 'conseil',
                    'is_active' => true,
                    'order' => $index,
                ],
            );
        }

        $volunteers = [
            ['name' => 'Bénévole animation', 'role' => 'Animation'],
            ['name' => 'Bénévole lecture', 'role' => 'Ateliers de lecture'],
            ['name' => 'Bénévole événements', 'role' => 'Événements'],
            ['name' => 'Bénévole communication', 'role' => 'Communication'],
            ['name' => 'Bénévole accueil', 'role' => 'Accueil'],
            ['name' => 'Bénévole suivi pédagogique', 'role' => 'Suivi pédagogique'],
        ];

        foreach ($volunteers as $index => $member) {
            TeamMember::updateOrCreate(
                ['name' => $member['name']],
                $member + [
                    'group' => 'volontaires',
                    'photo' => null,
                    'is_active' => true,
                    'order' => $index,
                ],
            );
        }

        $coordinators = [
            ['name' => 'ABOUDOU Issifou', 'role' => 'Coordinateur départemental — Atacora', 'photo' => 'data/aboudou_isifou.jpeg'],
            ['name' => 'THE-DJENI Aziz', 'role' => 'Coordinateur départemental — Donga', 'photo' => 'images/placeholder.svg'],
            ['name' => 'MOUCOURE Hadi', 'role' => 'Coordinateur départemental — Borgou', 'photo' => 'images/placeholder.svg'],
            ['name' => 'ANAGO Corneille', 'role' => 'Coordinateur départemental — Alibori', 'photo' => 'images/placeholder.svg'],
        ];

        TeamMember::where('group', 'volontaires')
            ->whereIn('name', [
                'Coordinateur départemental Donga',
                'Coordinateur départemental Atacora',
                'Coordinateur départemental Borgou',
                'Coordinateur départemental Alibori',
            ])
            ->delete();

        foreach ($coordinators as $index => $member) {
            TeamMember::updateOrCreate(
                ['name' => $member['name'], 'group' => 'volontaires'],
                $member + [
                    'group' => 'volontaires',
                    'is_active' => true,
                    'order' => $index,
                ],
            );
        }
    }

    protected function stats(): void
    {
        $stats = [
            ['label' => 'Élèves touchés', 'value' => '5000', 'suffix' => '+'],
            ['label' => 'Écoles partenaires', 'value' => '200', 'suffix' => '+'],
            ['label' => 'Éditions organisées', 'value' => '10', 'suffix' => ''],
            ['label' => 'Bénévoles engagés', 'value' => '120', 'suffix' => '+'],
        ];

        foreach ($stats as $i => $stat) {
            Stat::updateOrCreate(
                ['label' => $stat['label']],
                ['value' => $stat['value'], 'suffix' => $stat['suffix'], 'is_active' => true, 'order' => $i],
            );
        }
    }
}
