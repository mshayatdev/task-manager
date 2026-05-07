<?php

namespace App\Http\Controllers;

use App\Services\TaskService;
use App\Services\UserService;
use Illuminate\Http\Request;

class TaskController extends Controller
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

        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        // Gate check
        $this->authorize('create', \App\Models\Task::class);

        $users = $this->userService->getRegularUsers();
        return view('tasks.create', compact('users'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', \App\Models\Task::class);

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority'    => 'required|in:low,medium,high',
            'assigned_to' => 'nullable|exists:users,id',
            'due_date'    => 'nullable|date',
        ]);

        $this->taskService->createTask($validated, auth()->id());

        return redirect()->route('tasks.index')
            ->with('success', 'Task successfully ban gayi!');
    }

    public function show(int $id)
    {
        $task = $this->taskService->getTaskById($id);
        $this->authorize('view', $task);

        return view('tasks.show', compact('task'));
    }

    public function edit(int $id)
    {
        $task = $this->taskService->getTaskById($id);
        $this->authorize('update', $task);

        $users = $this->userService->getRegularUsers();
        return view('tasks.edit', compact('task', 'users'));
    }

    public function update(Request $request, int $id)
    {
        $task = $this->taskService->getTaskById($id);
        $this->authorize('update', $task);

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:pending,in_progress,completed',
            'priority'    => 'required|in:low,medium,high',
            'assigned_to' => 'nullable|exists:users,id',
            'due_date'    => 'nullable|date',
        ]);

        $this->taskService->updateTask($id, $validated);

        return redirect()->route('tasks.index')
            ->with('success', 'Task update ho gayi!');
    }

    public function destroy(int $id)
    {
        $task = $this->taskService->getTaskById($id);
        $this->authorize('delete', $task);

        $this->taskService->deleteTask($id);

        return redirect()->route('tasks.index')
            ->with('success', 'Task delete ho gayi!');
    }
}