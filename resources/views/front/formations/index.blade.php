@extends('layouts.front')

@section('title', 'Formations · ONG TAUF')
@section('meta_description', 'Découvrez les formations proposées par l’ONG TAUF au Bénin.')

@section('content')
    <x-front.banner
        title="Formations"
        subtitle="Renforcez vos compétences grâce aux formations proposées par l’ONG TAUF."
        :crumbs="['Formations' => null]" />

    <section class="bg-tauf-cream py-16">
        <div class="container-tauf">
            <div class="mx-auto max-w-3xl text-center">
                <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Notre offre</span>
                <h2 class="section-title">Des formations pour apprendre, entreprendre et s’engager</h2>
                <p class="mt-5 text-tauf-gray">
                    L’ONG TAUF propose des formations pratiques, ancrées dans la réalité béninoise, pour accompagner les jeunes, les entrepreneurs, les porteurs de projets et les acteurs associatifs. Elles visent à renforcer les compétences nécessaires pour monter des projets viables, développer des activités et structurer des organisations durables.
                </p>
                <p class="mt-4 text-tauf-gray">
                    Ces formations s’inscrivent dans la mission plus large de l’ONG TAUF : promouvoir les sciences et les mathématiques, l’éducation et l’esprit d’initiative, et donner à chacun les moyens de transformer ses idées en réalisations concrètes.
                </p>
            </div>
            <div class="mt-10 grid gap-4 sm:grid-cols-3">
                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-tauf-green-light text-tauf-green">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <h3 class="mt-4 font-display text-lg font-bold text-tauf-ink">Public concerné</h3>
                    <p class="mt-2 text-sm text-tauf-gray">Jeunes, étudiants, entrepreneurs, porteurs de projets et responsables associatifs, de tous niveaux.</p>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-tauf-green-light text-tauf-green">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                    </div>
                    <h3 class="mt-4 font-display text-lg font-bold text-tauf-ink">Modalités</h3>
                    <p class="mt-2 text-sm text-tauf-gray">Formations en présentiel, en petits groupes, alternant apports, ateliers et mises en situation.</p>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-tauf-green-light text-tauf-green">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    </div>
                    <h3 class="mt-4 font-display text-lg font-bold text-tauf-ink">Résultats</h3>
                    <p class="mt-2 text-sm text-tauf-gray">Des compétences opérationnelles, une attestation de participation et un accompagnement pour la suite.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="container-tauf py-16">
        @forelse ($formations as $formation)
            <article class="card mb-6 overflow-hidden">
                <div class="grid gap-6 p-6 sm:grid-cols-[12rem_1fr]">
                    <div class="overflow-hidden rounded-2xl bg-tauf-green-light">
                        <img src="{{ upload_url($formation->cover) }}" alt="{{ $formation->title }}" class="h-40 w-full object-cover sm:h-full">
                    </div>
                    <div>
                        @if ($formation->subtitle)
                            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-tauf-green">{{ $formation->subtitle }}</p>
                        @endif
                        <h2 class="mt-2 font-display text-2xl font-bold text-tauf-ink">
                            <a href="{{ route('formations.show', $formation) }}" class="hover:text-tauf-green">{{ $formation->title }}</a>
                        </h2>
                        <p class="mt-3 text-sm leading-relaxed text-tauf-gray">
                            {{ $formation->excerpt ?: Str::limit(strip_tags($formation->body), 180) }}
                        </p>
                        <a href="{{ route('formations.show', $formation) }}" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-tauf-green hover:text-tauf-green-dark">
                            En savoir plus <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </div>
            </article>
        @empty
            <p class="rounded-2xl bg-tauf-cream p-8 text-center text-tauf-gray">Aucune formation publiée pour le moment.</p>
        @endforelse
    </section>
@endsection
