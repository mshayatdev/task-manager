<?php

namespace App\Repositories\Interfaces;

interface ActivityLogRepositoryInterface
{
    public function getAll();
    public function getByModel(string $modelType, int $modelId);
    public function getByUser(int $userId);
}