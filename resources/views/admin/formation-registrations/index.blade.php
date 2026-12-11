@extends('layouts.admin')

@section('title', 'Inscriptions aux formations')
@section('heading', 'Inscriptions aux formations')
@section('subheading', 'Consultez les personnes inscrites aux formations')

@section('content')
    <div class="mb-4 flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between">
        <form method="GET" action="{{ route('admin.formation-registrations.index') }}" class="flex flex-1 flex-wrap items-end gap-3">
            <div>
                <label for="year" class="mb-1 block text-xs font-semibold text-tauf-gray">Année d'inscription</label>
                <select id="year" name="year" class="rounded-xl border border-gray-200 px-3 py-2 text-sm focus:border-tauf-green focus:outline-none">
                    <option value="">Toutes les années</option>
                    @foreach ($years as $year)
                        <option value="{{ $year }}" @selected(($filters['year'] ?? '') == $year)>{{ $year }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="formation_id" class="mb-1 block text-xs font-semibold text-tauf-gray">Formation</label>
                <select id="formation_id" name="formation_id" class="rounded-xl border border-gray-200 px-3 py-2 text-sm focus:border-tauf-green focus:outline-none">
                    <option value="">Toutes les formations</option>
                    @foreach ($formations as $formation)
                        <option value="{{ $formation->id }}" @selected(($filters['formation_id'] ?? '') == $formation->id)>{{ $formation->title }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="payment_status" class="mb-1 block text-xs font-semibold text-tauf-gray">Statut</label>
                <select id="payment_status" name="payment_status" class="rounded-xl border border-gray-200 px-3 py-2 text-sm focus:border-tauf-green focus:outline-none">
                    <option value="">Tous les statuts</option>
                    <option value="en_attente" @selected(($filters['payment_status'] ?? '') === 'en_attente')>En attente</option>
                    <option value="paye" @selected(($filters['payment_status'] ?? '') === 'paye')>Confirmé</option>
                    <option value="rejete" @selected(($filters['payment_status'] ?? '') === 'rejete')>Rejeté</option>
                </select>
            </div>
            <div class="min-w-[200px] flex-1">
                <label for="q" class="mb-1 block text-xs font-semibold text-tauf-gray">Recherche</label>
                <input id="q" name="q" type="text" value="{{ $filters['q'] ?? '' }}" placeholder="Nom, prénom, e-mail, téléphone..."
                    class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm focus:border-tauf-green focus:outline-none">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn-primary !py-2.5 text-xs">Filtrer</button>
                @if (array_filter($filters ?? []))
                    <a href="{{ route('admin.formation-registrations.index') }}" class="btn-outline-dark !py-2.5 text-xs">Réinitialiser</a>
                @endif
            </div>
        </form>
        <a href="{{ route('admin.formation-registrations.export', request()->query()) }}" class="btn-outline-dark !py-2.5 text-xs self-start lg:self-auto">Exporter en PDF</a>
    </div>

    <div class="mb-3 text-sm text-tauf-gray">
        {{ $registrations->total() }} inscription(s){{ ($filters['year'] ?? null) ? " — année ".$filters['year'] : '' }}
    </div>

    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
        @forelse ($registrations as $registration)
            <div class="flex flex-wrap items-center gap-4 border-b border-gray-100 p-4 last:border-0">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-tauf-green-light text-sm font-bold text-tauf-green">
                    {{ strtoupper(mb_substr($registration->name, 0, 1)) }}
                </span>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-semibold text-tauf-ink">{{ $registration->prenoms }} {{ $registration->name }}</p>
                    <p class="text-xs text-tauf-gray">{{ $registration->email }}</p>
                </div>
                <div class="hidden min-w-0 text-xs text-tauf-gray md:block">
                    <p>{{ $registration->phone }}</p>
                    <p>{{ $registration->formation?->title ?: '—' }}</p>
                </div>
                @if ($registration->payment_proof)
                    @include('admin.registrations.proof', ['registration' => $registration])
                @endif
                @include('admin.registrations.status-badge', ['registration' => $registration])
                <span class="hidden text-xs text-tauf-gray sm:block">{{ $registration->created_at->format('d/m/Y H:i') }}</span>
                <div class="flex shrink-0 items-center gap-2">
                    <a href="{{ route('admin.formation-registrations.show', $registration) }}" class="rounded-lg bg-tauf-green-light px-3 py-1.5 text-xs font-semibold text-tauf-green">Voir</a>
                </div>
            </div>
        @empty
            <p class="py-10 text-center text-tauf-gray">Aucune inscription trouvée pour ces critères.</p>
        @endforelse
        @if ($registrations->hasPages())<div class="border-t border-gray-100 p-4">{{ $registrations->links() }}</div>@endif
    </div>
@endsection