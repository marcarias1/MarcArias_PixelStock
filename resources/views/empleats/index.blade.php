@extends('layouts.app')

@section('content')
    <h1 class="h3">Empleats @isset($departament) de {{ $departament->value }} @endisset</h1>
    <p class="text-muted">{{ $empleats->count() }} empleats</p>
    <table class="table table-striped bg-white">
        <thead>
        <tr>
            <th>Nom</th>
            <th>Correu</th>
            <th>Departament</th>
            <th class="text-end">Sou</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($empleats as $empleat)
            <tr>
                <td>{{ $empleat->nom }}</td>
                <td>{{ $empleat->email }}</td>
                <td>{{ $empleat->departament->value }}</td>
                <td class="text-end">{{ number_format($empleat->sou, 2, ',', '.') }} €</td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-muted">No hi ha cap empleat.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
@endsection
