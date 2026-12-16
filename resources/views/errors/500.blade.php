@extends('errors.layout')

@section('code', '500')
@section('title', 'Algo salió mal')
@section('message', 'Ocurrió un inconveniente temporal en el servidor. Nuestro equipo ya tiene el registro del problema; intentá nuevamente en unos segundos.')

@section('actions')
    <button type="button" onclick="window.location.reload()" class="btn-primary">Reintentar</button>
    <a href="{{ url('/') }}" class="btn-secondary">Ir al inicio</a>
@endsection
