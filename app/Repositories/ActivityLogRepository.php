<?php

namespace App\Repositories;

use App\Models\ActivityLog;
use App\Repositories\Interfaces\ActivityLogRepositoryInterface;

class ActivityLogRepository implements ActivityLogRepositoryInterface
{
    public function __construct(protected ActivityLog $model) {}

    public function getAll()
    {
        return $this->model
            ->with('user')
            ->latest()
            ->get();
    }

    public function getByModel(string $modelType, int $modelId)
    {
        return $this->model
            ->with('user')
            ->where('model_type', $modelType)
            ->where('model_id', $modelId)
            ->latest()
            ->get();
    }

    public function getByUser(int $userId)
    {
        return $this->model
            ->with('user')
            ->where('user_id', $userId)
            ->latest()
            ->get();
    }
}