@extends('layouts.front')

@section('title', 'Inscription au Test TAUF · ONG TAUF')
@section('meta_description', 'Inscrivez-vous au Test TAUF de l’ONG TAUF au Bénin : évaluation en présentiel des connaissances en sciences et mathématiques, du primaire à l’université.')

@section('content')
    <x-front.banner
        title="Inscription au Test TAUF"
        subtitle="Le Test TAUF se déroule en présentiel. Renseignez vos informations pour vous inscrire."
        :crumbs="['Test TAUF' => null]" />

    <section class="container-tauf py-16">
        @if ($registration)
            <div class="mx-auto mb-10 max-w-3xl overflow-hidden rounded-3xl border border-tauf-green/20 bg-tauf-green-light/40">
                <div class="p-8 sm:p-10">
                    <span class="text-xs font-bold uppercase tracking-[0.25em] text-tauf-green">Confirmation</span>
                    <h2 class="mt-3 font-serif text-3xl font-bold text-tauf-green-dark sm:text-4xl">Votre inscription est enregistrée</h2>
                    <p class="mt-3 text-tauf-gray">
                        Merci <strong class="text-tauf-ink">{{ $registration['name'] }}</strong> ! Votre inscription au Test TAUF a bien été reçue.
                        L’équipe de l’ONG TAUF vous contactera au {{ $registration['email'] }} pour la suite du processus.
                    </p>

                    <dl class="mt-6 grid gap-3 text-sm sm:grid-cols-2">
                        <div class="rounded-xl bg-white/70 px-4 py-3">
                            <dt class="text-xs text-tauf-gray">Nom</dt>
                            <dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['name'] }}</dd>
                        </div>
                        <div class="rounded-xl bg-white/70 px-4 py-3">
                            <dt class="text-xs text-tauf-gray">E-mail</dt>
                            <dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['email'] }}</dd>
                        </div>
                        @if ($registration['phone'])
                            <div class="rounded-xl bg-white/70 px-4 py-3">
                                <dt class="text-xs text-tauf-gray">Téléphone</dt>
                                <dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['phone'] }}</dd>
                            </div>
                        @endif
                        @if ($registration['school'])
                            <div class="rounded-xl bg-white/70 px-4 py-3">
                                <dt class="text-xs text-tauf-gray">Établissement</dt>
                                <dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['school'] }}</dd>
                            </div>
                        @endif
                        @if ($registration['level'])
                            <div class="rounded-xl bg-white/70 px-4 py-3">
                                <dt class="text-xs text-tauf-gray">Niveau</dt>
                                <dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['level'] }}</dd>
                            </div>
                        @endif
                        <div class="rounded-xl bg-white/70 px-4 py-3">
                            <dt class="text-xs text-tauf-gray">Date d’inscription</dt>
                            <dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['date'] }}</dd>
                        </div>
                    </dl>

                    <p class="mt-5 text-sm text-tauf-gray">Aucune épreuve ne se déroule en ligne : le Test TAUF est organisé en présentiel.</p>
                    <a href="{{ route('test.show', ['new' => 1]) }}" class="btn-outline mt-6">Inscrire une autre personne</a>
                </div>
            </div>
        @endif

        <div class="mx-auto max-w-3xl">
            <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Inscription<span class="h-px w-8 bg-tauf-gold"></span></span>
            <h2 class="section-title">Renseignez vos informations</h2>
            <p class="mt-4 text-tauf-gray">{{ config('test_tauf.intro') }}</p>

            <form method="POST" action="{{ route('test.store') }}" class="card mt-10 space-y-6 p-6 sm:p-8">
                @csrf

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="test-name" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Nom <span class="text-tauf-red">*</span></label>
                        <input id="test-name" name="name" type="text" value="{{ old('name') }}" required maxlength="100" autocomplete="name"
                               class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                        @error('name')<p class="mt-1 text-xs text-tauf-red">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="test-email" class="mb-1.5 block text-sm font-semibold text-tauf-ink">E-mail <span class="text-tauf-red">*</span></label>
                        <input id="test-email" name="email" type="email" value="{{ old('email') }}" required maxlength="150" autocomplete="email"
                               class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                        @error('email')<p class="mt-1 text-xs text-tauf-red">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="test-phone" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Téléphone</label>
                        <input id="test-phone" name="phone" type="tel" value="{{ old('phone') }}" maxlength="30" autocomplete="tel"
                               class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                        @error('phone')<p class="mt-1 text-xs text-tauf-red">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="test-level" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Niveau</label>
                        <select id="test-level" name="level"
                                class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                            <option value="">Choisir un niveau</option>
                            @foreach (config('test_tauf.levels') as $level)
                                <option value="{{ $level }}" @selected(old('level') === $level)>{{ $level }}</option>
                            @endforeach
                        </select>
                        @error('level')<p class="mt-1 text-xs text-tauf-red">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="test-school" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Établissement</label>
                        <input id="test-school" name="school" type="text" value="{{ old('school') }}" maxlength="150" autocomplete="organization"
                               class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                        @error('school')<p class="mt-1 text-xs text-tauf-red">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-4 border-t border-gray-100 pt-6">
                    <button type="submit" class="btn-primary">Confirmer mon inscription</button>
                    <span class="text-xs text-tauf-gray">Vos informations sont utilisées uniquement pour l’organisation du Test TAUF.</span>
                </div>
            </form>
        </div>
    </section>
@endsection
