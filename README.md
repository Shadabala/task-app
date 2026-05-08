# Task Management API

Laravel 10 Task Management API with Sanctum authentication, projects, tasks, events, queued listeners, jobs, console command, factories, seeders, and feature tests.

## Requirements

- PHP 8.1+
- Composer
- MySQL
- Laravel 10
- Git

## Setup Instructions

```bash
git clone YOUR_REPOSITORY_URL
cd task-app
composer install
cp .env.example .env
php artisan key:generate

## Setup Instructions
```bash
DB_DATABASE=task_app
DB_USERNAME=root
DB_PASSWORD=

QUEUE_CONNECTION=database

## Run Migration
php artisan migrate --seed

##Run queue worker:
Run queue worker:

##Run tests:
php artisan test

##API Endpoints
```For Projects :
        GET /api/projects
        POST /api/projects
        GET /api/projects/{project}
        PUT /api/projects/{project}
        DELETE /api/projects/{project}

```For Tasks:
        GET /api/tasks
        POST /api/tasks
        GET /api/tasks/{task}
        PUT /api/tasks/{task}
        DELETE /api/tasks/{task}


## Console Command

```Delete old tasks:
    php artisan tasks:cleanup --days=30 --force

Without Force:
    php artisan tasks:cleanup --days=30

    ##Events and Jobs
TaskStatusUpdated event fires when task status becomes completed.
SendTaskStatusNotification queued listener logs notification.
ProcessTaskReport job is dispatched when project show endpoint has ?report=1.

    ##Tests Covered
Authenticated user can create a project.
Non-owner cannot delete a project.
Task creation fails with invalid data.
Event dispatch for completed task.
Job queue dispatch for project report.

Author

Shadab Alam
+919807770015
my.shadabalam@gmail.com
https://shadabalam.in/