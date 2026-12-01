@extends('layouts.front')

@php
    $panels = [
        [
            'image' => 'images/dictee/francophonie.jpg',
            'title' => 'La Dictée P.G.L. de la Francophonie',
            'body' => '<p>Un projet rassembleur qui s’adresse aux entreprises et aux institutions soucieuses et engagées dans la valorisation de la langue française. Il invite également le grand public à tester ses connaissances tout en soutenant la cause de la francophonie.</p><p>À travers cet événement fédérateur, les partenaires affirment leur attachement à la langue française et à la diversité culturelle. Les fonds et l’engagement mobilisés contribuent à soutenir les programmes éducatifs et les actions de terrain menées par la Fondation P.G.L. et ses relais, dont l’ONG TAUF au Bénin.</p>',
            'links' => [
                ['label' => 'Entreprises', 'url' => 'https://fondationpgl.ca/dictee-pgl/la-dictee-pgl-de-la-francophonie/'],
                ['label' => 'Grand public', 'url' => 'https://fondationpgl.ca/dictee-pgl/la-dictee-pgl-de-la-francophonie-grand-public/'],
            ],
            'dark' => true,
            'imageLast' => true,
        ],
        [
            'image' => 'images/dictee/dictee-pgl.jpg',
            'title' => 'La Dictée P.G.L.',
            'body' => '<p>Un projet éducatif majeur mis en place en 1991, la Dictée P.G.L. s’adresse aux écoles primaires et secondaires. Elle cherche à sensibiliser les jeunes, de manière ludique, aux enjeux du monde qui les entoure et à améliorer l’usage et la maîtrise de la langue française.</p><p>Les enseignants y trouvent un support pédagogique motivant : la dictée favorise la concentration, l’écoute, le raisonnement et le goût de l’effort. Elle encourage aussi la lecture, l’écriture et le débat, et permet aux élèves de se mesurer à d’autres dans un esprit de fair-play et de convivialité.</p><p>Au Bénin, la Dictée PGL Bénin rassemble chaque année des milliers d’élèves et constitue un temps fort de la vie scolaire, autour de la passion des mots et de l’excellence linguistique.</p>',
            'links' => [
                ['label' => 'Écoles primaires et secondaires', 'url' => 'https://fondationpgl.ca/dictee-pgl/'],
            ],
            'dark' => false,
            'imageLast' => false,
        ],
        [
            'image' => 'images/dictee/municipalites.jpeg',
            'title' => 'La Dictée P.G.L. des municipalités',
            'body' => '<p>Une initiative porteuse destinée aux personnes adultes nouvellement arrivées dans différentes municipalités québécoises, visant à contribuer à la valorisation de la langue française et au vivre-ensemble.</p><p>La Dictée P.G.L. des municipalités propose des textes adaptés au public adulte, dans un esprit d’accueil et d’inclusion. Elle permet aux nouveaux arrivants de progresser en français, de mieux connaître la société d’accueil et de tisser des liens avec la communauté, tout en célébrant la richesse de la francophonie.</p>',
            'links' => [
                ['label' => 'Montréal', 'url' => 'https://fondationpgl.ca/dictee-pgl/la-dictee-p-g-l-des-municipalites/'],
                ['label' => 'Longueuil', 'url' => 'https://fondationpgl.ca/la-dictee-p-g-l-des-municipalites-longueuil/'],
                ['label' => 'Saint-Hyacinthe', 'url' => 'https://fondationpgl.ca/la-dictee-p-g-l-des-municipalites-st-hyacinthe/'],
                ['label' => 'Laval', 'url' => 'https://fondationpgl.ca/dictee-pgl/la-dictee-p-g-l-des-municipalites-laval/'],
            ],
            'dark' => true,
            'imageLast' => true,
        ],
    ];
@endphp

@section('title', 'La Dictée P.G.L.')
@section('meta_description', 'La Dictée P.G.L. de la Francophonie, la Dictée P.G.L. dans les écoles et la Dictée P.G.L. des municipalités.')

