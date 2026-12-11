@component('mail::message')
@php
    $payments = collect([
        ['label' => 'Moov Money', 'number' => tauf_setting('donation_moov')],
        ['label' => 'MTN Mobile Money', 'number' => tauf_setting('donation_mtn')],
        ['label' => 'Celtiis', 'number' => tauf_setting('donation_celtiis')],
    ])->filter(fn ($payment) => filled($payment['number']));
@endphp

# Bonjour {{ $recipientName }},

Votre inscription à **{{ $program }}** a bien été enregistrée.

@foreach ($details as $label => $value)
**{{ $label }} :** {{ $value }}

@endforeach
L’équipe de l’ONG TAUF vous contactera au {{ $details['E-mail'] }} pour la suite du processus.

@if ($payments->isNotEmpty())
---
**Paiement des frais d’inscription : {{ $details['Frais d’inscription'] ?? config('registration.fee_label') }}**

@if (filled($details['Référence de paiement'] ?? null))
Votre paiement déclaré ({{ $details['Moyen de paiement'] ?? 'Mobile Money' }}, référence **{{ $details['Référence de paiement'] }}**) est en attente de vérification par l'équipe TAUF. Votre inscription sera confirmée après validation.
@elseif (filled($details['Justificatif'] ?? null))
Votre justificatif de paiement ({{ $details['Moyen de paiement'] ?? 'Mobile Money' }}) a bien été reçu et est en attente de vérification par l'équipe TAUF. Votre inscription sera confirmée après validation.
@endif

Pour rappel, les paiements Mobile Money se font au nom de **{{ tauf_setting('donation_account_name', 'ONG TAUF') }}** :

@foreach ($payments as $payment)
- **{{ $payment['label'] }} :** {{ $payment['number'] }}
@endforeach

Indiquez le nom de l’inscrit et le programme concerné dans le motif du paiement.
@endif

Merci,  
{{ config('app.name') }}
@endcomponent
