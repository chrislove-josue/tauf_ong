@extends('errors::layout')

@section('code', '419')
@section('title', 'Session expirée')
@section('message', 'Votre session a expiré pour des raisons de sécurité. Votre demande n’a pas été envoyée.')
@section('hint', 'Rechargez la page, puis soumettez à nouveau votre formulaire. Les informations saisies devront peut-être être ressaisies.')

@section('actions')
    <button class="btn btn-primary" type="button" onclick="window.location.reload()">Recharger la page</button>
    <a class="btn btn-outline" href="/">Retour à l’accueil</a>
@endsection
