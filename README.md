# Task Manager Laravel App

A Laravel-based task management system with role-based access control, task assignment, and dashboard reporting.

## Overview

This project is a task manager built with Laravel 12. It supports:

- User authentication and authorization
- Admin, manager, and normal user roles
- Task creation, assignment, editing, and deletion
- Dashboard task statistics
- Task status updates and priority management
- User management for admin users

## Key Features

- **Roles**
  - `admin`: full access to tasks and users
  - `manager`: can create tasks, manage own tasks, assign regular users
  - `user`: can view and update tasks assigned to them
- **Tasks**
  - title, description, status, priority, assignee, due date
  - CRUD operations via resource routes
- **Dashboard**
  - shows task counts for pending, in progress, and completed tasks
- **Security**
  - protected routes under authentication
  - policy-based authorization for task actions

## Architecture

The application is structured using Laravel conventions with the following notable layers:

- `app/Http/Controllers` — handles request flow for tasks, dashboard, users, and profile
- `app/Models` — `User`, `Task`, and `ActivityLog`
- `app/Services` — business logic for task and user operations
- `app/Repositories` — data access abstraction (task and user repositories)
- `app/Policies` — authorization rules for task actions
- `database/migrations` — schema definitions for users, tasks, activity logs, notifications
- `database/seeders` — seeded admin, manager, and normal user accounts

## Setup Instructions

1. Clone the repository
2. Install PHP dependencies:

```bash
composer install
```

3. Copy environment file and generate application key:

```bash
copy .env.example .env
php artisan key:generate
```

4. Run migrations and seed data:

```bash
php artisan migrate --seed
```

5. Install frontend dependencies and build assets:

```bash
npm install
npm run build
```

6. Start the application:

```bash
php artisan serve
```

Then open the URL shown in the terminal.

## Default Seeded Accounts

Use these accounts to log in and test role-specific behavior:

- Admin: `admin@test.com` / `password`
- Manager: `manager@test.com` / `password`
- User: `user@test.com` / `password`

## Important Routes

- `/dashboard` — task summary dashboard
- `/tasks` — task list and management
- `/tasks/create` — create new task (admin/manager only)
- `/tasks/{task}` — view task detail
- `/tasks/{task}/edit` — edit task
- `/users` — manage users (admin only)
- `/profile` — edit authenticated user profile

## Usage Notes

- Admins can manage users and delete any task.
- Managers can create tasks, assign them to regular users, and update tasks they created.
- Regular users can view and update tasks assigned to them.
- Task statuses supported: `pending`, `in_progress`, `completed`.
- Task priorities supported: `low`, `medium`, `high`.

## Running Locally

For development with hot reloading:

```bash
npm run dev
```

For tests:

```bash
php artisan test
```

## Dependencies

- PHP 8.2+
- Laravel Framework 12
- MySQL / SQLite / PostgreSQL
- Tailwind CSS, Vite, Alpine.js

## Notes

- Authentication routes are provided by Laravel Breeze.
- The task manager uses policy-based authorization with `TaskPolicy`.
- Activity logs are recorded for significant task events and user actions.

## License

This project is licensed under the MIT License.
