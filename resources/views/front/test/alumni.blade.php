@extends('layouts.front')

@section('title', 'Anciens lauréats du Test TAUF · ONG TAUF')
@section('meta_description', 'Inscrivez-vous au réseau des anciens lauréats du Test TAUF de l’ONG TAUF au Bénin.')

@section('content')
    <x-front.banner
        title="Anciens lauréats du Test TAUF"
        subtitle="Rejoignez le réseau des anciens participants distingués et restez informé des activités de l’ONG TAUF."
        :crumbs="['Test TAUF' => route('test.show'), 'Anciens lauréats' => null]" />

    <section class="container-tauf py-16">
        @if ($registration)
            <div class="mx-auto mb-10 max-w-3xl overflow-hidden rounded-3xl border border-tauf-green/20 bg-tauf-green-light/40 p-8 sm:p-10">
                <span class="text-xs font-bold uppercase tracking-[0.25em] text-tauf-green">Confirmation</span>
                <h2 class="mt-3 font-serif text-3xl font-bold text-tauf-green-dark sm:text-4xl">Votre inscription est enregistrée</h2>
                <p class="mt-3 text-tauf-gray">
                    Merci <strong class="text-tauf-ink">{{ $registration['prenoms'] }} {{ $registration['name'] }}</strong> !
                    Vos informations ont bien été ajoutées au réseau des anciens lauréats du Test TAUF.
                </p>
                @if ($registration['email_sent'] ?? true)
                    <p class="mt-2 text-sm font-semibold text-tauf-green">Un e-mail de confirmation a été envoyé à {{ $registration['email'] }}.</p>
                            <p class="mt-2 text-sm text-tauf-gray">Si vous ne le trouvez pas dans votre boîte de réception, pensez à vérifier vos spams/courriers indésirables.</p>
                @else
                    <p class="mt-2 text-sm text-tauf-red">L’e-mail de confirmation n’a pas pu être envoyé. Votre inscription est néanmoins enregistrée.</p>
                @endif
                <dl class="mt-6 grid gap-3 text-sm sm:grid-cols-2">
                    <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Nom complet</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['prenoms'] }} {{ $registration['name'] }}</dd></div>
                    <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Année du Test TAUF</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['test_year'] }}</dd></div>
                    <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Département</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['departement'] }}</dd></div>
                    <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Commune</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['commune'] }}</dd></div>
                    <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Classe suivie</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['level'] }}</dd></div>
                    @if ($registration['achievement'] ?? false)<div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Distinction obtenue</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['achievement'] }}</dd></div>@endif
                    @if ($registration['current_activity'] ?? false)<div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Activité actuelle</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['current_activity'] }}</dd></div>@endif
                </dl>
                <a href="{{ route('test.alumni', ['new' => 1]) }}" class="btn-outline mt-6 bg-tauf-green">Inscrire une autre personne</a>
            </div>
        @endif

        <div class="mx-auto max-w-3xl">
            <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Inscription au réseau</span>
            <h2 class="section-title">Renseignez votre parcours</h2>
            <p class="mt-4 text-tauf-gray">Ce formulaire est réservé aux personnes ayant déjà participé au Test TAUF et obtenu une distinction.</p>

            <form method="POST" action="{{ route('test.alumni.store') }}" class="card mt-10 space-y-6 p-6 sm:p-8">
                @csrf
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="alumni-name" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Nom <span class="text-tauf-red">*</span></label>
                        <input id="alumni-name" name="name" type="text" value="{{ old('name') }}" required maxlength="100" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                        @error('name')<p class="mt-1 text-xs text-tauf-red">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="alumni-prenoms" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Prénoms <span class="text-tauf-red">*</span></label>
                        <input id="alumni-prenoms" name="prenoms" type="text" value="{{ old('prenoms') }}" required maxlength="150" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                        @error('prenoms')<p class="mt-1 text-xs text-tauf-red">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="alumni-departement" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Département <span class="text-tauf-red">*</span></label>
                        <select id="alumni-departement" name="departement" required class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                            <option value="">Choisir un département</option>
                            @foreach (config('registration.departments') as $department)<option value="{{ $department }}" @selected(old('departement') === $department)>{{ $department }}</option>@endforeach
                        </select>
                        @error('departement')<p class="mt-1 text-xs text-tauf-red">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="alumni-commune" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Commune <span class="text-tauf-red">*</span></label>
                        <input id="alumni-commune" name="commune" type="text" value="{{ old('commune') }}" required maxlength="150" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                        @error('commune')<p class="mt-1 text-xs text-tauf-red">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="alumni-school" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Établissement fréquenté</label>
                        <input id="alumni-school" name="school" type="text" value="{{ old('school') }}" maxlength="150" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                    </div>
                    <div>
                        <label for="alumni-level" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Classe suivie au Test TAUF <span class="text-tauf-red">*</span></label>
                        <select id="alumni-level" name="level" required class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                            <option value="">Choisir une classe</option>
                            @foreach (config('test_tauf.levels') as $level)<option value="{{ $level }}" @selected(old('level') === $level)>{{ $level }}</option>@endforeach
                        </select>
                        @error('level')<p class="mt-1 text-xs text-tauf-red">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="alumni-year" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Année du Test TAUF <span class="text-tauf-red">*</span></label>
                        <input id="alumni-year" name="test_year" type="number" value="{{ old('test_year') }}" required min="2000" max="{{ now()->year }}" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                        @error('test_year')<p class="mt-1 text-xs text-tauf-red">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="alumni-achievement" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Distinction obtenue</label>
                        <input id="alumni-achievement" name="achievement" type="text" value="{{ old('achievement') }}" maxlength="150" placeholder="Ex. Lauréat départemental" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                    </div>
                    <div>
                        <label for="alumni-activity" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Activité ou parcours actuel</label>
                        <input id="alumni-activity" name="current_activity" type="text" value="{{ old('current_activity') }}" maxlength="150" placeholder="Ex. Élève en classe de seconde" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                    </div>
                    <div>
                        <label for="alumni-email" class="mb-1.5 block text-sm font-semibold text-tauf-ink">E-mail <span class="text-tauf-red">*</span></label>
                        <input id="alumni-email" name="email" type="email" value="{{ old('email') }}" required maxlength="150" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                        @error('email')<p class="mt-1 text-xs text-tauf-red">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="alumni-phone" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Téléphone <span class="text-tauf-red">*</span></label>
                        <input id="alumni-phone" name="phone" type="tel" value="{{ old('phone') }}" required maxlength="30" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                        @error('phone')<p class="mt-1 text-xs text-tauf-red">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-4 border-t border-gray-100 pt-6">
                    <button type="submit" class="btn-primary">Rejoindre le réseau</button>
                    <span class="text-xs text-tauf-gray">Aucun frais d’inscription. Vos informations sont utilisées pour les activités du réseau TAUF.</span>
                </div>
            </form>
        </div>
    </section>
@endsection
