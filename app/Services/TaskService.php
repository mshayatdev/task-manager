<?php

namespace App\Services;

use App\Repositories\Interfaces\TaskRepositoryInterface;

class TaskService
{
    public function __construct(
        protected TaskRepositoryInterface $taskRepository
    ) {}

    public function getAllTasks()
    {
        return $this->taskRepository->getAll();
    }

    public function getTaskById(int $id)
    {
        return $this->taskRepository->findById($id);
    }

    public function createTask(array $data, int $createdBy)
    {
        $data['created_by'] = $createdBy;
        return $this->taskRepository->create($data);
    }

    public function updateTask(int $id, array $data)
    {
        return $this->taskRepository->update($id, $data);
    }

    public function deleteTask(int $id)
    {
        return $this->taskRepository->delete($id);
    }

    public function getMyTasks(int $userId)
    {
        return $this->taskRepository->getTasksByUser($userId);
    }

    public function filterByStatus(string $status)
    {
        return $this->taskRepository->getTasksByStatus($status);
    }
}