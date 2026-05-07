<?php

namespace App\Http\Controllers;

use App\Services\TaskService;
use App\Services\UserService;

class DashboardController extends Controller
{
    public function __construct(
        protected TaskService $taskService,
        protected UserService $userService
    ) {}

    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin() || $user->isManager()) {
            $tasks = $this->taskService->getAllTasks();
        } else {
            $tasks = $this->taskService->getMyTasks($user->id);
        }

        $stats = [
            'total' => $tasks->count(),
            'pending' => $tasks->where('status', 'pending')->count(),
            'in_progress' => $tasks->where('status', 'in_progress')->count(),
            'completed' => $tasks->where('status', 'completed')->count(),
        ];

        return view('dashboard', compact('tasks', 'stats'));
    }
}