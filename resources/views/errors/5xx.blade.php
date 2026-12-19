@extends('errors::layout')

@section('code', isset($exception) && method_exists($exception, 'getStatusCode') ? $exception->getStatusCode() : '500')
@section('title', 'Service momentanément indisponible')
@section('message', 'Le serveur n’a pas pu répondre à votre demande.')
@section('hint', 'Réessayez dans quelques minutes. Si le problème persiste, contactez l’équipe TAUF.')
