@extends('layouts.admin')

@section('title', 'Inscriptions au Test TAUF')
@section('heading', 'Inscriptions au Test TAUF')
@section('subheading', 'Consultez les personnes inscrites au Test TAUF (participants et anciens lauréats)')

@section('content')
    <div class="mb-5 rounded-2xl border border-tauf-green/15 bg-tauf-green-light/30 p-4">
        <p class="text-sm font-semibold text-tauf-ink">Lien d'inscription des anciens lauréats (à partager)</p>
        <p class="mt-1 text-xs text-tauf-gray">Envoyez ce lien aux anciens lauréats du Test TAUF pour qu'ils s'enregistrent eux-mêmes.</p>
        <div class="mt-3 flex flex-col gap-2 sm:flex-row sm:items-center">
            <input id="alumni-link" type="text" readonly value="{{ route('test.alumni') }}"
                class="w-full flex-1 rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm text-tauf-ink focus:outline-none">
            <button type="button" id="copy-alumni-link" class="btn-outline-dark !py-2.5 text-xs shrink-0">Copier le lien</button>
            <a href="{{ route('test.alumni') }}" target="_blank" rel="noopener" class="btn-primary !py-2.5 text-xs shrink-0 text-center">Ouvrir</a>
        </div>
        <p id="alumni-copy-feedback" class="mt-2 hidden text-xs font-semibold text-tauf-green">Lien copié.</p>
    </div>
    <script>
        (function () {
            const btn = document.getElementById('copy-alumni-link');
            const input = document.getElementById('alumni-link');
            const feedback = document.getElementById('alumni-copy-feedback');
            if (!btn || !input) return;
            btn.addEventListener('click', async function () {
                const text = input.value;
                try {
                    await navigator.clipboard.writeText(text);
                } catch (e) {
                    input.select();
                    document.execCommand('copy');
                }
                feedback.classList.remove('hidden');
                setTimeout(() => feedback.classList.add('hidden'), 2000);
            });
        })();
    </script>
    <div class="mb-4 flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between">
        <form method="GET" action="{{ route('admin.test-registrations.index') }}" class="flex flex-1 flex-wrap items-end gap-3">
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
                <label for="type" class="mb-1 block text-xs font-semibold text-tauf-gray">Type</label>
                <select id="type" name="type" class="rounded-xl border border-gray-200 px-3 py-2 text-sm focus:border-tauf-green focus:outline-none">
                    <option value="">Tous (participants & lauréats)</option>
                    <option value="participant" @selected(($filters['type'] ?? '') === 'participant')>Participants (inscrits au test)</option>
                    <option value="laureat" @selected(($filters['type'] ?? '') === 'laureat')>Anciens lauréats</option>
                </select>
            </div>
            <div>
                <label for="test_year" class="mb-1 block text-xs font-semibold text-tauf-gray">Édition / année du test (lauréats)</label>
                <select id="test_year" name="test_year" class="rounded-xl border border-gray-200 px-3 py-2 text-sm focus:border-tauf-green focus:outline-none">
                    <option value="">Toutes les éditions</option>
                    @foreach ($testYears as $ty)
                        <option value="{{ $ty }}" @selected(($filters['test_year'] ?? '') == $ty)>Édition {{ $ty }}</option>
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
                    <option value="sans_paiement" @selected(($filters['payment_status'] ?? '') === 'sans_paiement')>Sans paiement</option>
                </select>
            </div>
            <div class="min-w-[200px] flex-1">
                <label for="q" class="mb-1 block text-xs font-semibold text-tauf-gray">Recherche</label>
                <input id="q" name="q" type="text" value="{{ $filters['q'] ?? '' }}" placeholder="Nom, prénom, e-mail, école..."
                    class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm focus:border-tauf-green focus:outline-none">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn-primary !py-2.5 text-xs">Filtrer</button>
                @if (array_filter($filters ?? []))
                    <a href="{{ route('admin.test-registrations.index') }}" class="btn-outline-dark !py-2.5 text-xs">Réinitialiser</a>
                @endif
            </div>
        </form>
        <a href="{{ route('admin.test-registrations.export', request()->query()) }}" class="btn-outline-dark !py-2.5 text-xs self-start lg:self-auto">Exporter en PDF</a>
    </div>

    <div class="mb-3 text-sm text-tauf-gray">
        {{ $registrations->total() }} inscription(s)
        @if (($filters['year'] ?? null)) — année d'inscription {{ $filters['year'] }} @endif
        @if (($filters['type'] ?? null) === 'laureat') — anciens lauréats @elseif (($filters['type'] ?? null) === 'participant') — participants @endif
        @if (($filters['test_year'] ?? null)) — édition {{ $filters['test_year'] }} @endif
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
                    <p>{{ $registration->departement }} — {{ $registration->commune }}</p>
                    <p>{{ $registration->school }}</p>
                    <p>{{ $registration->registration_type === 'laureat' ? 'Téléphone' : 'Parent' }} : {{ $registration->phone }}</p>
                </div>
                @if ($registration->level)
                    <span class="rounded-full bg-tauf-cream px-3 py-1 text-xs font-semibold text-tauf-green">{{ $registration->level }}</span>
                @endif
                @if ($registration->registration_type === 'laureat')
                    <span class="rounded-full bg-tauf-gold/15 px-3 py-1 text-xs font-semibold text-tauf-green">Ancien lauréat — {{ $registration->test_year }}</span>
                @else
                    <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">Participant</span>
                @endif
                @if ($registration->registration_type !== 'laureat' && $registration->payment_proof)
                    @include('admin.registrations.proof', ['registration' => $registration])
                @endif
                @if ($registration->registration_type !== 'laureat')
                    @include('admin.registrations.status-badge', ['registration' => $registration])
                @endif
                <span class="hidden text-xs text-tauf-gray sm:block">{{ $registration->created_at->format('d/m/Y H:i') }}</span>
                <div class="flex shrink-0 items-center gap-2">
                    <a href="{{ route('admin.test-registrations.show', $registration) }}" class="rounded-lg bg-tauf-green-light px-3 py-1.5 text-xs font-semibold text-tauf-green">Voir</a>
                </div>
            </div>
        @empty
            <p class="py-10 text-center text-tauf-gray">Aucune inscription trouvée pour ces critères.</p>
        @endforelse
        @if ($registrations->hasPages())<div class="border-t border-gray-100 p-4">{{ $registrations->links() }}</div>@endif
    </div>
@endsection