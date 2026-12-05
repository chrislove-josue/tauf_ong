@php
    $classes = match ($registration->payment_status) {
        'paye' => 'bg-green-100 text-green-700',
        'rejete' => 'bg-red-100 text-red-700',
        default => 'bg-amber-100 text-amber-700',
    };
@endphp

<div class="mt-6 rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
    <div class="flex flex-wrap items-start justify-between gap-3 border-b border-gray-100 pb-4">
        <div>
            <h2 class="font-display text-lg font-bold text-tauf-ink">Paiement</h2>
            <p class="mt-1 text-sm text-tauf-gray">Vérifiez la référence déclarée, puis confirmez ou rejetez le paiement.</p>
        </div>
        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $classes }}">{{ $registration->paymentStatusLabel() }}</span>
    </div>

    <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
        <div><dt class="text-tauf-gray">Moyen de paiement</dt><dd class="font-semibold text-tauf-ink">{{ $registration->paymentMethodLabel() }}</dd></div>
        <div><dt class="text-tauf-gray">Référence</dt><dd class="font-semibold text-tauf-ink">{{ $registration->payment_reference ?: '—' }}</dd></div>
        <div><dt class="text-tauf-gray">Montant</dt><dd class="font-semibold text-tauf-ink">{{ $registration->amount ? number_format($registration->amount, 0, ',', ' ').' F' : config('registration.fee_label') }}</dd></div>
        <div><dt class="text-tauf-gray">Confirmé le</dt><dd class="font-semibold text-tauf-ink">{{ $registration->paid_at?->format('d/m/Y à H:i') ?: '—' }}</dd></div>
        <div class="sm:col-span-2">
            <dt class="text-tauf-gray">Justificatif</dt>
            <dd class="font-semibold text-tauf-ink">
                @if ($registration->payment_proof)
                    <a href="{{ upload_url($registration->payment_proof) }}" target="_blank" rel="noopener" class="text-tauf-green underline">Voir la capture ou le reçu joint</a>
                @else
                    —
                @endif
            </dd>
        </div>
    </dl>

    <form method="POST" action="{{ $action }}" class="mt-5 flex flex-wrap items-end gap-3 border-t border-gray-100 pt-5">
        @csrf
        @method('PATCH')

        <div class="min-w-52 flex-1">
            <label for="payment-status" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Mettre à jour le paiement</label>
            <select id="payment-status" name="payment_status" class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-tauf-green focus:outline-none">
                <option value="en_attente" @selected($registration->payment_status === 'en_attente')>En attente</option>
                <option value="paye" @selected($registration->payment_status === 'paye')>Payé</option>
                <option value="rejete" @selected($registration->payment_status === 'rejete')>Rejeté</option>
            </select>
            @error('payment_status')<p class="mt-1 text-xs text-tauf-red">{{ $message }}</p>@enderror
        </div>

        <button type="submit" class="btn-primary !py-2.5 text-xs">Enregistrer</button>
    </form>
</div>
