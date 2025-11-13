@extends('layouts.app')

@section('title', 'Editar paciente')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Editar paciente</h1>

    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('patients.update', $patient) }}" method="POST">
            @method('PUT')
            @include('patients._form', ['patient' => $patient])
        </form>
    </div>
@endsection
