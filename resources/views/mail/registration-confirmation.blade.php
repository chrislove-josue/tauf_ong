@component('mail::message')
# Bonjour {{ $recipientName }},

Votre inscription à **{{ $program }}** a bien été enregistrée.

@foreach ($details as $label => $value)
**{{ $label }} :** {{ $value }}

@endforeach
L’équipe de l’ONG TAUF vous contactera au {{ $details['E-mail'] }} pour la suite du processus.

Merci,  
{{ config('app.name') }}
@endcomponent
