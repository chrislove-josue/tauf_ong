@extends('errors::layout')

@section('code', '429')
@section('title', 'Trop de demandes')
@section('message', 'Vous avez effectué trop de tentatives en peu de temps.')
@section('hint', 'Patientez quelques instants avant de réessayer, puis rechargez la page.')

@section('actions')
    <button class="btn btn-primary" type="button" onclick="window.location.reload()">Réessayer</button>
    <a class="btn btn-outline" href="/contact">Nous contacter</a>
@endsection
