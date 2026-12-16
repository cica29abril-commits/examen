<x-layouts::app>
    <div class="p-6 max-w-3xl mx-auto">

        <h1 class="text-2xl font-bold mb-2">
            Crear tarea
        </h1>

        <p class="text-gray-500 mb-6">
            Registra una nueva tarea.
        </p>

        <div class="bg-white dark:bg-zinc-900 rounded-lg shadow p-6">

            <form action="{{ route('tasks.store') }}" method="POST">

                @csrf

                @include('tasks._form', [
                    'buttonText' => 'Crear tarea'
                ])

            </form>

        </div>

    </div>
</x-layouts::app>
