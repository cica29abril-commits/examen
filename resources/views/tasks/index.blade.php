<x-layouts::app>
    <div class="p-6 max-w-7xl mx-auto">

        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold">
                    Mis tareas
                </h1>

                <p class="text-gray-500 text-sm">
                    Administra tus tareas pendientes.
                </p>
            </div>

            <a href="{{ route('tasks.create') }}"
               class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Nueva tarea
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white dark:bg-zinc-900 rounded-lg shadow overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-gray-100 dark:bg-zinc-800">
                    <tr>
                        <th class="p-4">Título</th>
                        <th class="p-4">Fecha de entrega</th>
                        <th class="p-4">Prioridad</th>
                        <th class="p-4">Tipo</th>
                        <th class="p-4">Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($tasks as $task)

                        <tr class="border-t dark:border-zinc-700">

                            <td class="p-4">
                                {{ $task->titulo }}
                            </td>

                            <td class="p-4">
                                {{ $task->fecha_entrega->format('d/m/Y') }}
                            </td>

                            <td class="p-4">
                                {{ ucfirst($task->prioridad) }}
                            </td>

                            <td class="p-4">
                                {{ ucfirst($task->tipo) }}
                            </td>

                            <td class="p-4">
                                <div class="flex gap-3">

                                    <a href="{{ route('tasks.edit', $task) }}"
                                       class="text-blue-600 hover:underline">
                                        Editar
                                    </a>

                                    <form action="{{ route('tasks.destroy', $task) }}"
                                          method="POST"
                                          onsubmit="return confirm('¿Deseas eliminar esta tarea?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="text-red-600 hover:underline">
                                            Eliminar
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="p-6 text-center text-gray-500">
                                No tienes tareas registradas.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-4">
            {{ $tasks->links() }}
        </div>

    </div>
</x-layouts::app>
