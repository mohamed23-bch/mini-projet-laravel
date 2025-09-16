<?php

namespace App\Services;

use App\Models\Task;
use App\Models\User;
use App\Events\TaskCreated;
use Illuminate\Support\Facades\Log;

/**
 * Class NotificationService
 * 
 * Handles all notification-related business logic.
 * Following Single Responsibility Principle and Open/Closed Principle.
 */
class NotificationService
{
    /**
     * Send task created notification
     *
     * @param User $user
     * @param Task $task
     * @return void
     */
    public function sendTaskCreatedNotification(User $user, Task $task): void
    {
        try {
            // Fire the TaskCreated event for real-time notifications
            event(new TaskCreated($user, $task));

            // Log the notification for debugging
            Log::info('Task created notification sent', [
                'user_id' => $user->id,
                'task_id' => $task->id,
                'task_title' => $task->title
            ]);
        } catch (\Exception $e) {
            // Log error but don't fail the task creation
            Log::error('Failed to send task created notification', [
                'user_id' => $user->id,
                'task_id' => $task->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Send task updated notification
     *
     * @param User $user
     * @param Task $task
     * @return void
     */
    public function sendTaskUpdatedNotification(User $user, Task $task): void
    {
        try {
            // You can extend this to fire other events
            Log::info('Task updated notification sent', [
                'user_id' => $user->id,
                'task_id' => $task->id,
                'task_title' => $task->title
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send task updated notification', [
                'user_id' => $user->id,
                'task_id' => $task->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Send task deleted notification
     *
     * @param User $user
     * @param Task $task
     * @return void
     */
    public function sendTaskDeletedNotification(User $user, Task $task): void
    {
        try {
            Log::info('Task deleted notification sent', [
                'user_id' => $user->id,
                'task_id' => $task->id,
                'task_title' => $task->title
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send task deleted notification', [
                'user_id' => $user->id,
                'task_id' => $task->id,
                'error' => $e->getMessage()
            ]);
        }
    }
}