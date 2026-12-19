@extends('layouts.admin')

@section('title', 'Inscription à une formation')
@section('heading', 'Inscription de '.$registration->prenoms.' '.$registration->name)

@section('content')
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('admin.formation-registrations.index') }}" class="mb-4 inline-flex items-center gap-1 text-sm font-semibold text-tauf-green">Retour aux inscriptions</a>

        <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-gray-100 pb-4">
                <div>
                    <h2 class="font-display text-2xl font-bold text-tauf-green">{{ $registration->prenoms }} {{ $registration->name }}</h2>
                    <p class="mt-1 text-sm text-tauf-gray">Inscrit(e) le {{ $registration->created_at->format('d/m/Y à H:i') }}</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <a href="mailto:{{ $registration->email }}" class="btn-primary !py-2.5 text-xs">Contacter par e-mail</a>
                    <form method="POST" action="{{ route('admin.formation-registrations.destroy', $registration) }}" onsubmit="return confirm('Supprimer définitivement cette inscription ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-xl border border-tauf-red/30 px-4 py-2.5 text-xs font-semibold text-tauf-red hover:bg-tauf-red hover:text-white">Supprimer l’inscription</button>
                    </form>
                </div>
            </div>

            <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                <div><dt class="text-tauf-gray">Nom</dt><dd class="font-semibold text-tauf-ink">{{ $registration->name }}</dd></div>
                <div><dt class="text-tauf-gray">Prénoms</dt><dd class="font-semibold text-tauf-ink">{{ $registration->prenoms }}</dd></div>
                <div><dt class="text-tauf-gray">E-mail</dt><dd class="font-semibold text-tauf-ink">{{ $registration->email }}</dd></div>
                <div><dt class="text-tauf-gray">Contact</dt><dd class="font-semibold text-tauf-ink">{{ $registration->phone }}</dd></div>
                <div class="sm:col-span-2"><dt class="text-tauf-gray">Formation</dt><dd class="font-semibold text-tauf-ink">{{ $registration->formation?->title ?: '—' }}</dd></div>
            </dl>
        </div>

        @include('admin.registrations.payment', [
            'registration' => $registration,
            'action' => route('admin.formation-registrations.payment', $registration),
        ])
    </div>
@endsection
