# TeamTask API

A RESTful Task Management API built with **Laravel 13**, **PHP**, **MySQL**, and **Laravel Sanctum**.

TeamTask helps users manage projects and their tasks through structured API endpoints. It includes CRUD operations, input validation, authentication, database relationships, and API resource responses.

## Features

- User authentication using Laravel Sanctum
- Project CRUD operations
- Task CRUD operations
- Project and Task relationships
- Request validation
- API Resources for structured responses
- Task pagination
- Proper HTTP status codes and error responses
- Database migrations, factories, and seeders

## Tech Stack

| Technology | Purpose |
|---|---|
| PHP | Backend language |
| Laravel 13 | Backend framework |
| MySQL | Database |
| Laravel Sanctum | API authentication |
| Eloquent ORM | Database operations |
| Laravel API Resources | API response formatting |
| Postman | API testing |

## Project Structure

```text
teamtask/
├── app/
│   ├── Http/
│   │   ├── Controllers/Api/
│   │   └── Resources/
│   └── Models/
├── database/
│   ├── migrations/
│   ├── factories/
│   └── seeders/
├── routes/
│   └── api.php
├── tests/
├── .env.example
├── composer.json
└── README.md
```

## Getting Started

### 1. Clone the Repository

```bash
git clone <YOUR_REPOSITORY_URL>
cd teamtask
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Configure Environment

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### 4. Configure Database

Update your `.env` file with your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=teamtask
DB_USERNAME=root
DB_PASSWORD=
```

Create the `teamtask` database in MySQL.

### 5. Run Migrations

```bash
php artisan migrate
```

To add sample data:

```bash
php artisan db:seed
```

### 6. Start the Server

```bash
php artisan serve
```

API base URL:

```text
http://127.0.0.1:8000/api
```

## API Endpoints

### Authentication

| Method | Endpoint | Description |
|---|---|---|
| POST | `/register` | Register a new user |
| POST | `/login` | Login user |
| POST | `/logout` | Logout authenticated user |

### Projects

| Method | Endpoint | Description |
|---|---|---|
| GET | `/projects` | Get all projects |
| POST | `/projects` | Create a project |
| GET | `/projects/{id}` | Get project details with tasks |
| PUT | `/projects/{id}` | Update a project |
| DELETE | `/projects/{id}` | Delete a project |

### Tasks

| Method | Endpoint | Description |
|---|---|---|
| GET | `/tasks` | Get all tasks with pagination |
| POST | `/tasks` | Create a task |
| GET | `/tasks/{id}` | Get task details |
| PUT | `/tasks/{id}` | Update a task |
| DELETE | `/tasks/{id}` | Delete a task |

## Example API Requests

### Create a Project

**POST** `/api/projects`

```json
{
  "name": "Website Development",
  "description": "Develop a company website",
  "status": "pending"
}
```

### Create a Task

**POST** `/api/tasks`

```json
{
  "project_id": 1,
  "title": "Create Login API",
  "description": "Implement user login functionality",
  "status": "pending"
}
```

### Example Response

```json
{
  "message": "Project created successfully",
  "data": {
    "id": 1,
    "name": "Website Development",
    "description": "Develop a company website",
    "status": "pending"
  }
}
```

## Database Relationships

- A Project can have multiple Tasks.
- A Task belongs to one Project.
- Eloquent ORM manages these relationships.

```text
Project
   |
   | One-to-Many
   |
  Tasks
```

## Authentication

TeamTask uses Laravel Sanctum for API token authentication.

Authenticated API requests use the following header:

```text
Authorization: Bearer YOUR_ACCESS_TOKEN
Accept: application/json
```

## Testing

Run the test suite:

```bash
php artisan test
```

## Git Workflow

This project follows a feature-based Git workflow.

```text
main
  |
develop
  |
feature branches
```

- `main`: Stable production-ready code.
- `develop`: Integration branch for ongoing development.
- `feature/*`: Individual feature development.
- `fix/*`: Bug fixes.
- `docs/*`: Documentation updates.

Changes are integrated through Pull Requests and tested before merging.

## Future Improvements

- Role-based access control
- User-specific project authorization
- Advanced filtering and searching
- More feature and API tests
- API documentation with Swagger/OpenAPI
- CI/CD using GitHub Actions

## Author

**Rajesh Kayal**

- GitHub: https://github.com/rajesh-kayal-dev
- LinkedIn: https://www.linkedin.com/in/rajesh110/
