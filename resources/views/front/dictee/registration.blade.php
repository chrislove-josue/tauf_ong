@extends('layouts.front')

@section('title', 'Inscription à la Dictée P.G.L. · ONG TAUF')
@section('meta_description', 'Inscrivez un élève de CM1 ou CM2 à la Dictée P.G.L. Bénin organisée par l’ONG TAUF.')

@section('content')
    <x-front.banner
        title="Inscription à la Dictée P.G.L."
        subtitle="Réservée aux élèves de CM1 et CM2. Frais d’inscription : {{ config('registration.fee_label') }}."
        :crumbs="['Programmes' => route('programs.index'), 'Dictée P.G.L.' => route('dictee'), 'Inscription' => null]" />

    <section class="container-tauf py-16">
        @if ($registration)
            <div class="mx-auto mb-10 max-w-3xl overflow-hidden rounded-3xl border border-tauf-green/20 bg-tauf-green-light/40">
                <div class="p-8 sm:p-10">
                    <span class="text-xs font-bold uppercase tracking-[0.25em] text-tauf-green">Confirmation</span>
                    <h2 class="mt-3 font-serif text-3xl font-bold text-tauf-green-dark sm:text-4xl">Votre inscription est enregistrée</h2>
                    <p class="mt-3 text-tauf-gray">
                        Merci ! L’inscription de <strong class="text-tauf-ink">{{ $registration['prenoms'] }} {{ $registration['name'] }}</strong> à la Dictée P.G.L. a bien été reçue.
                        L’équipe de l’ONG TAUF vous contactera au {{ $registration['email'] }} pour la suite du processus.
                    </p>

                    <dl class="mt-6 grid gap-3 text-sm sm:grid-cols-2">
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Nom</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['name'] }}</dd></div>
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Prénoms</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['prenoms'] }}</dd></div>
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Département</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['departement'] }}</dd></div>
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Commune</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['commune'] }}</dd></div>
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Établissement</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['school'] }}</dd></div>
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Classe</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['level'] }}</dd></div>
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">E-mail</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['email'] }}</dd></div>
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Contact du parent</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['phone'] }}</dd></div>
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Frais d’inscription</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ config('registration.fee_label') }}</dd></div>
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Date d’inscription</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['date'] }}</dd></div>
                    </dl>

                    <a href="{{ route('dictee.registration.show', ['new' => 1]) }}" class="btn-outline mt-6">Inscrire un autre élève</a>
                </div>
            </div>
        @endif

        <div class="mx-auto max-w-3xl">
            <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Inscription<span class="h-px w-8 bg-tauf-gold"></span></span>
            <h2 class="section-title">Renseignez les informations de l’élève</h2>
            <p class="mt-4 text-tauf-gray">{{ config('dictee.intro') }}</p>

            <form method="POST" action="{{ route('dictee.registration.store') }}" class="card mt-10 space-y-6 p-6 sm:p-8">
                @csrf

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="dictee-name" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Nom <span class="text-tauf-red">*</span></label>
                        <input id="dictee-name" name="name" type="text" value="{{ old('name') }}" required maxlength="100" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                        @error('name')<p class="mt-1 text-xs text-tauf-red">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="dictee-prenoms" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Prénoms <span class="text-tauf-red">*</span></label>
                        <input id="dictee-prenoms" name="prenoms" type="text" value="{{ old('prenoms') }}" required maxlength="150" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                        @error('prenoms')<p class="mt-1 text-xs text-tauf-red">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="dictee-departement" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Département <span class="text-tauf-red">*</span></label>
                        <select id="dictee-departement" name="departement" required class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                            <option value="">Choisir un département</option>
                            @foreach (config('registration.departments') as $department)
                                <option value="{{ $department }}" @selected(old('departement') === $department)>{{ $department }}</option>
                            @endforeach
                        </select>
                        @error('departement')<p class="mt-1 text-xs text-tauf-red">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="dictee-commune" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Commune <span class="text-tauf-red">*</span></label>
                        <input id="dictee-commune" name="commune" type="text" value="{{ old('commune') }}" required maxlength="150" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                        @error('commune')<p class="mt-1 text-xs text-tauf-red">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="dictee-school" class="mb-1.5 block text-sm font-semibold text-tauf-ink">École <span class="text-tauf-red">*</span></label>
                        <input id="dictee-school" name="school" type="text" value="{{ old('school') }}" required maxlength="150" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                        @error('school')<p class="mt-1 text-xs text-tauf-red">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="dictee-level" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Classe <span class="text-tauf-red">*</span></label>
                        <select id="dictee-level" name="level" required class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                            <option value="">Choisir une classe</option>
                            @foreach (config('dictee.levels') as $level)
                                <option value="{{ $level }}" @selected(old('level') === $level)>{{ $level }}</option>
                            @endforeach
                        </select>
                        @error('level')<p class="mt-1 text-xs text-tauf-red">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="dictee-email" class="mb-1.5 block text-sm font-semibold text-tauf-ink">E-mail <span class="text-tauf-red">*</span></label>
                        <input id="dictee-email" name="email" type="email" value="{{ old('email') }}" required maxlength="150" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                        @error('email')<p class="mt-1 text-xs text-tauf-red">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="dictee-phone" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Contact du parent <span class="text-tauf-red">*</span></label>
                        <input id="dictee-phone" name="phone" type="tel" value="{{ old('phone') }}" required maxlength="30" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                        @error('phone')<p class="mt-1 text-xs text-tauf-red">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-4 border-t border-gray-100 pt-6">
                    <button type="submit" class="btn-primary">Confirmer mon inscription</button>
                    <span class="text-sm font-semibold text-tauf-green">Frais : {{ config('registration.fee_label') }}</span>
                </div>
            </form>
        </div>
    </section>
@endsection
