@extends('layouts.front')

@section('title', 'Formations · ONG TAUF')
@section('meta_description', 'Découvrez les formations proposées par l’ONG TAUF au Bénin.')

@section('content')
    <x-front.banner
        title="Formations"
        subtitle="Renforcez vos compétences grâce aux formations proposées par l’ONG TAUF."
        :crumbs="['Formations' => null]" />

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
