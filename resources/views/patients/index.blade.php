@extends('layouts.app')

@section('title', 'Listado de pacientes')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Pacientes registrados</h1>

    @if ($patients->count() === 0)
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-gray-600">No hay pacientes registrados aún.</p>
            <a href="{{ route('patients.create') }}"
               class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700">
                + Registrar paciente
            </a>
        </div>
    @else
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-4 py-2 text-left">Nombre</th>
                        <th class="px-4 py-2 text-left">Edad</th>
                        <th class="px-4 py-2 text-left">Género</th>
                        <th class="px-4 py-2 text-left">Diagnóstico</th>
                        <th class="px-4 py-2 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($patients as $patient)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-4 py-2">
                                <a href="{{ route('patients.show', $patient) }}"
                                   class="text-blue-600 hover:underline">
                                    {{ $patient->full_name }}
                                </a>
                            </td>
                            <td class="px-4 py-2">
                                {{ $patient->age ?? '—' }}
                            </td>
                            <td class="px-4 py-2">
                                @if($patient->gender === 'M') Hombre
                                @elseif($patient->gender === 'F') Mujer
                                @elseif($patient->gender === 'O') Otro
                                @else — @endif
                            </td>
                            <td class="px-4 py-2">
                                {{ $patient->diagnosis ?? '—' }}
                            </td>
                            <td class="px-4 py-2 text-right space-x-2">
                                <a href="{{ route('patients.edit', $patient) }}"
                                   class="inline-block px-3 py-1 text-xs rounded bg-yellow-400 text-white hover:bg-yellow-500">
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
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $patients->links() }}
        </div>
    @endif
@endsection
