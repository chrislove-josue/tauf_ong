@php
    $proofUrl = $registration->payment_proof ? upload_url($registration->payment_proof) : null;
    $proofExtension = $registration->payment_proof ? strtolower(pathinfo($registration->payment_proof, PATHINFO_EXTENSION)) : null;
    $proofIsImage = in_array($proofExtension, ['jpg', 'jpeg', 'png', 'webp'], true);
    $proofTitle = 'Justificatif de '.$registration->prenoms.' '.$registration->name;
    $large = ($size ?? 'sm') === 'lg';
@endphp

@if ($registration->payment_proof)
    @if ($large)
        <div class="space-y-2">
            @if ($proofIsImage)
                <button type="button" data-image-modal="{{ $proofUrl }}" data-image-title="{{ $proofTitle }}" class="block w-fit rounded-xl border border-gray-200 bg-white p-1">
                    <img src="{{ $proofUrl }}" alt="Capture du paiement de {{ $registration->prenoms }} {{ $registration->name }}" class="max-h-80 w-auto max-w-full rounded-lg object-contain">
                </button>
                <button type="button" data-image-modal="{{ $proofUrl }}" data-image-title="{{ $proofTitle }}" class="text-sm font-semibold text-tauf-green underline">Ouvrir la capture en grand</button>
            @else
                <a href="{{ $proofUrl }}" class="inline-flex items-center gap-2 rounded-lg bg-tauf-cream px-3 py-2 text-sm font-semibold text-tauf-green">
                    <span class="rounded bg-tauf-green px-2 py-0.5 text-[10px] font-bold uppercase text-white">PDF</span>
                    Voir le justificatif joint
                </a>
            @endif
        </div>
    @else
        @if ($proofIsImage)
            <button type="button" data-image-modal="{{ $proofUrl }}" data-image-title="{{ $proofTitle }}" title="Voir le justificatif de paiement" class="inline-flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-gray-200 bg-white">
                <img src="{{ $proofUrl }}" alt="{{ $proofTitle }}" class="h-full w-full object-cover">
            </button>
        @else
            <a href="{{ $proofUrl }}" title="Voir le justificatif de paiement" class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-gray-200 bg-white">
                <span class="text-[10px] font-bold uppercase text-tauf-green">PDF</span>
            </a>
        @endif
    @endif
@endif
