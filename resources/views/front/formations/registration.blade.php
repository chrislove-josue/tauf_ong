@extends('layouts.front')

@section('title', 'Inscription à une formation · ONG TAUF')
@section('meta_description', 'Inscrivez-vous à une formation de l’ONG TAUF au Bénin.')

@section('content')
    <x-front.banner
        title="Inscription à une formation"
        subtitle="{{ $formation->title }}"
        :crumbs="['Formations' => route('formations.index'), $formation->title => route('formations.show', $formation), 'Inscription' => null]" />

    <section class="container-tauf py-16">
        @if ($registration)
            <div class="mx-auto mb-10 max-w-3xl overflow-hidden rounded-3xl border border-tauf-green/20 bg-tauf-green-light/40">
                <div class="p-8 sm:p-10">
                    <span class="text-xs font-bold uppercase tracking-[0.25em] text-tauf-green">Confirmation</span>
                    <h2 class="mt-3 font-serif text-3xl font-bold text-tauf-green-dark sm:text-4xl">Votre inscription est enregistrée</h2>
                    <p class="mt-3 text-tauf-gray">
                        Merci <strong class="text-tauf-ink">{{ $registration['prenoms'] }} {{ $registration['name'] }}</strong> ! Votre inscription à la formation « {{ $registration['formation'] }} » a bien été reçue.
                        L’équipe de l’ONG TAUF vous contactera au {{ $registration['email'] }} pour la suite du processus.
                    </p>

                    <dl class="mt-6 grid gap-3 text-sm sm:grid-cols-2">
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Nom</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['name'] }}</dd></div>
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Prénoms</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['prenoms'] }}</dd></div>
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">E-mail</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['email'] }}</dd></div>
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Contact</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['phone'] }}</dd></div>
                        <div class="rounded-xl bg-white/70 px-4 py-3 sm:col-span-2"><dt class="text-xs text-tauf-gray">Formation</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['formation'] }}</dd></div>
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Date d’inscription</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['date'] }}</dd></div>
                    </dl>

                    <a href="{{ route('formations.registration.show', $formation) }}" class="btn-outline mt-6">Inscrire une autre personne</a>
                </div>
            </div>
        @endif

        <div class="mx-auto max-w-3xl">
            <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Inscription<span class="h-px w-8 bg-tauf-gold"></span></span>
            <h2 class="section-title">Renseignez vos informations</h2>
            <p class="mt-4 text-tauf-gray">Vous vous inscrivez à la formation « <strong class="text-tauf-ink">{{ $formation->title }}</strong> ». L’équipe vous contactera pour connaître les prochaines sessions.</p>

            <form method="POST" action="{{ route('formations.registration.store', $formation) }}" class="card mt-10 space-y-6 p-6 sm:p-8">
                @csrf

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="formation-name" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Nom <span class="text-tauf-red">*</span></label>
                        <input id="formation-name" name="name" type="text" value="{{ old('name') }}" required maxlength="100" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                        @error('name')<p class="mt-1 text-xs text-tauf-red">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="formation-prenoms" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Prénoms <span class="text-tauf-red">*</span></label>
                        <input id="formation-prenoms" name="prenoms" type="text" value="{{ old('prenoms') }}" required maxlength="150" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                        @error('prenoms')<p class="mt-1 text-xs text-tauf-red">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="formation-email" class="mb-1.5 block text-sm font-semibold text-tauf-ink">E-mail <span class="text-tauf-red">*</span></label>
                        <input id="formation-email" name="email" type="email" value="{{ old('email') }}" required maxlength="150" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                        @error('email')<p class="mt-1 text-xs text-tauf-red">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="formation-phone" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Contact <span class="text-tauf-red">*</span></label>
                        <input id="formation-phone" name="phone" type="tel" value="{{ old('phone') }}" required maxlength="30" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                        @error('phone')<p class="mt-1 text-xs text-tauf-red">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-6">
                    <button type="submit" class="btn-primary">Confirmer mon inscription</button>
                </div>
            </form>
        </div>
    </section>
@endsection
