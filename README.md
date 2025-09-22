# Task Management REST API

A Laravel-based REST API for managing tasks and categories with MySQL database.

## Setup Instructions

### Prerequisites
- PHP 8.1+
- Composer
- MySQL 8.0+
- Laravel 10+

### Installation
1. Clone the repository
2. Install dependencies: `composer install`
3. Copy environment file: `cp .env.example .env`
4. Configure database in `.env` file
5. Generate application key: `php artisan key:generate`
6. Run migrations: `php artisan migrate`
7. Seed database: `php artisan db:seed CategorySeeder`
8. Start server: `php artisan serve`

### Database Schema
- **Categories**: id, name, color, timestamps
- **Tasks**: id, title, description, category_id (FK), priority (enum), completed (boolean), image_url, timestamps

## API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/tasks` | List all tasks |
| GET | `/api/tasks/{id}` | Get specific task |
| POST | `/api/tasks` | Create new task |
| PATCH | `/api/tasks/{id}/toggle` | Toggle task completion |
| GET | `/api/categories` | List all categories |

## Example API Calls

- **Postman Collection**: You can find all endpoints with examples in the following postman collection link:  
  https://documenter.getpostman.com/view/10316702/2sB3HtGcrb
