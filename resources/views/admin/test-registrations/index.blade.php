@extends('layouts.admin')

@section('title', 'Inscriptions au Test TAUF')
@section('heading', 'Inscriptions au Test TAUF')
@section('subheading', 'Consultez les personnes inscrites au Test TAUF')

@section('content')
    <div class="mb-4 flex justify-end">
        <a href="{{ route('admin.test-registrations.export') }}" class="btn-outline-dark !py-2.5 text-xs">Exporter en PDF</a>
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
                    <p>{{ $registration->departement }} · {{ $registration->commune }}</p>
                    <p>{{ $registration->school }}</p>
                    <p>{{ $registration->registration_type === 'laureat' ? 'Téléphone' : 'Parent' }} : {{ $registration->phone }}</p>
                </div>
                @if ($registration->level)
                    <span class="rounded-full bg-tauf-cream px-3 py-1 text-xs font-semibold text-tauf-green">{{ $registration->level }}</span>
                @endif
                @if ($registration->registration_type === 'laureat')
                    <span class="rounded-full bg-tauf-gold/15 px-3 py-1 text-xs font-semibold text-tauf-green">Ancien lauréat · {{ $registration->test_year }}</span>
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
            <p class="py-10 text-center text-tauf-gray">Aucune inscription pour le moment.</p>
        @endforelse
        @if ($registrations->hasPages())<div class="border-t border-gray-100 p-4">{{ $registrations->links() }}</div>@endif
    </div>
@endsection
