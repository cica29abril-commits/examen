<div class="space-y-5">

    <div>
        <label for="titulo" class="block mb-2 font-medium">
            Título
        </label>

        <input
            type="text"
            name="titulo"
            id="titulo"
            value="{{ old('titulo', $task->titulo ?? '') }}"
            required
            maxlength="255"
            class="w-full rounded-lg border-gray-300 dark:border-zinc-700 dark:bg-zinc-800"
        >

        @error('titulo')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="fecha_entrega" class="block mb-2 font-medium">
            Fecha de entrega
        </label>

        <input
            type="date"
            name="fecha_entrega"
            id="fecha_entrega"
            value="{{ old('fecha_entrega', isset($task) ? $task->fecha_entrega->format('Y-m-d') : '') }}"
            required
            class="w-full rounded-lg border-gray-300 dark:border-zinc-700 dark:bg-zinc-800"
        >

        @error('fecha_entrega')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="prioridad" class="block mb-2 font-medium">
            Prioridad
        </label>

        <select
            name="prioridad"
            id="prioridad"
            required
            class="w-full rounded-lg border-gray-300 dark:border-zinc-700 dark:bg-zinc-800"
        >
            <option value="">Selecciona una prioridad</option>

            <option value="baja" @selected(old('prioridad', $task->prioridad ?? '') === 'baja')>
                Baja
            </option>

            <option value="media" @selected(old('prioridad', $task->prioridad ?? '') === 'media')>
                Media
            </option>

            <option value="alta" @selected(old('prioridad', $task->prioridad ?? '') === 'alta')>
                Alta
            </option>

        </select>

        @error('prioridad')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="tipo" class="block mb-2 font-medium">
            Tipo
        </label>

        <select
            name="tipo"
            id="tipo"
            required
            class="w-full rounded-lg border-gray-300 dark:border-zinc-700 dark:bg-zinc-800"
        >
            <option value="">Selecciona un tipo</option>

            <option value="personal" @selected(old('tipo', $task->tipo ?? '') === 'personal')>
                Personal
            </option>

            <option value="trabajo" @selected(old('tipo', $task->tipo ?? '') === 'trabajo')>
                Trabajo
            </option>

        </select>

        @error('tipo')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex gap-3">

        <button
            type="submit"
            class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700"
        >
            {{ $buttonText }}
        </button>

        <a
            href="{{ route('tasks.index') }}"
            class="px-5 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300"
        >
            Cancelar
        </a>

    </div>

</div>
