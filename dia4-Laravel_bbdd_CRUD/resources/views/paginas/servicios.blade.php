@extends('layouts.app')

@section('title', 'Servicios')

@section('content')
    <h1>Nuestros servicios</h1>
    <p>Estos son algunos de los servicios que ofrecemos:</p>

    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <h2 class="h5 card-title">Servicio 1</h2>
                    <p class="card-text">Descripción del primer servicio.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <h2 class="h5 card-title">Servicio 2</h2>
                    <p class="card-text">Descripción del segundo servicio.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
