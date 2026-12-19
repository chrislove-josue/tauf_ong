@extends('errors::layout')

@section('code', '403')
@section('title', 'Accès refusé')
@section('message', 'Vous n’avez pas les autorisations nécessaires pour consulter cette page ou effectuer cette action.')
@section('hint', 'Connectez-vous avec un compte habilité, ou contactez l’équipe TAUF si vous pensez qu’il s’agit d’une erreur.')

@section('actions')
    <a class="btn btn-primary" href="/admin/login">Se connecter</a>
    <a class="btn btn-outline" href="/">Retour à l’accueil</a>
@endsection
