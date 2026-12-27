# TaskHub

A simple and responsive personal task management application
built with PHP and PostgreSQL.

## Features

- Create, edit and delete tasks
- Complete and reopen tasks
- Task priority management
- Filter tasks by status
- Task statistics dashboard
- Responsive user interface
- Server-side input validation
- CSRF protection
- PDO prepared statements

## Technologies

- PHP 8.4
- PostgreSQL 17
- HTML5
- CSS3
- JavaScript
- Docker
- Git

## Getting Started

1. Clone the repository.
2. Copy `.env.example` to `.env`.
3. Set your local database password.
4. Start Docker Desktop.
5. Run the following command:

```bash
docker compose up --build -d
```

6. Open http://localhost:8000.

## Stop the application

```bash
docker compose stop
```

## Project Structure

- `public/` - Application pages and styles
- `src/` - Database connection and helper functions
- `schema.sql` - Database structure
- `Dockerfile` - PHP environment
- `compose.yaml` - Container configuration

## Project Purpose

This project was developed as a hands-on learning exercise
to practice PHP, PostgreSQL, CRUD operations, database
integration and web development fundamentals.

## Scope

Local learning project without user authentication.
Not intended for public production deployment.

## Author

Zade Coku