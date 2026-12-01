@extends('layouts.front')

@php
    $panels = [
        [
            'image' => 'images/dictee/francophonie.jpg',
            'title' => 'La Dictée P.G.L. de la Francophonie',
            'body' => 'Un projet rassembleur qui s’adresse aux entreprises et institutions soucieuses et engagées dans la valorisation de la langue française. Le grand public est également invité à tester ses connaissances tout en soutenant la cause.',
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
            'body' => 'Un projet éducatif majeur mis en place en 1991, La Dictée P.G.L. s’adresse aux écoles primaires et secondaires et cherche à sensibiliser les jeunes de manière ludique aux enjeux du monde qui les entoure et à améliorer l’usage et la maitrise de la langue française.',
            'links' => [
                ['label' => 'Écoles primaires et secondaires', 'url' => 'https://fondationpgl.ca/dictee-pgl/'],
            ],
            'dark' => false,
            'imageLast' => false,
        ],
        [
            'image' => 'images/dictee/municipalites.jpeg',
            'title' => 'La Dictée P.G.L. des municipalités',
            'body' => 'Une initiative porteuse destinée aux personnes adultes nouvelles arrivantes de différentes municipalités québécoises, visant à contribuer à la valorisation de la langue française et au vivre-ensemble.',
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
    <div class="bg-tauf-cream pb-4 pt-10 sm:pt-14">
        <div class="container-tauf">
            <p class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Un projet de la francophonie<span class="h-px w-8 bg-tauf-gold"></span></p>
            <p class="mt-3 max-w-2xl text-sm leading-relaxed text-tauf-gray sm:text-base">
                Trois déclinaisons d’un même élan : sensibiliser, rassembler et célébrer la langue française.
            </p>
        </div>
    </div>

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

        <section class="container-tauf pb-6 sm:pb-8">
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

                    @if ($loop->first)
                        <h1 class="mt-4 font-serif text-3xl font-bold leading-tight {{ $titleColor }} sm:text-4xl">{{ $panel['title'] }}</h1>
                    @else
                        <h2 class="mt-4 font-serif text-3xl font-bold leading-tight {{ $titleColor }} sm:text-4xl">{{ $panel['title'] }}</h2>
                    @endif

                    <p class="mt-5 max-w-xl text-sm leading-relaxed {{ $bodyColor }} sm:text-base">{{ $panel['body'] }}</p>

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
