@extends('layouts.front')

@php
    $fallbackCovers = [
        'dictee-pgl-benin' => 'images/programs/dictee.svg',
        'eveil-a-la-lecture' => 'images/programs/lecture.svg',
        'concours-idees-entrepreneuriales' => 'images/programs/entrepreneuriat.svg',
        'bibliotheques-solidaires' => 'images/programs/bibliotheques.svg',
    ];
    $heroImage = $programs->first()?->cover ? upload_url($programs->first()->cover) : asset('images/programs/dictee.svg');
@endphp

@section('title', 'Nos programmes')
@section('meta_description', "Découvrez les programmes de l'ONG TAUF au Bénin : Dictée PGL, éveil à la lecture, concours d'idées entrepreneuriales et bibliothèques solidaires.")

@section('content')
    {{-- Bandeau d'introduction --}}
    <section class="relative isolate flex min-h-[22rem] items-end overflow-hidden bg-tauf-green-dark sm:min-h-[28rem]">
        <img src="{{ $heroImage }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-25">
        <div class="absolute inset-0 bg-gradient-to-r from-tauf-ink/90 via-tauf-green-dark/80 to-tauf-green-dark/40"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-tauf-ink/60 via-transparent to-transparent"></div>
        <div class="container-tauf relative z-10 py-14 sm:py-20">
            <p class="mb-3 text-xs font-semibold uppercase tracking-[0.25em] text-tauf-gold">ONG TAUF · Bénin</p>
            <h1 class="max-w-3xl font-serif text-4xl font-bold leading-tight text-white sm:text-5xl lg:text-6xl">Nos programmes</h1>
            <p class="mt-5 max-w-2xl text-base leading-relaxed text-white/85 sm:text-lg">
                Des projets éducatifs, culturels et sociaux qui sensibilisent les jeunes à la valorisation de la langue française, à la solidarité et au partage.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('dictee') }}" class="inline-flex items-center gap-2 rounded-full bg-tauf-gold px-6 py-3 text-sm font-semibold text-tauf-ink transition hover:bg-white">
                    Découvrir la Dictée P.G.L.
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14m-6-6l6 6-6 6"/></svg>
                </a>
                <a href="#programmes" class="inline-flex items-center gap-2 rounded-full border border-white/50 px-6 py-3 text-sm font-semibold text-white transition hover:border-tauf-gold hover:text-tauf-gold">
                    Voir tous les programmes
                </a>
            </div>
        </div>
    </section>

    {{-- Liste des programmes --}}
    <div id="programmes">
    @forelse ($programs as $program)
        @php
            $hasCover = filled($program->cover) && ! str_starts_with($program->cover, 'images/placeholder');
            $cover = $hasCover
                ? upload_url($program->cover)
                : asset($fallbackCovers[$program->slug] ?? 'images/placeholder.svg');
            $isEven = $loop->iteration % 2 === 0;
        @endphp
        <section class="group relative isolate overflow-hidden bg-tauf-ink reveal">
            <img src="{{ $cover }}" alt="{{ $program->title }}" class="absolute inset-0 h-full w-full object-cover opacity-65 transition duration-700 group-hover:scale-[1.03]">
            <div class="absolute inset-0 {{ $isEven ? 'bg-gradient-to-l from-tauf-ink/95 via-tauf-ink/75 to-tauf-ink/20' : 'bg-gradient-to-r from-tauf-ink/95 via-tauf-ink/75 to-tauf-ink/20' }}"></div>
            <div class="container-tauf relative z-10 flex min-h-[24rem] items-center py-16 sm:min-h-[30rem]">
                <div class="max-w-2xl text-white {{ $isEven ? 'ml-auto text-right' : '' }}">
                    <p class="text-xs font-semibold uppercase tracking-[0.25em] text-tauf-gold">
                        Programme {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                    </p>
                    @if ($program->subtitle)
                        <p class="mt-5 text-sm font-semibold uppercase tracking-[0.18em] text-white/70">{{ $program->subtitle }}</p>
                    @endif
                    <h2 class="mt-2 font-serif text-3xl font-bold leading-tight sm:text-4xl lg:text-5xl">{{ $program->title }}</h2>
                    <p class="mt-5 text-base leading-relaxed text-white/85 sm:text-lg {{ $isEven ? 'ml-auto' : '' }}">
                        {{ $program->excerpt ?: Str::limit(strip_tags($program->body ?? ''), 180) }}
                    </p>
                    <a href="{{ program_url($program) }}" class="mt-8 inline-flex items-center gap-2 rounded-full border border-white/70 px-6 py-3 text-sm font-semibold text-white transition hover:border-tauf-gold hover:bg-tauf-gold hover:text-tauf-ink {{ $isEven ? 'flex-row-reverse' : '' }}">
                        <span>Découvrir le programme</span>
                        <svg class="h-4 w-4 {{ $isEven ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14m-6-6l6 6-6 6"/></svg>
                    </a>
                </div>
            </div>
        </section>
    @empty
        <section class="container-tauf py-20">
            <p class="rounded-2xl bg-tauf-cream p-8 text-center text-tauf-gray">Aucun programme publié pour le moment.</p>
        </section>
    @endforelse
    </div>

    {{-- Appel à l'engagement --}}
    <section class="bg-tauf-cream py-16 sm:py-20">
        <div class="container-tauf grid items-center gap-10 md:grid-cols-2">
            <div class="reveal">
                <p class="eyebrow">Impliquez-vous</p>
                <h2 class="font-serif text-3xl font-bold leading-tight text-tauf-ink sm:text-4xl">Ensemble, faisons rayonner la langue française au Bénin</h2>
                <p class="mt-5 leading-relaxed text-tauf-gray">
                    Rejoignez nos équipes ou soutenez nos actions éducatives, culturelles et sociales auprès des jeunes et des écoles partenaires.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('join') }}" class="btn-primary">Nous rejoindre</a>
                    <a href="{{ route('pages.show', ['page' => 'nous-soutenir']) }}" class="btn-outline-dark">Soutenir l'ONG</a>
                </div>
            </div>
            <div class="reveal relative min-h-72 overflow-hidden rounded-3xl bg-tauf-green-light shadow-soft">
                <img src="{{ $heroImage }}" alt="Programmes de l'ONG TAUF" class="absolute inset-0 h-full w-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-tauf-green-dark/30 to-transparent"></div>
            </div>
        </div>
    </section>
@endsection
