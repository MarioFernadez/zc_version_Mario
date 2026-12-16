@extends('errors.layout')

@section('code', '503')
@section('title', 'Estamos actualizando')
@section('message', 'ZonaCompras está en mantenimiento breve para aplicar mejoras. Volvemos en menos de un minuto.')

@section('actions')
    <button type="button" onclick="window.location.reload()" class="btn-primary">Actualizar</button>
@endsection
