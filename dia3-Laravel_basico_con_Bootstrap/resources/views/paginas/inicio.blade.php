@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
    <div class="p-5 mb-4 bg-light rounded-3">
        <h1>Bienvenido</h1>
        <p class="lead">Esta es la página de inicio de mi proyecto.</p>
        <a href="{{ route('servicios') }}" class="btn btn-primary">
            Ver servicios
        </a>
    </div>
@endsection
