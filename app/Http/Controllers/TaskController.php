<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function __construct(
        private TaskService $taskService
    ) {}

    public function index(Request $request): View
    {
        $tasks = $this->taskService->getAll(
            $request->user()
        );

        return view('tasks.index', compact('tasks'));
    }

    public function create(): View
    {
        return view('tasks.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'titulo' => ['required', 'string', 'max:255'],
            'fecha_entrega' => ['required', 'date'],
            'prioridad' => ['required', 'in:baja,media,alta'],
            'tipo' => ['required', 'in:personal,trabajo'],
        ]);

        $this->taskService->create(
            $request->user(),
            $data
        );

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Tarea creada correctamente.');
    }

    public function edit(Request $request, Task $task): View
    {
        $task = $this->taskService->getById(
            $request->user(),
            $task->id
        );

        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        $data = $request->validate([
            'titulo' => ['required', 'string', 'max:255'],
            'fecha_entrega' => ['required', 'date'],
            'prioridad' => ['required', 'in:baja,media,alta'],
            'tipo' => ['required', 'in:personal,trabajo'],
        ]);

        $this->taskService->update(
            $request->user(),
            $task->id,
            $data
        );

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Tarea actualizada correctamente.');
    }

    public function destroy(Request $request, Task $task): RedirectResponse
    {
        $this->taskService->delete(
            $request->user(),
            $task->id
        );

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Tarea eliminada correctamente.');
    }
}
