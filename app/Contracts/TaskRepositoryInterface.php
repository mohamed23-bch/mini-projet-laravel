<?php

namespace App\Contracts;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

/**
 * Interface TaskRepositoryInterface
 * 
 * Defines the contract for task repository operations.
 * Following Repository Pattern and Interface Segregation Principle.
 */
interface TaskRepositoryInterface
{
    /**
     * Create a new task for a user
     *
     * @param User $user
     * @param array $data
     * @return Task
     */
    public function create(User $user, array $data): Task;

    /**
     * Find task by ID for a specific user
     *
     * @param User $user
     * @param int $id
     * @return Task|null
     */
    public function findByIdForUser(User $user, int $id): ?Task;

    /**
     * Get all tasks for a user
     *
     * @param User $user
     * @return Collection
     */
    public function getAllForUser(User $user): Collection;

    /**
     * Update task data
     *
     * @param Task $task
     * @param array $data
     * @return Task
     */
    public function update(Task $task, array $data): Task;

    /**
     * Delete task
     *
     * @param Task $task
     * @return bool
     */
    public function delete(Task $task): bool;

    /**
     * Get completed tasks for a user
     *
     * @param User $user
     * @return Collection
     */
    public function getCompletedForUser(User $user): Collection;

    /**
     * Get pending tasks for a user
     *
     * @param User $user
     * @return Collection
     */
    public function getPendingForUser(User $user): Collection;
}