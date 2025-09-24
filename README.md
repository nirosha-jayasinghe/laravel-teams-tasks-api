# Laravel API Project

This is a Laravel 12 API project that implements:

- **Authentication** via Laravel Sanctum
- **Roles:** Admin, Manager, User
- **Teams:** Admins can create teams and assign users
- **Tasks:** Create, assign, update, and track tasks
- **Notifications:** Database notifications when a task is assigned

---

## Requirements

- PHP 8.1+
- Composer
- MySQL
- Laravel 12

---

## Setup

Clone the repository:

```bash

git clone https://github.com/nirosha-jayasinghe/laravel-teams-tasks-api.git

cd laravel-teams-tasks-api

composer install

cp .env.example .env

php artisan key:generate

php artisan migrate

php artisan db:seed

php artisan serve

```

---

## API Endpoints

| Endpoint                 | Method | Description                                       |
| ------------------------ | ------ | ------------------------------------------------- |
| `/api/register`          | POST   | Register a new user                               |
| `/api/login`             | POST   | Login user and get token                          |
| `/api/teams`             | POST   | Create team (Admin only)                          |
| `/api/teams/assign` | POST   | Assign user to team (Admin only)                  |
| `/api/tasks`             | GET    | List tasks (Admin: all, Manager: team, User: own) |
| `/api/tasks`             | POST   | Create task (Manager/Admin)                       |
| `/api/tasks/{id}`        | PUT    | Update task (Admin or task owner)                 |
| `/api/tasks/{id}/status` | PATCH  | Update task status (task owner)                   |
| `/api/notifications`     | GET    | Get user notifications                            |

