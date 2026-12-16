@extends('errors.layout')

@section('code', '403')
@section('title', 'Acceso no autorizado')
@section('message', 'No tenés permisos para ver esta sección. Si creés que se trata de un error, iniciá sesión con la cuenta correspondiente.')

@section('actions')
    <a href="{{ url('/') }}" class="btn-primary">Volver al inicio</a>
    <a href="{{ url('/login') }}" class="btn-secondary">Iniciar sesión</a>
@endsection
