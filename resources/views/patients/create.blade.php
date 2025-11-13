@extends('layouts.app')

@section('title', 'Nuevo paciente')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Registrar nuevo paciente</h1>

    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('patients.store') }}" method="POST">
            @include('patients._form', ['patient' => null])
        </form>
    </div>
@endsection
