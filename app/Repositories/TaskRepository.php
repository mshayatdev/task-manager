<?php

namespace App\Repositories;

use App\Models\Task;
use App\Repositories\Interfaces\TaskRepositoryInterface;

class TaskRepository implements TaskRepositoryInterface
{
    public function __construct(protected Task $model) {}

    public function getAll()
    {
        return $this->model
            ->with(['assignedTo', 'createdBy'])
            ->latest()
            ->get();
    }

    public function findById(int $id)
    {
        return $this->model
            ->with(['assignedTo', 'createdBy'])
            ->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data)
    {
        $task = $this->findById($id);
        $task->update($data);
        return $task;
    }

    public function delete(int $id)
    {
        $task = $this->findById($id);
        return $task->delete();
    }

    public function getTasksByUser(int $userId)
    {
        return $this->model
            ->with(['assignedTo', 'createdBy'])
            ->where('assigned_to', $userId)
            ->latest()
            ->get();
    }

    public function getTasksByStatus(string $status)
    {
        return $this->model
            ->with(['assignedTo', 'createdBy'])
            ->where('status', $status)
            ->latest()
            ->get();
    }
}