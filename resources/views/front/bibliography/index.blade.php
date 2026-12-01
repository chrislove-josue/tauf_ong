@extends('layouts.front')

@section('title', 'Bibliographie du président · ONG TAUF')
@section('meta_description', 'Parcours, publications, ouvrages et contributions du président de l’ONG TAUF.')

@section('content')
    <x-front.banner
        title="Bibliographie du président"
        subtitle="Parcours, publications, ouvrages et contributions du président de l’ONG TAUF."
        :crumbs="['À propos' => route('about.index'), 'Bibliographie du président' => null]" />

    {{-- Présentation : photo + parcours --}}
    <section class="container-tauf py-16 sm:py-20">
        <div class="grid gap-12 lg:grid-cols-[16rem_1fr]">
            <div class="flex flex-col items-center text-center lg:items-start">
                <div class="overflow-hidden rounded-3xl bg-tauf-green-light shadow-sm ring-4 ring-tauf-gold/30">
                    <img src="{{ upload_url(tauf_setting('president_photo', 'images/placeholder.svg')) }}" alt="{{ tauf_setting('president_name', 'Président de l’ONG TAUF') }}" class="h-64 w-64 object-cover">
                </div>
                <p class="mt-5 font-display text-xl font-bold text-tauf-ink">{{ tauf_setting('president_name', 'Président de l’ONG TAUF') }}</p>
                <p class="text-sm text-tauf-gray">Président de l’ONG TAUF</p>
            </div>

            <div>
                <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Parcours</span>
                <h2 class="section-title">Le parcours du président</h2>
                <div class="prose-tauf mt-6 max-w-3xl">
                    @foreach (array_filter(explode("\n\n", tauf_setting('president_bio', ''))) as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Mot d’encouragement --}}
    <section id="mot-dencouragement" class="container-tauf scroll-mt-32 py-16 sm:py-20">
        <div class="mx-auto max-w-4xl">
            <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Mot d’encouragement</span>
            <h2 class="section-title">Un mot du président</h2>
            <div class="prose-tauf mt-6 max-w-3xl">
                @foreach (array_filter(explode("\n\n", tauf_setting('president_message', ''))) as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Publications / ouvrages --}}
    <section class="bg-tauf-cream py-16 sm:py-20">
        <div class="container-tauf">
            <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Publications</span>
            <h2 class="section-title">Ouvrages et publications</h2>
            <div class="prose-tauf mt-6 max-w-4xl">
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
                    <a href="{{ route('about.index') }}" class="btn-gold">À propos de l’ONG TAUF</a>
                    <a href="{{ route('programs.index') }}" class="btn-outline">Nos programmes</a>
                </div>
            </div>
        </div>
    </section>
@endsection