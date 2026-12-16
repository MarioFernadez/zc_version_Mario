@extends('errors.layout')

@section('code', '404')
@section('title', 'Página no encontrada')
@section('message', 'El enlace que estás buscando no existe, cambió de dirección o el producto ya no está publicado.')

@section('actions')
    <a href="{{ url('/') }}" class="btn-primary">Volver al inicio</a>
    <a href="{{ url('/tiendas') }}" class="btn-secondary">Ver tiendas</a>
@endsection
