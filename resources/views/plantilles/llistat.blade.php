{{-- PLANTILLA DE LLISTAT: copia-la a la carpeta del teu model i canvia els camps --}}
{{-- El controlador li ha de passar $elements amb compact('elements') --}}
@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3">Elements</h1>
        {{-- Botó opcional per crear-ne un de nou --}}
        {{-- <a href="{{ route('elements.create') }}" class="btn btn-success">Nou</a> --}}
    </div>

    <table class="table table-striped bg-white">
        <thead>
        <tr>
            <th>Camp 1</th>
            <th>Camp 2</th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        @forelse ($elements as $element)
            <tr>
                <td>{{ $element->camp1 }}</td>
                <td>{{ $element->camp2 }}</td>
                <td class="text-end">
                    {{-- <a href="{{ route('elements.show', $element) }}" class="btn btn-sm btn-outline-primary">Veure</a> --}}
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="3" class="text-muted">No hi ha cap element.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
@endsection