@section('content')
    <x-front.banner
        title="La Dictée P.G.L."
        subtitle="La Dictée P.G.L. de la Francophonie, la Dictée P.G.L. dans les écoles et la Dictée P.G.L. des municipalités."
        :crumbs="['Programmes' => route('programs.index'), 'La Dictée P.G.L.' => null]" />

    <section class="container-tauf py-14">
        <div class="mx-auto max-w-3xl">
            <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Programme phare</span>
            <h2 class="section-title">La Dictée P.G.L. au Bénin</h2>
            <p class="mt-5 text-tauf-gray">
                Née en 1991 sous l’impulsion de la Fondation P.G.L., la Dictée P.G.L. est un projet éducatif majeur qui mobilise les jeunes, les écoles et les institutions autour de la langue française. L’ONG TAUF en est le relais au Bénin et organise la « Dictée PGL Bénin », un rendez-vous attendu de la communauté éducative.
            </p>
            <p class="mt-4 text-tauf-gray">
                L’objectif est double : améliorer la maîtrise de la langue française (orthographe, grammaire, vocabulaire, expression) et donner le goût de la lecture et de l’écriture, dans une ambiance ludique et conviviale. La dictée est aussi un outil pédagogique pour les enseignants, qui l’utilisent comme support de travail en classe.
            </p>
            <p class="mt-4 text-tauf-gray">
                Les participants progressent par niveaux, des premiers tours scolaires jusqu’à la grande finale. Chaque édition récompense les meilleurs avec des prix et des bourses scolaires, mais au-delà des récompenses, c’est la confiance en soi, l’effort et la persévérance qui sont valorisés.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('contact') }}" class="btn-primary">Participer avec mon école</a>
                <a href="{{ route('programs.index') }}" class="btn-outline-dark">Voir nos programmes</a>
            </div>
        </div>
    </section>

    @foreach ($panels as $panel)
        @php
            $textPanel = $panel['dark']
                ? 'bg-tauf-green-dark text-white'
                : 'bg-white text-tauf-ink';
            $titleColor = $panel['dark'] ? 'text-white' : 'text-tauf-ink';
            $bodyColor = $panel['dark'] ? 'text-white/80' : 'text-tauf-gray';
            $eyebrowColor = $panel['dark'] ? 'text-tauf-gold' : 'text-tauf-green';
            $pill = $panel['dark']
                ? 'border-white/60 text-white hover:bg-white hover:text-tauf-green-dark'
                : 'border-tauf-green text-tauf-green hover:bg-tauf-green hover:text-white';
        @endphp

        <section class="container-tauf pb-6 pt-8 sm:pb-8 sm:pt-10">
            <div class="grid min-h-[26rem] overflow-hidden rounded-3xl shadow-xl sm:min-h-[30rem] md:grid-cols-[1.1fr_0.9fr]">
                @if (! $panel['imageLast'])
                    <figure class="relative min-h-64 md:min-h-full">
                        <img src="{{ asset($panel['image']) }}" alt="" class="absolute inset-0 h-full w-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-tauf-ink/25 to-transparent"></div>
                    </figure>
                @endif

                <div class="flex flex-col justify-center px-8 py-10 sm:px-12 {{ $textPanel }}">
                    <p class="text-[11px] font-bold uppercase tracking-[0.3em] {{ $eyebrowColor }}">
                        {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }} / {{ str_pad((string) $loop->count, 2, '0', STR_PAD_LEFT) }}
                    </p>

                    <h2 class="mt-4 font-serif text-3xl font-bold leading-tight {{ $titleColor }} sm:text-4xl">{{ $panel['title'] }}</h2>

                    <div class="mt-5 max-w-xl space-y-3 text-sm leading-relaxed {{ $bodyColor }} sm:text-base">{!! $panel['body'] !!}</div>

                    @if (count($panel['links']) > 2)
                        <p class="mt-7 text-[11px] font-bold uppercase tracking-[0.2em] {{ $eyebrowColor }}">Choisir la municipalité</p>
                        <div class="mt-3 flex flex-wrap gap-x-6 gap-y-2">
                            @foreach ($panel['links'] as $link)
                                <a href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex items-center gap-1.5 border-b border-white/40 pb-0.5 text-sm font-semibold text-white transition hover:border-tauf-gold hover:text-tauf-gold">
                                    {{ $link['label'] }}
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14m-6-6l6 6-6 6"/></svg>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="mt-8 flex flex-wrap gap-3">
                            @foreach ($panel['links'] as $link)
                                <a href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex items-center gap-2 rounded-full border px-5 py-2.5 text-xs font-bold uppercase tracking-wider transition {{ $pill }}">
                                    {{ $link['label'] }}
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14m-6-6l6 6-6 6"/></svg>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                @if ($panel['imageLast'])
                    <figure class="relative min-h-64 md:min-h-full">
                        <img src="{{ asset($panel['image']) }}" alt="" class="absolute inset-0 h-full w-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-tauf-ink/25 to-transparent"></div>
                    </figure>
                @endif
            </div>
        </section>
    @endforeach
@endsection
