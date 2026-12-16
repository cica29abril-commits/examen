<?php

namespace App\Services;

use App\Models\Task;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TaskService
{
    public function getAll(User $user): LengthAwarePaginator
    {
        return $user->tasks()
            ->latest()
            ->paginate(10);
    }

    public function create(User $user, array $data): Task
    {
        return $user->tasks()->create($data);
    }

    public function getById(User $user, int $id): Task
    {
        return $user->tasks()->findOrFail($id);
    }

    public function update(User $user, int $id, array $data): Task
    {
        $task = $this->getById($user, $id);

        $task->update($data);

        return $task;
    }

    public function delete(User $user, int $id): bool
    {
        $task = $this->getById($user, $id);

        return $task->delete();
    }
}
