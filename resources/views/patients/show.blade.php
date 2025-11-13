@extends('layouts.app')

@section('title', 'Detalle del paciente')

@section('content')
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-start mb-4">
            <div>
                <h1 class="text-2xl font-bold">{{ $patient->full_name }}</h1>
                <p class="text-sm text-gray-500">
                    Registrado el {{ $patient->created_at->format('d/m/Y H:i') }}
                </p>
            </div>
            <div class="space-x-2">
                <a href="{{ route('patients.edit', $patient) }}"
                   class="px-3 py-1 text-xs rounded bg-yellow-400 text-white hover:bg-yellow-500">
                    Editar
                </a>

                <form action="{{ route('patients.destroy', $patient) }}"
                      method="POST"
                      class="inline-block"
                      onsubmit="return confirm('¿Seguro que deseas eliminar este paciente?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="px-3 py-1 text-xs rounded bg-red-500 text-white hover:bg-red-600">
                        Eliminar
                    </button>
                </form>
            </div>
        </div>

        <dl class="grid md:grid-cols-2 gap-4 text-sm">
            <div>
                <dt class="font-semibold">Edad</dt>
                <dd>{{ $patient->age ?? '—' }}</dd>
            </div>
            <div>
                <dt class="font-semibold">Género</dt>
                <dd>
                    @if($patient->gender === 'M') Hombre
                    @elseif($patient->gender === 'F') Mujer
                    @elseif($patient->gender === 'O') Otro
                    @else — @endif
                </dd>
            </div>
            <div>
                <dt class="font-semibold">Correo</dt>
                <dd>{{ $patient->email ?? '—' }}</dd>
            </div>
            <div>
                <dt class="font-semibold">Teléfono</dt>
                <dd>{{ $patient->phone ?? '—' }}</dd>
            </div>
            <div class="md:col-span-2">
                <dt class="font-semibold">Dirección</dt>
                <dd>{{ $patient->address ?? '—' }}</dd>
            </div>
            <div class="md:col-span-2">
                <dt class="font-semibold">Diagnóstico</dt>
                <dd>{{ $patient->diagnosis ?? '—' }}</dd>
            </div>
            <div>
                <dt class="font-semibold">Fecha de ingreso</dt>
                <dd>{{ $patient->admitted_at ?? '—' }}</dd>
            </div>
            <div>
                <dt class="font-semibold">Fecha de alta</dt>
                <dd>{{ $patient->released_at ?? '—' }}</dd>
            </div>
            <div class="md:col-span-2">
                <dt class="font-semibold">Notas</dt>
                <dd>{{ $patient->notes ?? '—' }}</dd>
            </div>
        </dl>
    </div>
@endsection
