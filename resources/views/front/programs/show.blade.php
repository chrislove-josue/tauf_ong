@extends('layouts.front')

@section('title', $program->title)
@section('meta_description', $program->meta_description ?: $program->excerpt ?: $program->title)
@section('og_image', upload_url($program->cover))

@section('content')
    <x-front.banner
        :title="$program->title"
        :subtitle="$program->subtitle"
        :image="$program->cover ?: 'images/programs/dictee.svg'"
        :crumbs="['Programmes' => route('programs.index'), $program->title => null]" />

    <section class="container-tauf py-16">
        <div class="grid gap-12 lg:grid-cols-3">
            <div class="lg:col-span-2 reveal">
                <div class="mb-6 flex flex-wrap items-center gap-4 text-sm text-tauf-gray">
                    <x-front.views :count="$program->views" />
                    <span class="inline-flex items-center gap-2 rounded-full bg-tauf-cream px-3 py-1 text-xs font-semibold text-tauf-green">
                        <span class="h-1.5 w-1.5 rounded-full bg-tauf-gold"></span>
                        Programme ONG TAUF
                    </span>
                </div>

                @if ($program->cover)
                    <img src="{{ upload_url($program->cover) }}" alt="{{ $program->title }}" class="mb-8 w-full rounded-3xl object-cover shadow-soft">
                @endif

                <div class="prose-tauf">
                    {!! $program->body ?: '<p class="text-lg leading-relaxed text-tauf-gray">'.e($program->excerpt ?: "Description de ce programme à venir.").'</p>' !!}
                </div>

                <div class="mt-10 border-t border-gray-100 pt-6">
                    <x-front.share :title="$program->title" />
                </div>
            </div>

            <aside class="space-y-5 reveal">
                <div class="rounded-2xl bg-tauf-green p-6 text-white shadow-soft">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-tauf-gold">Participer</p>
                    <h3 class="mt-2 font-display text-xl font-bold">Rejoindre ce programme</h3>
                    <p class="mt-3 text-sm leading-relaxed text-white/85">Intéressé(e) par ce programme ? Contactez-nous pour en savoir plus, participer ou devenir partenaire.</p>
                    <a href="{{ route('contact') }}" class="btn-gold mt-5 w-full !py-2.5 text-xs">Nous contacter</a>
                </div>

                @if ($others->isNotEmpty())
                    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                        <h3 class="font-display text-lg font-bold text-tauf-ink">Autres programmes</h3>
                        <ul class="mt-4 space-y-4">
                            @foreach ($others as $other)
                                <li>
                                    <a href="{{ program_url($other) }}" class="group flex items-center gap-3">
                                        <img src="{{ upload_url($other->cover) }}" alt="" class="h-14 w-14 flex-shrink-0 rounded-xl object-cover bg-tauf-cream">
                                        <span class="text-sm font-medium text-tauf-gray transition group-hover:text-tauf-green">{{ $other->title }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                        <a href="{{ route('programs.index') }}" class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-tauf-green hover:text-tauf-green-light">
                            Tous les programmes
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14m-6-6l6 6-6 6"/></svg>
                        </a>
                    </div>
                @endif
            </aside>
        </div>
    </section>
@endsection
