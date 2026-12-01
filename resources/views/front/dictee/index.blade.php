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
        ],
        [
            'image' => 'images/dictee/dictee-pgl.jpg',
            'title' => 'La Dictée P.G.L.',
            'body' => 'Un projet éducatif majeur mis en place en 1991, La Dictée P.G.L. s’adresse aux écoles primaires et secondaires et cherche à sensibiliser les jeunes de manière ludique aux enjeux du monde qui les entoure et à améliorer l’usage et la maitrise de la langue française.',
            'links' => [
                ['label' => 'Écoles primaires et secondaires', 'url' => 'https://fondationpgl.ca/dictee-pgl/'],
            ],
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
        ],
    ];
@endphp

@section('title', 'La Dictée P.G.L.')
@section('meta_description', 'La Dictée P.G.L. de la Francophonie, la Dictée P.G.L. dans les écoles et la Dictée P.G.L. des municipalités.')

@section('content')
    @foreach ($panels as $panel)
        <section class="group relative isolate flex min-h-[32rem] items-center overflow-hidden bg-tauf-ink lg:min-h-[700px]">
            <img src="{{ asset($panel['image']) }}" alt="" class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105">
            <div class="absolute inset-0 bg-gradient-to-r from-tauf-ink/85 via-tauf-ink/50 to-transparent"></div>

            <div class="container-tauf relative z-10 py-16">
                <div class="max-w-2xl text-white">
                    @if ($loop->first)
                        <h1 class="font-serif text-4xl font-bold leading-tight sm:text-5xl">{{ $panel['title'] }}</h1>
                    @else
                        <h2 class="font-serif text-4xl font-bold leading-tight sm:text-5xl">{{ $panel['title'] }}</h2>
                    @endif

                    <p class="mt-6 text-lg leading-relaxed text-white/90">{{ $panel['body'] }}</p>

                    @if (count($panel['links']) > 2)
                        <p class="mt-8 text-sm font-semibold uppercase tracking-[0.2em] text-tauf-gold">Choisir la municipalité</p>
                    @endif

                    <div class="mt-5 flex flex-wrap gap-3">
                        @foreach ($panel['links'] as $link)
                            <a href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full bg-white px-6 py-3 text-sm font-semibold text-tauf-green transition hover:bg-tauf-gold hover:text-tauf-ink">
                                {{ $link['label'] }}
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14m-6-6l6 6-6 6"/></svg>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endforeach
@endsection
