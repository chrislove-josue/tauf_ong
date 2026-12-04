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

    <div id="programmes" class="bg-white pt-8 sm:pt-12">
        @forelse ($programs as $program)
            @php
                $hasCover = filled($program->cover) && ! str_starts_with($program->cover, 'images/placeholder');
                $cover = $hasCover
                    ? upload_url($program->cover)
                    : asset($fallbackCovers[$program->slug] ?? 'images/placeholder.svg');
                $number = str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT);
                $imageLeft = $loop->iteration % 2 === 0;
            @endphp

            @if ($loop->first)
                {{-- Programme phare : grande bannière immersive --}}
                <section class="group relative isolate overflow-hidden bg-tauf-ink reveal">
                    <img src="{{ $cover }}" alt="{{ $program->title }}" class="absolute inset-0 h-full w-full object-cover opacity-60 transition duration-700 group-hover:scale-[1.02]">
                    <div class="absolute inset-0 bg-gradient-to-r from-tauf-ink/95 via-tauf-ink/70 to-tauf-ink/20"></div>
                    <div class="container-tauf relative z-10 flex min-h-[26rem] items-end py-16 sm:min-h-[34rem] sm:py-20">
                        <div class="max-w-2xl text-white">
                            <div class="flex items-center gap-4">
                                <span class="text-xs font-semibold uppercase tracking-[0.25em] text-tauf-gold">Programme phare</span>
                                <span class="h-px w-10 bg-tauf-gold/60"></span>
                                <span class="text-xs font-semibold tracking-[0.2em] text-white/60">{{ $number }} / {{ str_pad((string) $loop->count, 2, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            @if ($program->subtitle)
                                <p class="mt-5 text-sm font-semibold uppercase tracking-[0.18em] text-white/70">{{ $program->subtitle }}</p>
                            @endif
                            <h2 class="mt-2 font-serif text-3xl font-bold leading-tight sm:text-4xl lg:text-5xl">{{ $program->title }}</h2>
                            <p class="mt-5 max-w-xl text-base leading-relaxed text-white/85 sm:text-lg">
                                {{ $program->excerpt ?: Str::limit(strip_tags($program->body ?? ''), 200) }}
                            </p>
                            <a href="{{ program_url($program) }}" class="mt-8 inline-flex items-center gap-2 rounded-full bg-tauf-gold px-7 py-3.5 text-sm font-semibold text-tauf-ink transition hover:bg-white">
                                <span>Découvrir ce programme</span>
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14m-6-6l6 6-6 6"/></svg>
                            </a>
                        </div>
                    </div>
                </section>

                @if (! $loop->last)
                    {{-- Transition vers la suite --}}
                    <div class="border-b border-gray-100 bg-white">
                        <div class="container-tauf flex items-center gap-4 py-8">
                            <span class="h-px flex-1 bg-gray-200"></span>
                            <p class="text-xs font-semibold uppercase tracking-[0.25em] text-tauf-gray">Nos autres programmes</p>
                            <span class="h-px flex-1 bg-gray-200"></span>
                        </div>
                    </div>
                @endif
            @else
                {{-- Programmes suivants : enchaînement éditorial alterné --}}
                <section class="reveal {{ $imageLeft ? 'bg-tauf-cream/60' : 'bg-white' }}">
                    <div class="container-tauf py-10 sm:py-14">
                        <div class="grid items-center gap-8 lg:grid-cols-2 lg:gap-14">
                            <a href="{{ program_url($program) }}" class="group/img relative block overflow-hidden rounded-3xl bg-tauf-green-light shadow-soft {{ $imageLeft ? 'lg:order-1' : 'lg:order-2' }}">
                                <div class="aspect-[4/3]">
                                    <img src="{{ $cover }}" alt="{{ $program->title }}" class="h-full w-full object-cover transition duration-700 group-hover/img:scale-[1.03]">
                                </div>
                                <div class="absolute left-5 top-5">
                                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-white/95 font-serif text-sm font-bold text-tauf-green shadow-sm">{{ $number }}</span>
                                </div>
                            </a>

                            <div class="{{ $imageLeft ? 'lg:order-2' : 'lg:order-1' }}">
                                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-tauf-gold">Programme {{ $number }}</p>
                                @if ($program->subtitle)
                                    <p class="mt-3 text-sm font-medium text-tauf-gray">{{ $program->subtitle }}</p>
                                @endif
                                <h2 class="mt-2 font-serif text-3xl font-bold leading-tight text-tauf-ink sm:text-4xl">{{ $program->title }}</h2>
                                <p class="mt-5 text-base leading-relaxed text-tauf-gray">
                                    {{ $program->excerpt ?: Str::limit(strip_tags($program->body ?? ''), 220) }}
                                </p>
                                <a href="{{ program_url($program) }}" class="mt-7 inline-flex items-center gap-2 text-sm font-semibold text-tauf-green transition hover:text-tauf-green-light">
                                    <span>Découvrir le programme</span>
                                    <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14m-6-6l6 6-6 6"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </section>
            @endif
        @empty
            <section class="container-tauf py-20">
                <p class="rounded-2xl bg-tauf-cream p-8 text-center text-tauf-gray">Aucun programme publié pour le moment.</p>
            </section>
        @endforelse
    </div>

    {{-- Appel à l'engagement --}}
    <section class="bg-tauf-green-dark py-16 sm:py-20">
        <div class="container-tauf grid items-center gap-10 md:grid-cols-2">
            <div class="reveal">
                <p class="eyebrow !text-tauf-gold">Impliquez-vous</p>
                <h2 class="font-serif text-3xl font-bold leading-tight text-white sm:text-4xl">Ensemble, faisons rayonner la langue française au Bénin</h2>
                <p class="mt-5 leading-relaxed text-white/80">
                    Rejoignez nos équipes ou soutenez nos actions éducatives, culturelles et sociales auprès des jeunes et des écoles partenaires.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('join') }}" class="btn-gold">Nous rejoindre</a>
                    <a href="{{ route('pages.show', ['page' => 'nous-soutenir']) }}" class="inline-flex items-center justify-center rounded-full border border-white/40 px-8 py-3.5 text-sm font-semibold text-white transition hover:border-tauf-gold hover:text-tauf-gold">Soutenir l'ONG</a>
                </div>
            </div>
            <div class="reveal relative min-h-72 overflow-hidden rounded-3xl bg-tauf-green-light shadow-soft">
                <img src="{{ $heroImage }}" alt="Programmes de l'ONG TAUF" class="absolute inset-0 h-full w-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-tauf-green-dark/40 to-transparent"></div>
            </div>
        </div>
    </section>
@endsection
