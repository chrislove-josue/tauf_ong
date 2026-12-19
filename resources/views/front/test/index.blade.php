@extends('layouts.front')

@section('title', 'Inscription au Test TAUF · ONG TAUF')
@section('meta_description', 'Inscrivez-vous au Test TAUF de l’ONG TAUF au Bénin : évaluation en présentiel des connaissances en sciences et mathématiques, du CM1 à la 3e. Frais : 1 200 F.')

@section('content')
    <x-front.banner
        title="Inscription au Test TAUF"
        subtitle="Évaluation en présentiel organisée par l’ONG TAUF. Inscrivez-vous en quelques instants ; l’équipe vous contacte pour la suite."
        :crumbs="['Test TAUF' => null]" />

    <section class="bg-tauf-cream py-16">
        <div class="container-tauf">
            <div class="mx-auto max-w-3xl">
                <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Présentation</span>
                <h2 class="section-title">Qu’est-ce que le Test TAUF ?</h2>
                <p class="mt-5 text-tauf-gray">
                    Le Test TAUF est une évaluation en présentiel organisée par l’ONG TAUF, dans le cadre de sa mission de promotion des sciences et des mathématiques. Il s’adresse aux élèves du CM1 à la 3e et permet de mesurer leur niveau, de valoriser leurs acquis et de les orienter dans leur parcours.
                </p>
                <p class="mt-4 text-tauf-gray">
                    Conçu comme un outil d’accompagnement et de valorisation, il met l’accent sur le raisonnement, la logique et la maîtrise des savoirs scientifiques et mathématiques, dans un esprit exigeant mais bienveillant. Les résultats aident chaque participant à mieux se situer, et aident les enseignants et les familles à accompagner la progression.
                </p>

                <h3 class="mt-8 font-display text-xl font-bold text-tauf-ink">Objectifs</h3>
                <ul class="mt-4 space-y-2 text-tauf-gray">
                    <li class="flex items-start gap-3"><span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-tauf-green"></span>Mesurer le niveau de maîtrise en mathématiques, sciences et raisonnement.</li>
                    <li class="flex items-start gap-3"><span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-tauf-green"></span>Valoriser les acquis et encourager l’excellence scientifique.</li>
                    <li class="flex items-start gap-3"><span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-tauf-green"></span>Orienter et accompagner les élèves et les jeunes dans leur parcours.</li>
                    <li class="flex items-start gap-3"><span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-tauf-green"></span>Promouvoir l’intérêt pour les sciences et les mathématiques au Bénin.</li>
                </ul>

                <h3 class="mt-8 font-display text-xl font-bold text-tauf-ink">Domaines évalués</h3>
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach (['Mathématiques', 'Sciences', 'Logique et raisonnement', 'Compréhension et expression'] as $domain)
                        <span class="rounded-full bg-white px-4 py-2 text-sm font-semibold text-tauf-green shadow-sm">{{ $domain }}</span>
                    @endforeach
                </div>

                <h3 class="mt-8 font-display text-xl font-bold text-tauf-ink">Comment ça se passe ?</h3>
                <ol class="mt-4 space-y-3 text-tauf-gray">
                    <li class="flex gap-3"><span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-tauf-green text-xs font-bold text-white">1</span><span>Inscription en ligne via le formulaire ci-dessous.</span></li>
                    <li class="flex gap-3"><span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-tauf-green text-xs font-bold text-white">2</span><span>Confirmation par l’équipe de l’ONG TAUF et communication du lieu et de la date.</span></li>
                    <li class="flex gap-3"><span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-tauf-green text-xs font-bold text-white">3</span><span>Passage de l’épreuve en présentiel, sous supervision.</span></li>
                    <li class="flex gap-3"><span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-tauf-green text-xs font-bold text-white">4</span><span>Communication des résultats et accompagnement pour la suite.</span></li>
                </ol>

                <h3 class="mt-8 font-display text-xl font-bold text-tauf-ink">Niveaux concernés</h3>
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach (config('test_tauf.levels') as $level)
                        <span class="rounded-full border border-tauf-green/30 bg-white px-4 py-2 text-sm font-semibold text-tauf-ink">{{ $level }}</span>
                    @endforeach
                </div>

                <p class="mt-6 text-sm text-tauf-gray">
                    Aucune épreuve ne se déroule en ligne : le Test TAUF est organisé en présentiel. Les frais d’inscription sont de {{ config('registration.fee_label') }} ; l’équipe vous contacte pour la suite du processus.
                </p>
                <a href="{{ route('test.alumni') }}" class="btn-outline-dark mt-6 bg-white shadow-sm">Je suis déjà lauréat(e) du Test TAUF</a>
            </div>
        </div>
    </section>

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

                    @if ($registration['email_sent'] ?? true)
                        <p class="mt-2 text-sm font-semibold text-tauf-green">Un e-mail de confirmation a été envoyé à {{ $registration['email'] }}.</p>
                            <p class="mt-2 text-sm text-tauf-gray">Si vous ne le trouvez pas dans votre boîte de réception, pensez à vérifier vos spams/courriers indésirables.</p>
                    @else
                        <p class="mt-2 text-sm text-tauf-red">L’e-mail de confirmation n’a pas pu être envoyé. Votre inscription est bien enregistrée ; l’équipe TAUF vous contactera.</p>
                    @endif

                    <dl class="mt-6 grid gap-3 text-sm sm:grid-cols-2">
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Nom</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['name'] }}</dd></div>
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Prénoms</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['prenoms'] }}</dd></div>
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Département</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['departement'] }}</dd></div>
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Commune</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['commune'] }}</dd></div>
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Établissement</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['school'] }}</dd></div>
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Classe</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['level'] }}</dd></div>
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">E-mail</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['email'] }}</dd></div>
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Contact du parent</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['phone'] }}</dd></div>
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Frais d’inscription</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['amount'] ?? config('registration.fee_label') }}</dd></div>
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Moyen de paiement</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['payment_method'] ?? '—' }}</dd></div>
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Référence de paiement</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['payment_reference'] ?? '—' }}</dd></div>
                        @if ($registration['payment_proof'] ?? false)
                            <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Justificatif</dt><dd class="mt-0.5 font-semibold text-tauf-ink">Capture ou reçu joint</dd></div>
                        @endif
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Statut d'inscription</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['payment_status'] ?? 'En attente' }}</dd></div>
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Date d’inscription</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['date'] }}</dd></div>
                    </dl>

                    <p class="mt-5 text-sm text-tauf-gray">Votre inscription est en attente de vérification par l'équipe TAUF. Vous serez contacté(e) dès validation.</p>

                    <p class="mt-5 text-sm text-tauf-gray">Aucune épreuve ne se déroule en ligne : le Test TAUF est organisé en présentiel.</p>
                    <a href="{{ route('test.show', ['new' => 1]) }}" class="btn-outline mt-6 bg-tauf-green">Inscrire une autre personne</a>
                </div>
            </div>
        @endif

        <div class="mx-auto max-w-3xl">
            <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Inscription<span class="h-px w-8 bg-tauf-gold"></span></span>
            <h2 class="section-title">Renseignez vos informations</h2>
            <p class="mt-4 text-tauf-gray">{{ config('test_tauf.intro') }}</p>

            <form method="POST" action="{{ route('test.store') }}" enctype="multipart/form-data" class="card mt-10 space-y-6 p-6 sm:p-8">
                @csrf

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="test-name" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Nom <span class="text-tauf-red">*</span></label>
                        <input id="test-name" name="name" type="text" value="{{ old('name') }}" required maxlength="100" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                        @error('name')<p class="mt-1 text-xs text-tauf-red">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="test-prenoms" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Prénoms <span class="text-tauf-red">*</span></label>
                        <input id="test-prenoms" name="prenoms" type="text" value="{{ old('prenoms') }}" required maxlength="150" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                        @error('prenoms')<p class="mt-1 text-xs text-tauf-red">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="test-departement" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Département <span class="text-tauf-red">*</span></label>
                        <select id="test-departement" name="departement" required class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                            <option value="">Choisir un département</option>
                            @foreach (config('registration.departments') as $department)
                                <option value="{{ $department }}" @selected(old('departement') === $department)>{{ $department }}</option>
                            @endforeach
                        </select>
                        @error('departement')<p class="mt-1 text-xs text-tauf-red">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="test-commune" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Commune <span class="text-tauf-red">*</span></label>
                        <input id="test-commune" name="commune" type="text" value="{{ old('commune') }}" required maxlength="150" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                        @error('commune')<p class="mt-1 text-xs text-tauf-red">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="test-school" class="mb-1.5 block text-sm font-semibold text-tauf-ink">École <span class="text-tauf-red">*</span></label>
                        <input id="test-school" name="school" type="text" value="{{ old('school') }}" required maxlength="150" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                        @error('school')<p class="mt-1 text-xs text-tauf-red">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="test-level" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Classe <span class="text-tauf-red">*</span></label>
                        <select id="test-level" name="level" required class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                            <option value="">Choisir une classe</option>
                            @foreach (config('test_tauf.levels') as $level)
                                <option value="{{ $level }}" @selected(old('level') === $level)>{{ $level }}</option>
                            @endforeach
                        </select>
                        @error('level')<p class="mt-1 text-xs text-tauf-red">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="test-email" class="mb-1.5 block text-sm font-semibold text-tauf-ink">E-mail <span class="text-tauf-red">*</span></label>
                        <input id="test-email" name="email" type="email" value="{{ old('email') }}" required maxlength="150" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                        @error('email')<p class="mt-1 text-xs text-tauf-red">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="test-phone" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Contact du parent <span class="text-tauf-red">*</span></label>
                        <input id="test-phone" name="phone" type="tel" value="{{ old('phone') }}" required maxlength="30" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                        @error('phone')<p class="mt-1 text-xs text-tauf-red">{{ $message }}</p>@enderror
                    </div>
                </div>

                <x-front.payment-fields :amount="config('registration.fee_label')" />

                <div class="flex flex-wrap items-center gap-4 border-t border-gray-100 pt-6">
                    <button type="submit" class="btn-primary">Confirmer mon inscription</button>
                    <span class="text-sm font-semibold text-tauf-green">Frais : {{ config('registration.fee_label') }}</span>
                    <span class="text-xs text-tauf-gray">Vos informations sont utilisées uniquement pour l’organisation du Test TAUF.</span>
                </div>
            </form>
        </div>
    </section>
@endsection
