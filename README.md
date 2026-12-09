
# Task Manager

A simple web-based Task Manager developed using Laravel, PostgreSQL and Bootstrap 4 as part of the youbloom Laravel Developer Internship technical assessment.

## Project Overview

The application allows users to create, view, update, delete and manage tasks through a simple and responsive user interface.

The project follows Laravel's MVC architecture and uses Eloquent ORM for database operations.

## Technologies Used

- PHP 8.4
- Laravel 13
- PostgreSQL
- Bootstrap 4.6
- Blade Templates
- Eloquent ORM
- PHPUnit
- Git and GitHub

## Features

### Core Features

- Create new tasks.
- View all tasks.
- Edit existing tasks.
- Delete tasks with a confirmation modal.
- Toggle task status between Pending and Completed.
- Display task creation dates.
- Validate user input.
- Visually distinguish completed and pending tasks.
- Display success and validation messages.

### Bonus Features

- Case-insensitive task search by title.
- Filter tasks by status.
- Pagination with five tasks per page.
- Automated feature tests.
- Responsive user interface.

## Installation and Setup

### Prerequisites

Make sure the following are installed:

- PHP 8.4 with PostgreSQL extensions
- Composer
- PostgreSQL
- Git

### 1. Clone the Repository

```bash
git clone https://github.com/FAXU-777/youbloom-task-manager.git
cd youbloom-task-manager
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Configure the Environment

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Create the Database

Create a PostgreSQL database named:

```sql
CREATE DATABASE youbloom_db;
```

Update the database configuration in the `.env` file:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=youbloom_db
DB_USERNAME=postgres
DB_PASSWORD=
```

Replace the username and password with your PostgreSQL credentials.

### 5. Run Database Migrations

```bash
php artisan migrate
```

### 6. Start the Application

```bash
php artisan serve
```

Open the following URL in your browser:

http://127.0.0.1:8000

Bootstrap is loaded through a CDN, so an internet connection is required to load the interface styling and modal scripts.

## Database Structure

The application uses a `tasks` table.

| Column | Description |
|--------|-------------|
| id | Unique task identifier |
| title | Required task title |
| description | Optional task description |
| status | Pending or Completed |
| created_at | Task creation timestamp |
| updated_at | Last modification timestamp |

## Project Structure

- `app/Models/Task.php` - Task model and database interaction.
- `app/Http/Controllers/TaskController.php` - Application logic and CRUD operations.
- `resources/views/tasks/` - Task management pages.
- `resources/views/layouts/` - Shared application layout.
- `routes/web.php` - Application routes.
- `database/migrations/` - Database schema.
- `tests/Feature/TaskTest.php` - Automated feature tests.

## Validation

The application validates task information on the server:

- Title is required and cannot exceed 255 characters.
- Description is optional.
- Status is required and must be Pending or Completed.

Laravel's CSRF protection is used for form submissions.

## Automated Testing

The project includes automated feature tests for task management functionality.

To run the tests, first create a separate PostgreSQL database:

```sql
CREATE DATABASE youbloom_test;
```

Create a testing environment file:

```bash
cp .env .env.testing
```

Update the database name inside `.env.testing`:

```env
DB_DATABASE=youbloom_test
```

Ensure the testing environment uses the separate test database before running the tests.

```bash
php artisan config:clear
php artisan test
```

A separate testing database is used to prevent tests from modifying application data.

## Implementation Approach

The application was developed using Laravel's MVC architecture to separate database operations, application logic and user interface components.

Eloquent ORM handles database operations, Blade templates render the interface, and Bootstrap 4 provides responsive styling.

Laravel resource routes are used for CRUD operations, with an additional PATCH route for toggling task status.

Git was used throughout development to maintain a history of implementation changes.

## Assumptions

- The application is designed as a single-user task manager.
- User authentication is outside the scope of this assessment.
- Tasks have two possible statuses: Pending and Completed.
- Newly created tasks are displayed first.
- Pagination displays five tasks per page.
- Drag-and-drop task ordering is not implemented.

## Author

Nika Pakhuridze

Computer Science Undergraduate Student

Kutaisi International University

Developed for the youbloom Laravel Developer Internship technical assessment.
