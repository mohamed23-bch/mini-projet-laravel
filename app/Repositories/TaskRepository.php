<?php

namespace App\Repositories;

use App\Contracts\TaskRepositoryInterface;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class TaskRepository
 * 
 * Concrete implementation of TaskRepositoryInterface.
 * Handles all database operations related to tasks.
 * Following Repository Pattern and Single Responsibility Principle.
 */
class TaskRepository implements TaskRepositoryInterface
{
    /**
     * Create a new task for a user
     *
     * @param User $user
     * @param array $data
     * @return Task
     */
    public function create(User $user, array $data): Task
    {
        $data['user_id'] = $user->id;
        return Task::create($data);
    }

    /**
     * Find task by ID for a specific user
     *
     * @param User $user
     * @param int $id
     * @return Task|null
     */
    public function findByIdForUser(User $user, int $id): ?Task
    {
        return $user->tasks()->find($id);
    }

    /**
     * Get all tasks for a user
     *
     * @param User $user
     * @return Collection
     */
    public function getAllForUser(User $user): Collection
    {
        return $user->tasks()->orderBy('created_at', 'desc')->get();
    }

    /**
     * Update task data
     *
     * @param Task $task
     * @param array $data
     * @return Task
     */
    public function update(Task $task, array $data): Task
    {
        $task->update($data);
        return $task->fresh();
    }

    /**
     * Delete task
     *
     * @param Task $task
     * @return bool
     */
    public function delete(Task $task): bool
    {
        return $task->delete();
    }

    /**
     * Get completed tasks for a user
     *
     * @param User $user
     * @return Collection
     */
    public function getCompletedForUser(User $user): Collection
    {
        return $user->tasks()->where('completed', true)->orderBy('updated_at', 'desc')->get();
    }

    /**
     * Get pending tasks for a user
     *
     * @param User $user
     * @return Collection
     */
    public function getPendingForUser(User $user): Collection
    {
        return $user->tasks()->where('completed', false)->orderBy('created_at', 'desc')->get();
    }
}