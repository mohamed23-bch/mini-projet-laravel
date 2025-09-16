<?php

namespace App\Services;

use App\Contracts\TaskRepositoryInterface;
use App\Models\Task;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * Class TaskService
 * 
 * Handles all task-related business logic.
 * Following Single Responsibility Principle and Dependency Inversion Principle.
 */
class TaskService
{
    /**
     * @var TaskRepositoryInterface
     */
    private TaskRepositoryInterface $taskRepository;

    /**
     * @var NotificationService
     */
    private NotificationService $notificationService;

    /**
     * TaskService constructor.
     *
     * @param TaskRepositoryInterface $taskRepository
     * @param NotificationService $notificationService
     */
    public function __construct(
        TaskRepositoryInterface $taskRepository,
        NotificationService $notificationService
    ) {
        $this->taskRepository = $taskRepository;
        $this->notificationService = $notificationService;
    }

    /**
     * Get all tasks for a user
     *
     * @param User $user
     * @return array
     */
    public function getAllTasks(User $user): array
    {
        $tasks = $this->taskRepository->getAllForUser($user);

        return [
            'success' => true,
            'tasks' => $tasks
        ];
    }

    /**
     * Create a new task
     *
     * @param User $user
     * @param array $data
     * @return array
     * @throws ValidationException
     */
    public function createTask(User $user, array $data): array
    {
        $this->validateTaskData($data);

        // Set default values
        $data['completed'] = false;
        $data['priority'] = $data['priority'] ?? 'medium';

        $task = $this->taskRepository->create($user, $data);

        // Send real-time notification
        $this->notificationService->sendTaskCreatedNotification($user, $task);

        return [
            'success' => true,
            'message' => 'Task created successfully',
            'task' => $task
        ];
    }

    /**
     * Get a specific task for a user
     *
     * @param User $user
     * @param int $taskId
     * @return array
     */
    public function getTask(User $user, int $taskId): array
    {
        $task = $this->taskRepository->findByIdForUser($user, $taskId);

        if (!$task) {
            return [
                'success' => false,
                'message' => 'Task not found'
            ];
        }

        return [
            'success' => true,
            'task' => $task
        ];
    }

    /**
     * Update a task
     *
     * @param User $user
     * @param int $taskId
     * @param array $data
     * @return array
     * @throws ValidationException
     */
    public function updateTask(User $user, int $taskId, array $data): array
    {
        $task = $this->taskRepository->findByIdForUser($user, $taskId);

        if (!$task) {
            return [
                'success' => false,
                'message' => 'Task not found'
            ];
        }

        $this->validateTaskUpdateData($data);

        $updatedTask = $this->taskRepository->update($task, $data);

        return [
            'success' => true,
            'message' => 'Task updated successfully',
            'task' => $updatedTask
        ];
    }

    /**
     * Delete a task
     *
     * @param User $user
     * @param int $taskId
     * @return array
     */
    public function deleteTask(User $user, int $taskId): array
    {
        $task = $this->taskRepository->findByIdForUser($user, $taskId);

        if (!$task) {
            return [
                'success' => false,
                'message' => 'Task not found'
            ];
        }

        $this->taskRepository->delete($task);

        return [
            'success' => true,
            'message' => 'Task deleted successfully'
        ];
    }

    /**
     * Get completed tasks for a user
     *
     * @param User $user
     * @return array
     */
    public function getCompletedTasks(User $user): array
    {
        $tasks = $this->taskRepository->getCompletedForUser($user);

        return [
            'success' => true,
            'tasks' => $tasks
        ];
    }

    /**
     * Get pending tasks for a user
     *
     * @param User $user
     * @return array
     */
    public function getPendingTasks(User $user): array
    {
        $tasks = $this->taskRepository->getPendingForUser($user);

        return [
            'success' => true,
            'tasks' => $tasks
        ];
    }

    /**
     * Validate task creation data
     *
     * @param array $data
     * @throws ValidationException
     */
    private function validateTaskData(array $data): void
    {
        $validator = Validator::make($data, [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date|after_or_equal:today',
            'priority' => 'nullable|in:low,medium,high',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }
    }

    /**
     * Validate task update data
     *
     * @param array $data
     * @throws ValidationException
     */
    private function validateTaskUpdateData(array $data): void
    {
        $validator = Validator::make($data, [
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date|after_or_equal:today',
            'priority' => 'nullable|in:low,medium,high',
            'completed' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }
    }
}