@props(['amount' => null, 'title' => 'Paiement des frais d’inscription'])

@php
    $payments = collect([
        ['label' => 'Moov Money', 'number' => tauf_setting('donation_moov')],
        ['label' => 'MTN Mobile Money', 'number' => tauf_setting('donation_mtn')],
        ['label' => 'Celtiis', 'number' => tauf_setting('donation_celtiis')],
    ])->filter(fn ($payment) => filled($payment['number']));
@endphp

@if ($payments->isNotEmpty())
    <div {{ $attributes->merge(['class' => 'rounded-2xl border border-tauf-gold/40 bg-tauf-cream p-5 sm:p-6']) }}>
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h3 class="font-display text-lg font-bold text-tauf-ink">{{ $title }}</h3>
            @if ($amount)
                <span class="rounded-full bg-tauf-green px-3 py-1 text-xs font-bold text-white">Frais : {{ $amount }}</span>
            @endif
        </div>

        <p class="mt-2 text-sm text-tauf-gray">
            Effectuez votre paiement par Mobile Money au nom de
            <span class="font-semibold text-tauf-ink">{{ tauf_setting('donation_account_name', 'ONG TAUF') }}</span>,
            puis conservez la référence du transfert.
        </p>

        <div class="mt-4 grid gap-2 sm:grid-cols-3">
            @foreach ($payments as $payment)
                <a href="tel:{{ preg_replace('/\s+/', '', $payment['number']) }}"
                   class="rounded-xl border border-gray-100 bg-white px-4 py-3 text-center transition hover:border-tauf-green hover:shadow-sm">
                    <span class="block text-[11px] font-semibold uppercase tracking-[0.16em] text-tauf-green">{{ $payment['label'] }}</span>
                    <span class="mt-1 block font-display text-base font-bold tracking-wider text-tauf-ink">{{ $payment['number'] }}</span>
                </a>
            @endforeach
        </div>

        <p class="mt-3 text-xs text-tauf-gray">
            Indiquez le nom de l’inscrit et le programme concerné (formation, Dictée P.G.L. ou Test TAUF) dans le motif du paiement.
        </p>
    </div>
@endif
