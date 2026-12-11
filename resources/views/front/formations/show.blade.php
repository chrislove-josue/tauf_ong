@extends('layouts.front')

@section('title', $formation->title)
@section('meta_description', $formation->meta_description ?: $formation->excerpt ?: $formation->title)

@section('content')
    <x-front.banner
        :title="$formation->title"
        :subtitle="$formation->subtitle"
        :image="$formation->cover"
        :crumbs="['Formations' => route('formations.index'), $formation->title => null]" />

    <section class="container-tauf py-16">
        <div class="mb-6 text-sm text-tauf-gray">
            <x-front.views :count="$formation->views" />
        </div>
        <div class="grid gap-12 lg:grid-cols-3">
            <div class="lg:col-span-2">
                @if ($formation->cover)
                    <img src="{{ upload_url($formation->cover) }}" alt="{{ $formation->title }}" class="mb-8 w-full rounded-3xl object-cover">
                @endif
                <div class="prose-tauf">{!! $formation->body ?: '<p>'.e($formation->excerpt).'</p>' !!}</div>

                <div class="mt-8">
                    <x-front.share :title="$formation->title" />
                </div>
            </div>

            <aside class="space-y-4">
                <div class="rounded-2xl bg-tauf-green p-6 text-white">
                    <h3 class="font-display text-lg font-bold">S’inscrire</h3>
                    <p class="mt-2 text-sm text-white/85">Intéressé(e) par cette formation ? Inscrivez-vous en quelques instants.</p>
                    <a href="#inscription" class="btn-gold mt-4 w-full !py-2.5 text-xs">S’inscrire à cette formation</a>
                </div>
                @if ($others->isNotEmpty())
                    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                        <h3 class="font-display text-lg font-bold text-tauf-ink">Autres formations</h3>
                        <ul class="mt-4 space-y-3">
                            @foreach ($others as $other)
                                <li>
                                    <a href="{{ route('formations.show', $other) }}" class="flex items-center gap-3 text-sm text-tauf-gray hover:text-tauf-green">
                                        <img src="{{ upload_url($other->cover) }}" alt="" class="h-12 w-12 rounded-lg object-cover">
                                        <span class="font-medium">{{ $other->title }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </aside>
        </div>
    </section>

    <section id="inscription" class="scroll-mt-32 border-t border-gray-100 bg-tauf-cream py-16">
        <div class="container-tauf">
            @if ($registration)
                <div class="mx-auto mb-10 max-w-3xl overflow-hidden rounded-3xl border border-tauf-green/20 bg-white">
                    <div class="p-8 sm:p-10">
                        <span class="text-xs font-bold uppercase tracking-[0.25em] text-tauf-green">Confirmation</span>
                        <h2 class="mt-3 font-serif text-3xl font-bold text-tauf-green-dark sm:text-4xl">Votre inscription est enregistrée</h2>
                        <p class="mt-3 text-tauf-gray">
                            Merci <strong class="text-tauf-ink">{{ $registration['prenoms'] }} {{ $registration['name'] }}</strong> ! Votre inscription à la formation « {{ $registration['formation'] }} » a bien été reçue.
                            L’équipe de l’ONG TAUF vous contactera au {{ $registration['email'] }} pour la suite du processus.
                        </p>

                        @if ($registration['email_sent'] ?? true)
                            <p class="mt-2 text-sm font-semibold text-tauf-green">Un e-mail de confirmation a été envoyé à {{ $registration['email'] }}.</p>
                            <p class="mt-2 text-sm text-tauf-gray">Si vous ne le trouvez pas dans votre boîte de réception, pensez à vérifier vos spams/courriers indésirables.</p>
                        @else
                            <p class="mt-2 text-sm text-tauf-red">L’e-mail de confirmation n’a pas pu être envoyé. Votre inscription est bien enregistrée ; l’équipe TAUF vous contactera.</p>
                        @endif

                        <dl class="mt-6 grid gap-3 text-sm sm:grid-cols-2">
                            <div class="rounded-xl bg-tauf-cream px-4 py-3"><dt class="text-xs text-tauf-gray">Nom</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['name'] }}</dd></div>
                            <div class="rounded-xl bg-tauf-cream px-4 py-3"><dt class="text-xs text-tauf-gray">Prénoms</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['prenoms'] }}</dd></div>
                            <div class="rounded-xl bg-tauf-cream px-4 py-3"><dt class="text-xs text-tauf-gray">E-mail</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['email'] }}</dd></div>
                            <div class="rounded-xl bg-tauf-cream px-4 py-3"><dt class="text-xs text-tauf-gray">Contact</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['phone'] }}</dd></div>
                            <div class="rounded-xl bg-tauf-cream px-4 py-3 sm:col-span-2"><dt class="text-xs text-tauf-gray">Formation</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['formation'] }}</dd></div>
                            <div class="rounded-xl bg-tauf-cream px-4 py-3"><dt class="text-xs text-tauf-gray">Date d’inscription</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['date'] }}</dd></div>
                            <div class="rounded-xl bg-tauf-cream px-4 py-3"><dt class="text-xs text-tauf-gray">Frais d’inscription</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['amount'] ?? config('registration.fee_label') }}</dd></div>
                            <div class="rounded-xl bg-tauf-cream px-4 py-3"><dt class="text-xs text-tauf-gray">Moyen de paiement</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['payment_method'] ?? '—' }}</dd></div>
                            <div class="rounded-xl bg-tauf-cream px-4 py-3"><dt class="text-xs text-tauf-gray">Référence de paiement</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['payment_reference'] ?? '—' }}</dd></div>
                            @if ($registration['payment_proof'] ?? false)
                                <div class="rounded-xl bg-tauf-cream px-4 py-3"><dt class="text-xs text-tauf-gray">Justificatif</dt><dd class="mt-0.5 font-semibold text-tauf-ink">Capture ou reçu joint</dd></div>
                            @endif
                            <div class="rounded-xl bg-tauf-cream px-4 py-3"><dt class="text-xs text-tauf-gray">Paiement</dt><dd class="mt-0.5 font-semibold text-tauf-ink">{{ $registration['payment_status'] ?? 'En attente' }}</dd></div>
                        </dl>

                        <p class="mt-5 text-sm text-tauf-gray">Votre paiement est en attente de vérification par l’équipe TAUF. Vous serez contacté(e) dès validation de l’inscription.</p>

                        <a href="{{ route('formations.show', $formation) }}?new=1#inscription" class="btn-outline mt-6 bg-tauf-green">Inscrire une autre personne</a>
                    </div>
                </div>
            @endif

            <div class="mx-auto max-w-3xl">
                <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Inscription<span class="h-px w-8 bg-tauf-gold"></span></span>
                <h2 class="section-title">Inscription à une formation</h2>
                <p class="mt-4 text-tauf-gray">Vous vous inscrivez à la formation « <strong class="text-tauf-ink">{{ $formation->title }}</strong> ». L’équipe vous contactera pour connaître les prochaines sessions.</p>

                <form method="POST" action="{{ route('formations.registration.store', $formation) }}" enctype="multipart/form-data" class="card mt-10 space-y-6 p-6 sm:p-8">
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

                    <x-front.payment-fields :amount="config('registration.fee_label')" />

                    <div class="border-t border-gray-100 pt-6">
                        <button type="submit" class="btn-primary">Confirmer mon inscription</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
