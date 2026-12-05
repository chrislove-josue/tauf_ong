@props(['amount' => null, 'title' => 'Paiement des frais d’inscription'])

@php
    $methods = [
        ['value' => 'moov', 'label' => 'Moov Money', 'number' => tauf_setting('donation_moov')],
        ['value' => 'mtn', 'label' => 'MTN Mobile Money', 'number' => tauf_setting('donation_mtn')],
        ['value' => 'celtiis', 'label' => 'Celtiis', 'number' => tauf_setting('donation_celtiis')],
    ];
@endphp

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-tauf-gold/40 bg-tauf-cream p-5 sm:p-6']) }}>
    <div class="flex flex-wrap items-center justify-between gap-2">
        <h3 class="font-display text-lg font-bold text-tauf-ink">{{ $title }}</h3>
        @if ($amount)
            <span class="rounded-full bg-tauf-green px-3 py-1 text-xs font-bold text-white">Frais : {{ $amount }}</span>
        @endif
    </div>

    <p class="mt-2 text-sm text-tauf-gray">
        Payez par Mobile Money au nom de
        <span class="font-semibold text-tauf-ink">{{ tauf_setting('donation_account_name', 'ONG TAUF') }}</span>,
        puis indiquez la référence reçue par SMS <span class="font-semibold text-tauf-ink">ou</span> joignez une capture du paiement. Votre inscription sera validée après vérification.
    </p>

    <ol class="mt-3 list-decimal space-y-1 pl-5 text-sm text-tauf-gray">
        <li>Payez le montant indiqué à l’un des numéros ci-dessous.</li>
        <li>Conservez la référence de transaction reçue par SMS et/ou faites une capture du paiement.</li>
        <li>Renseignez vos informations et joignez la référence ou la capture, puis validez.</li>
    </ol>

    <div class="mt-4 grid gap-2 sm:grid-cols-3">
        @foreach ($methods as $method)
            <div class="rounded-xl border border-gray-100 bg-white px-4 py-3 text-center">
                <span class="block text-[11px] font-semibold uppercase tracking-[0.16em] text-tauf-green">{{ $method['label'] }}</span>
                @if (filled($method['number']))
                    <a href="tel:{{ preg_replace('/\s+/', '', $method['number']) }}" class="mt-1 block font-display text-base font-bold tracking-wider text-tauf-ink">{{ $method['number'] }}</a>
                @else
                    <span class="mt-1 block font-display text-base font-bold text-tauf-gray">—</span>
                @endif
            </div>
        @endforeach
    </div>

    <div class="mt-4 grid gap-4 sm:grid-cols-2">
        <div>
            <label for="payment-method" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Opérateur utilisé <span class="text-tauf-red">*</span></label>
            <select id="payment-method" name="payment_method" required class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                <option value="">Choisir un opérateur</option>
                @foreach ($methods as $method)
                    <option value="{{ $method['value'] }}" @selected(old('payment_method') === $method['value'])>{{ $method['label'] }}</option>
                @endforeach
            </select>
            @error('payment_method')<p class="mt-1 text-xs text-tauf-red">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="payment-reference" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Référence de transaction</label>
            <input id="payment-reference" name="payment_reference" type="text" value="{{ old('payment_reference') }}" maxlength="100" placeholder="Ex. 123456789" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
            <p class="mt-1 text-xs text-tauf-gray">Ou joignez une capture du paiement ci-dessous.</p>
            @error('payment_reference')<p class="mt-1 text-xs text-tauf-red">{{ $message }}</p>@enderror
        </div>
        <div class="sm:col-span-2">
            <label for="payment-proof" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Capture ou reçu du paiement</label>
            <input id="payment-proof" name="payment_proof" type="file" accept="image/jpeg,image/png,image/webp,application/pdf" class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-tauf-green file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white focus:border-tauf-green focus:outline-none">
            <p class="mt-1 text-xs text-tauf-gray">Image (JPG, PNG, WEBP) ou PDF, 4 Mo maximum. La référence ou la capture est obligatoire.</p>
            @error('payment_proof')<p class="mt-1 text-xs text-tauf-red">{{ $message }}</p>@enderror
        </div>
    </div>

    <p class="mt-3 text-xs text-tauf-gray">
        Indiquez le nom de l’inscrit et le programme concerné (formation, Dictée P.G.L. ou Test TAUF) dans le motif du paiement.
    </p>
</div>
