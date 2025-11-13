@csrf

<div class="grid md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium mb-1">Nombre</label>
        <input type="text" name="first_name"
               value="{{ old('first_name', $patient->first_name ?? '') }}"
               class="w-full border rounded-lg px-3 py-2 @error('first_name') border-red-500 @enderror">
        @error('first_name')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Apellido</label>
        <input type="text" name="last_name"
               value="{{ old('last_name', $patient->last_name ?? '') }}"
               class="w-full border rounded-lg px-3 py-2 @error('last_name') border-red-500 @enderror">
        @error('last_name')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Edad</label>
        <input type="number" name="age"
               value="{{ old('age', $patient->age ?? '') }}"
               class="w-full border rounded-lg px-3 py-2 @error('age') border-red-500 @enderror">
        @error('age')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Género</label>
        <select name="gender"
                class="w-full border rounded-lg px-3 py-2 @error('gender') border-red-500 @enderror">
            <option value="">Selecciona</option>
            <option value="M" @selected(old('gender', $patient->gender ?? '') === 'M')>Hombre</option>
            <option value="F" @selected(old('gender', $patient->gender ?? '') === 'F')>Mujer</option>
            <option value="O" @selected(old('gender', $patient->gender ?? '') === 'O')>Otro</option>
        </select>
        @error('gender')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Correo electrónico</label>
        <input type="email" name="email"
               value="{{ old('email', $patient->email ?? '') }}"
               class="w-full border rounded-lg px-3 py-2 @error('email') border-red-500 @enderror">
        @error('email')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Teléfono</label>
        <input type="text" name="phone"
               value="{{ old('phone', $patient->phone ?? '') }}"
               class="w-full border rounded-lg px-3 py-2 @error('phone') border-red-500 @enderror">
        @error('phone')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium mb-1">Dirección</label>
        <input type="text" name="address"
               value="{{ old('address', $patient->address ?? '') }}"
               class="w-full border rounded-lg px-3 py-2 @error('address') border-red-500 @enderror">
        @error('address')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium mb-1">Diagnóstico</label>
        <input type="text" name="diagnosis"
               value="{{ old('diagnosis', $patient->diagnosis ?? '') }}"
               class="w-full border rounded-lg px-3 py-2 @error('diagnosis') border-red-500 @enderror">
        @error('diagnosis')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Fecha de ingreso</label>
        <input type="date" name="admitted_at"
               value="{{ old('admitted_at', $patient->admitted_at ?? '') }}"
               class="w-full border rounded-lg px-3 py-2 @error('admitted_at') border-red-500 @enderror">
        @error('admitted_at')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Fecha de alta</label>
        <input type="date" name="released_at"
               value="{{ old('released_at', $patient->released_at ?? '') }}"
               class="w-full border rounded-lg px-3 py-2 @error('released_at') border-red-500 @enderror">
        @error('released_at')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium mb-1">Notas</label>
        <textarea name="notes" rows="3"
                  class="w-full border rounded-lg px-3 py-2 @error('notes') border-red-500 @enderror">{{ old('notes', $patient->notes ?? '') }}</textarea>
        @error('notes')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="mt-6 flex justify-between">
    <a href="{{ route('patients.index') }}"
       class="px-4 py-2 text-sm rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100">
        Cancelar
    </a>
    <button type="submit"
            class="px-4 py-2 text-sm rounded-lg bg-blue-600 text-white hover:bg-blue-700">
        Guardar
    </button>
</div>
