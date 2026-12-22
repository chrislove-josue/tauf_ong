@extends('layouts.front')

@section('title', 'Bibliographie de ' . tauf_setting('president_name', 'Narcisse SAMBIENI'))
@section('meta_description', tauf_setting('president_name', 'Narcisse SAMBIENI') . ' — parcours, publications, ouvrages et contributions du président de l’ONG TAUF.')

@section('content')
    <x-front.banner
        title="{{ 'Bibliographie de ' . tauf_setting('president_name', 'Narcisse SAMBIENI') }}"
        subtitle="{{ 'Parcours, publications, ouvrages et contributions de ' . tauf_setting('president_name', 'Narcisse SAMBIENI') . ', président de l’ONG TAUF.' }}"
        :crumbs="['À propos' => route('pages.show', ['page' => 'a-propos']), 'Bibliographie' => null]" />

    {{-- Présentation : photo + parcours --}}
    <section class="container-tauf py-16 sm:py-20">
        <div class="grid gap-12 lg:grid-cols-[18rem_1fr] lg:gap-16">
            <div class="flex flex-col items-center text-center lg:items-start">
                <div class="relative">
                    <div class="absolute -inset-2 rounded-[2rem] bg-gradient-to-br from-tauf-gold/40 to-tauf-green/20 blur-xl"></div>
                    <div class="relative overflow-hidden rounded-[2rem] bg-tauf-green-light shadow-xl ring-4 ring-tauf-gold/60">
                        <img src="{{ upload_url(tauf_setting('president_photo', 'images/placeholder.svg')) }}"
                             alt="{{ tauf_setting('president_name', 'Président de l’ONG TAUF') }}"
                             class="h-72 object-cover">
                    </div>
                </div>
                <div class="mt-6 text-center lg:text-left">
                    <p class="font-display text-2xl font-bold text-tauf-ink">{{ tauf_setting('president_name', 'Président de l’ONG TAUF') }}</p>
                    <p class="mt-1 text-sm font-semibold uppercase tracking-[0.2em] text-tauf-green">Fondateur, Président du conseil d’administration</p>
                    @if (tauf_setting('president_email'))
                        <a href="mailto:{{ tauf_setting('president_email') }}" class="mt-2 inline-block break-all text-sm font-medium text-tauf-ink transition hover:text-tauf-green">{{ tauf_setting('president_email') }}</a>
                    @endif
                    <div class="mt-5 flex flex-wrap justify-center gap-2 lg:justify-start">
                        <a href="{{ route('pages.show', ['page' => 'a-propos']) }}#mot-du-president" class="inline-flex items-center gap-1.5 rounded-full border border-tauf-green/30 bg-tauf-green-light px-4 py-2 text-xs font-semibold text-tauf-green transition hover:bg-tauf-green hover:text-white">
                            Mot d’encouragement
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14m-6-6l6 6-6 6"/></svg>
                        </a>
                        <a href="{{ route('pages.show', ['page' => 'a-propos']) }}" class="inline-flex items-center gap-1.5 rounded-full border border-gray-200 px-4 py-2 text-xs font-semibold text-tauf-ink transition hover:border-tauf-green hover:text-tauf-green">
                            À propos
                        </a>
                    </div>
                </div>
            </div>

            <div>
                <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Parcours</span>
                <h2 class="section-title">Le parcours du président</h2>
                <div class="prose-tauf mt-6 max-w-3xl">
                    @foreach (array_filter(preg_split('/\R{2,}/u', (string) tauf_setting('president_bio', ''))) as $paragraph)
                        <p @class(['text-lg font-semibold text-tauf-ink' => $loop->first, 'mt-3' => ! $loop->first])>{{ trim($paragraph) }}</p>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Publications / ouvrages --}}
    <section class="bg-tauf-cream py-16 sm:py-20">
        <div class="container-tauf">
            <div class="mx-auto max-w-3xl text-center">
                <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Publications</span>
                <h2 class="section-title">Ouvrages et publications</h2>
                <p class="mt-4 text-tauf-gray">Découvrez les publications, ouvrages et contributions du président de l’ONG TAUF en faveur de la langue française, de la lecture et de l’entrepreneuriat jeunesse.</p>
            </div>
            <div class="prose-tauf mx-auto mt-10 max-w-4xl rounded-3xl bg-white p-8 shadow-sm sm:p-10">
                @if ($page && $page->body)
                    {!! $page->body !!}
                @endif
            </div>
        </div>
    </section>

    <section class="bg-tauf-green-dark py-14 text-center text-white">
        <div class="container-tauf">
            <div class="mx-auto max-w-2xl">
                <h2 class="font-display text-3xl font-extrabold">Envie d’en savoir plus ?</h2>
                <p class="mx-auto mt-4 max-w-2xl text-white/85">Découvrez les programmes et les actions de l’ONG TAUF.</p>
                <div class="mt-8 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('pages.show', ['page' => 'a-propos']) }}" class="btn-gold">À propos de l’ONG TAUF</a>
                    <a href="{{ route('programs.index') }}" class="btn-outline">Nos programmes</a>
                </div>
            </div>
        </div>
    </section>
@endsection