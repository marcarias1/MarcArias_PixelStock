{{-- PLANTILLA DE FITXA: mostra un sol objecte. El controlador li passa $element --}}
@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-3">{{ $element->nom }}</h1>

    <div class="card mb-3">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Camp 1</dt>
                <dd class="col-sm-9">{{ $element->camp1 }}</dd>

                <dt class="col-sm-3">Camp 2</dt>
                <dd class="col-sm-9">{{ $element->camp2 }}</dd>
            </dl>
        </div>
    </div>

    {{-- Accions: un enllaç amb aspecte de botó per cada ruta --}}
    {{-- <a href="{{ route('elements.edit', $element) }}" class="btn btn-primary">Editar</a> --}}
    <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">Tornar</a>
@endsection
