@extends('errors::layout')

@section('code', isset($exception) && method_exists($exception, 'getStatusCode') ? $exception->getStatusCode() : 'Erreur')
@section('title', 'Requête impossible')
@section('message', 'La demande envoyée au serveur ne peut pas être traitée telle quelle.')
@section('hint', 'Vérifiez votre saisie ou revenez à l’accueil pour repartir sur une page valide.')
