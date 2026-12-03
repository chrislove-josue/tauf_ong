@extends('layouts.front')

@section('title', "À propos de l'ONG TAUF")

@section('content')
    <x-front.banner
        title="À propos de l'ONG TAUF"
        subtitle="Une organisation béninoise au service des sciences, des mathématiques et de l'éducation."
        :crumbs="['À propos' => null]" />

    <nav class="border-b border-gray-100 bg-white">
        <div class="container-tauf flex flex-wrap items-center justify-center gap-2 py-4">
            <a href="#presentation" class="rounded-full border border-gray-200 px-4 py-2 text-xs font-semibold text-tauf-ink transition hover:border-tauf-green hover:text-tauf-green">Présentation</a>
            <a href="#histoire" class="rounded-full border border-gray-200 px-4 py-2 text-xs font-semibold text-tauf-ink transition hover:border-tauf-green hover:text-tauf-green">Notre histoire</a>
            <a href="#mission" class="rounded-full border border-gray-200 px-4 py-2 text-xs font-semibold text-tauf-ink transition hover:border-tauf-green hover:text-tauf-green">Mission, vision, valeurs</a>
            <a href="#mot-du-president" class="rounded-full border border-gray-200 px-4 py-2 text-xs font-semibold text-tauf-ink transition hover:border-tauf-green hover:text-tauf-green">Mot du président</a>
            <a href="#conseil-administration" class="rounded-full border border-gray-200 px-4 py-2 text-xs font-semibold text-tauf-ink transition hover:border-tauf-green hover:text-tauf-green">Conseil d’administration</a>
            <a href="#coordinateurs" class="rounded-full border border-gray-200 px-4 py-2 text-xs font-semibold text-tauf-ink transition hover:border-tauf-green hover:text-tauf-green">Coordinateurs départementaux</a>
            <a href="#benevoles" class="rounded-full border border-gray-200 px-4 py-2 text-xs font-semibold text-tauf-ink transition hover:border-tauf-green hover:text-tauf-green">Bénévoles</a>
        </div>
    </nav>

    {{-- 1. Présentation --}}
    <section id="presentation" class="container-tauf scroll-mt-32 py-16 sm:py-20">
        <div class="grid gap-12 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Présentation</span>
                <div class="prose-tauf mt-4">
                    @if ($page && $page->body)
                        {!! $page->body !!}
                    @endif
                </div>
            </div>

            <aside class="space-y-4">
                <div class="rounded-2xl bg-tauf-cream p-6">
                    <h3 class="font-display text-lg font-bold text-tauf-ink">Nos valeurs</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-tauf-gray">
                        @forelse (array_filter(array_map('trim', explode("\n", tauf_setting('about_values', "Éducation\nSolidarité\nExcellence\nFrancophonie\nIntégrité")))) as $value)
                            <li class="flex items-center gap-2">
                                <span class="h-2 w-2 rounded-full bg-tauf-gold"></span>{{ $value }}
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="rounded-2xl bg-tauf-green p-6 text-white">
                    <h3 class="font-display text-lg font-bold">Nous rejoindre</h3>
                    <p class="mt-2 text-sm text-white/85">Envie de contribuer à notre mission ? Devenez bénévole ou partenaire.</p>
                    <a href="{{ route('join') }}" class="btn-gold mt-4 w-full !py-2.5 text-xs">Devenir bénévole</a>
                </div>
            </aside>
        </div>
    </section>

    {{-- 2. Notre histoire --}}
    <section id="histoire" class="scroll-mt-32 bg-tauf-cream py-16 sm:py-20">
        <div class="container-tauf">
            <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Notre histoire</span>
            <div class="prose-tauf mx-auto mt-4 max-w-3xl">
                @if ($history && $history->body)
                    {!! $history->body !!}
                @endif
            </div>
        </div>
    </section>

    {{-- 3. Mission, vision, valeurs --}}
    <section id="mission" class="container-tauf scroll-mt-32 py-16 sm:py-20">
        <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Mission, vision, valeurs</span>
        <div class="mt-4">
            @if ($mission && $mission->body)
                <div class="prose-tauf max-w-4xl">{!! $mission->body !!}</div>
            @else
                <div class="grid max-w-4xl gap-6 sm:grid-cols-2">
                    <div class="card p-6">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-tauf-green-light text-tauf-green">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
                        </div>
                        <h2 class="mt-4 font-display text-xl font-bold">Notre mission</h2>
                        <p class="mt-2 text-sm text-tauf-gray">Promouvoir les sciences et les mathématiques, l'éducation et la culture, et accompagner l'épanouissement des jeunes à travers des programmes éducatifs, scientifiques, culturels et sociaux.</p>
                    </div>
                    <div class="card p-6">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-tauf-gold/20 text-tauf-gold-dark">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg>
                        </div>
                        <h2 class="mt-4 font-display text-xl font-bold">Notre vision</h2>
                        <p class="mt-2 text-sm text-tauf-gray">{{ tauf_setting('about_vision', 'Un Bénin où chaque jeune maîtrise les sciences et les mathématiques, s’exprime avec aisance et dispose des compétences pour bâtir son avenir.') }}</p>
                    </div>
                </div>

                <div class="mt-10">
                    <h2 class="section-title mb-6">Nos valeurs</h2>
                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach (array_filter(array_map('trim', explode("\n", tauf_setting('about_values', "Éducation\nSolidarité\nExcellence\nFrancophonie\nIntégrité")))) as $i => $value)
                            <div class="flex items-center gap-3 rounded-2xl border border-gray-100 bg-white p-4 shadow-sm">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-tauf-green text-sm font-bold text-white">{{ $i + 1 }}</span>
                                <span class="font-semibold text-tauf-ink">{{ $value }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- 4. Mot du président --}}
    <section id="mot-du-president" class="container-tauf scroll-mt-32 py-16 sm:py-20">
        <div class="grid gap-12 lg:grid-cols-[14rem_1fr]">
            <div class="flex flex-col items-center text-center lg:items-start">
                <div class="relative">
                    <div class="absolute -inset-2 rounded-full bg-gradient-to-br from-tauf-gold/40 to-tauf-green/20 blur-xl"></div>
                    <div class="relative overflow-hidden rounded-full bg-tauf-green-light shadow-xl ring-4 ring-tauf-gold/60">
                        <img src="{{ upload_url(tauf_setting('president_photo', 'images/placeholder.svg')) }}" alt="{{ tauf_setting('president_name', 'Président de l’ONG TAUF') }}" class="h-48 w-48 object-cover">
                    </div>
                </div>
                <p class="mt-5 font-display text-lg font-bold text-tauf-ink">{{ tauf_setting('president_name', 'Président de l’ONG TAUF') }}</p>
                <p class="text-sm text-tauf-gray">Président de l’ONG TAUF</p>
            </div>
            <div>
                <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Mot d’encouragement</span>
                <h2 class="section-title">Un mot du président</h2>
                <div class="prose-tauf mt-6 max-w-3xl">
                    @foreach (array_filter(explode("\n\n", tauf_setting('president_message', ''))) as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
            </div>
        </div>
    </section>


    {{-- 6. Organisation & gouvernance --}}
    <section id="organisation" class="scroll-mt-32 bg-tauf-cream py-16 sm:py-20">
        <div class="container-tauf">
            <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Organisation & gouvernance</span>
            <h2 class="section-title">Les femmes et les hommes de l’ONG TAUF</h2>
            <p class="mt-2 max-w-2xl text-sm text-tauf-gray">Le conseil d’administration, les coordinateurs départementaux, les bénévoles et l’équipe qui font vivre nos actions au quotidien.</p>

            <div class="mt-10 space-y-14">
                <div id="conseil-administration" class="scroll-mt-32">
                    <div class="flex flex-wrap items-end justify-between gap-3">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-[0.2em] text-tauf-green">Gouvernance</span>
                            <h3 class="mt-2 font-display text-2xl font-bold text-tauf-ink">Conseil d’administration</h3>
                        </div>
                        <span class="rounded-full bg-white px-4 py-1.5 text-xs font-semibold text-tauf-green">{{ $council->count() }} membre(s)</span>
                    </div>

                    @if ($council->isNotEmpty())
                        @php($leader = $council->first())
                        <div class="mt-8 flex flex-col items-center">
                            <div class="w-full max-w-xs">
                                <x-front.person-card :member="$leader" featured />
                            </div>
                            @if ($council->count() > 1)
                                <div class="h-10 w-px bg-tauf-gold" aria-hidden="true"></div>
                                <div class="w-full max-w-5xl rounded-t-2xl border border-b-0 border-tauf-gold/50 px-4 pt-8 sm:px-8">
                                    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                                        @foreach ($council->slice(1) as $member)
                                            <div class="relative">
                                                <span class="absolute -top-8 left-1/2 h-8 w-px bg-tauf-gold/50" aria-hidden="true"></span>
                                                <x-front.person-card :member="$member" />
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @else
                        <p class="mt-6 rounded-2xl bg-white p-8 text-center text-tauf-gray">La composition du conseil d’administration sera prochainement publiée.</p>
                    @endif
                </div>

                <div id="coordinateurs" class="scroll-mt-32">
                    <div class="flex flex-wrap items-end justify-between gap-3">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-[0.2em] text-tauf-green">Engagement</span>
                            <h3 class="mt-2 font-display text-2xl font-bold text-tauf-ink">Coordinateurs départementaux</h3>
                            <p class="mt-2 max-w-2xl text-sm text-tauf-gray">Nos référents bénévoles dans le Donga, l’Atacora, le Borgou et l’Alibori.</p>
                        </div>
                        <span class="rounded-full bg-white px-4 py-1.5 text-xs font-semibold text-tauf-green">{{ $coordinators->count() }} coordinateur(s)</span>
                    </div>

                    @if ($coordinators->isNotEmpty())
                        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                            @foreach ($coordinators as $member)
                                <x-front.person-card :member="$member" />
                            @endforeach
                        </div>
                    @else
                        <p class="mt-6 rounded-2xl bg-white p-8 text-center text-tauf-gray">Les coordinateurs départementaux seront prochainement publiés.</p>
                    @endif
                </div>

                <div id="benevoles" class="scroll-mt-32">
                    <div class="flex flex-wrap items-end justify-between gap-3">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-[0.2em] text-tauf-green">Engagement</span>
                            <h3 class="mt-2 font-display text-2xl font-bold text-tauf-ink">Nos bénévoles</h3>
                            <p class="mt-2 max-w-2xl text-sm text-tauf-gray">Ils donnent de leur temps pour accompagner les élèves, les écoles et nos événements.</p>
                        </div>
                        <span class="rounded-full bg-white px-4 py-1.5 text-xs font-semibold text-tauf-green">{{ $volunteers->count() + $coordinators->count() }} bénévole(s)</span>
                    </div>

                    @php
                        $volunteersWithPhoto = $volunteers->filter(fn ($member) => filled($member->photo))->values();
                        $volunteersWithoutPhoto = $volunteers->reject(fn ($member) => filled($member->photo))->values();
                    @endphp

                    @if ($volunteersWithPhoto->isNotEmpty())
                        <div class="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
                            @foreach ($volunteersWithPhoto as $member)
                                <x-front.person-card :member="$member" />
                            @endforeach
                        </div>
                    @endif

                    @if ($volunteersWithoutPhoto->isNotEmpty())
                        <p class="mt-8 text-xs font-bold uppercase tracking-[0.2em] text-tauf-green">Nos bénévoles</p>
                        <ul class="mt-4 grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($volunteersWithoutPhoto as $member)
                                <li class="flex items-center justify-between gap-3 rounded-xl border border-gray-100 bg-white px-4 py-3">
                                    <span class="min-w-0">
                                        <span class="block truncate text-sm font-semibold text-tauf-ink">{{ $member->name }}</span>
                                        @if ($member->role)
                                            <span class="block truncate text-xs text-tauf-green">{{ $member->role }}</span>
                                        @endif
                                    </span>
                                    <span class="h-2 w-2 shrink-0 rounded-full bg-tauf-gold" aria-hidden="true"></span>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    @if ($volunteers->isEmpty() && $coordinators->isEmpty())
                        <p class="mt-6 rounded-2xl bg-white p-8 text-center text-tauf-gray">La liste de nos bénévoles sera prochainement publiée.</p>
                    @endif
                </div>

                @if ($others->isNotEmpty())
                    <div>
                        <span class="text-xs font-bold uppercase tracking-[0.2em] text-tauf-green">Équipe</span>
                        <h3 class="mt-2 font-display text-2xl font-bold text-tauf-ink">Équipe opérationnelle</h3>
                        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                            @foreach ($others as $member)
                                <x-front.person-card :member="$member" />
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <section class="bg-tauf-green-dark py-14 text-center text-white">
        <div class="container-tauf">
            <div class="mx-auto max-w-2xl">
                <h2 class="font-display text-3xl font-extrabold">Envie de nous rejoindre ?</h2>
                <p class="mx-auto mt-4 max-w-2xl text-white/85">Votre énergie et vos compétences sont précieuses pour faire vivre nos programmes.</p>
                <div class="mt-8 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('join') }}" class="btn-gold">Devenir bénévole</a>
                    <a href="{{ route('pages.show', ['page' => 'nous-soutenir']) }}" class="btn-outline">Faire un don</a>
                </div>
            </div>
        </div>
    </section>
@endsection