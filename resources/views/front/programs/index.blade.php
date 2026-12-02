@extends('layouts.front')

@php
    $fallbackCovers = [
        'dictee-pgl-benin' => 'images/programs/dictee.svg',
        'eveil-a-la-lecture' => 'images/programs/lecture.svg',
        'concours-idees-entrepreneuriales' => 'images/programs/entrepreneuriat.svg',
        'bibliotheques-solidaires' => 'images/programs/bibliotheques.svg',
    ];
@endphp

@section('title', 'Projets de la Dictée P.G.L.')
@section('meta_description', 'Découvrez les programmes de l’ONG TAUF au Bénin : Dictée PGL, éveil à la lecture, concours d’idées entrepreneuriales et bibliothèques solidaires.')

@section('content')
    {{-- Bandeau d'introduction --}}
    <section class="relative isolate flex min-h-[22rem] items-end overflow-hidden bg-tauf-green-dark sm:min-h-[26rem]">
        <img src="{{ asset('images/placeholder.svg') }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-30">
        <div class="absolute inset-0 bg-gradient-to-t from-tauf-ink/85 via-tauf-ink/40 to-transparent"></div>
        <div class="container-tauf relative z-10 py-14 sm:py-20">
            <p class="mb-3 text-xs font-semibold uppercase tracking-[0.25em] text-tauf-gold">ONG TAUF · Bénin</p>
            <h1 class="max-w-3xl font-serif text-4xl font-bold leading-tight text-white sm:text-5xl lg:text-6xl">La Dictée P.G.L. et nos programmes</h1>
            <p class="mt-5 max-w-2xl text-base leading-relaxed text-white/80 sm:text-lg">
                Des projets rassembleurs et inclusifs au Bénin, qui sensibilisent les jeunes à la valorisation de la langue française, à la solidarité et au partage.
            </p>
            <a href="{{ route('dictee') }}" class="mt-6 inline-flex items-center gap-2 rounded-full border border-white/70 px-6 py-3 text-sm font-semibold text-white transition hover:border-tauf-gold hover:bg-tauf-gold hover:text-tauf-ink">
                Page dédiée à la Dictée P.G.L.
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14m-6-6l6 6-6 6"/></svg>
            </a>
        </div>
    </section>

    {{-- Une grande bannière par programme, dans la lignée de la page « Projets de la Dictée P.G.L. » --}}
    @forelse ($programs as $program)
        @php
            $hasCover = filled($program->cover) && ! str_starts_with($program->cover, 'images/placeholder');
            $cover = $hasCover
                ? upload_url($program->cover)
                : asset($fallbackCovers[$program->slug] ?? 'images/placeholder.svg');
        @endphp
        <section class="group relative isolate overflow-hidden bg-tauf-ink reveal">
            <img src="{{ $cover }}" alt="{{ $program->title }}" class="absolute inset-0 h-full w-full object-cover opacity-70 transition duration-700 group-hover:scale-105">
            <div class="absolute inset-0 bg-gradient-to-r from-tauf-ink via-tauf-ink/75 to-tauf-ink/10"></div>
            <div class="container-tauf relative z-10 flex min-h-[26rem] items-center py-16 sm:min-h-[32rem]">
                <div class="max-w-2xl text-white">
                    <p class="text-xs font-semibold uppercase tracking-[0.25em] text-tauf-gold">
                        {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }} / {{ str_pad((string) $loop->count, 2, '0', STR_PAD_LEFT) }}
                    </p>
                    @if ($program->subtitle)
                        <p class="mt-6 text-sm font-semibold uppercase tracking-[0.2em] text-white/70">{{ $program->subtitle }}</p>
                    @endif
                    <h2 class="mt-2 font-serif text-3xl font-bold leading-tight sm:text-4xl lg:text-5xl">{{ $program->title }}</h2>
                    <p class="mt-5 text-base leading-relaxed text-white/85 sm:text-lg">
                        {{ $program->excerpt ?: Str::limit(strip_tags($program->body), 180) }}
                    </p>
                    <a href="{{ program_url($program) }}" class="mt-8 inline-flex items-center gap-2 rounded-full border border-white/70 px-6 py-3 text-sm font-semibold text-white transition hover:border-tauf-gold hover:bg-tauf-gold hover:text-tauf-ink">
                        Découvrir
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14m-6-6l6 6-6 6"/></svg>
                    </a>
                </div>
            </div>
        </section>
    @empty
        <section class="container-tauf py-20">
            <p class="rounded-2xl bg-tauf-cream p-8 text-center text-tauf-gray">Aucun programme publié pour le moment.</p>
        </section>
    @endforelse

    {{-- Appel à l'engagement, comme sur le site de référence --}}
    <section class="bg-tauf-cream py-16 sm:py-20">
        <div class="container-tauf grid items-center gap-10 md:grid-cols-2">
            <div>
                <p class="eyebrow">Impliquez-vous</p>
                <h2 class="font-serif text-3xl font-bold leading-tight text-tauf-ink sm:text-4xl">Ensemble, faisons rayonner la langue française au Bénin</h2>
                <p class="mt-5 leading-relaxed text-tauf-gray">
                    Rejoignez nos équipes ou soutenez nos actions éducatives, culturelles et sociales auprès des jeunes et des écoles partenaires.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('pages.show', ['page' => 'nous-rejoindre']) }}" class="btn-primary">Nous rejoindre</a>
                    <a href="{{ route('pages.show', ['page' => 'nous-soutenir']) }}" class="btn-outline-dark">Soutenir l'ONG</a>
                </div>
            </div>
            <div class="relative min-h-72 overflow-hidden rounded-3xl bg-tauf-green-light">
                <img src="{{ asset('images/placeholder.svg') }}" alt="Engagement de l'ONG TAUF" class="absolute inset-0 h-full w-full object-cover">
            </div>
        </div>
    </section>
@endsection
