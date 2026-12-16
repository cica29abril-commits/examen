<x-layouts::app>
    <div class="p-6 max-w-3xl mx-auto">

        <h1 class="text-2xl font-bold mb-2">
            Editar tarea
        </h1>

        <p class="text-gray-500 mb-6">
            Modifica la información de tu tarea.
        </p>

        <div class="bg-white dark:bg-zinc-900 rounded-lg shadow p-6">

            <form action="{{ route('tasks.update', $task) }}" method="POST">

                @csrf
                @method('PUT')

                @include('tasks._form', [
                    'task' => $task,
                    'buttonText' => 'Guardar cambios'
                ])

            </form>

        </div>

    </div>
</x-layouts::app>
