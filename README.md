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
- Public demo mode with separate, temporary tasks for each visitor

## Technologies

- PHP 8.4
- PostgreSQL 17
- HTML5
- CSS3
- JavaScript
- Docker
- Apache (production image)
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

## Deployment

`Dockerfile.production` builds an image for [Render](https://render.com).
See [DEPLOYMENT.md](DEPLOYMENT.md) for step-by-step instructions.

In production, TaskHub always runs as a public demo: visitors see only
their own tasks, which are deleted after 24 hours. The local Docker Compose
environment keeps your tasks permanently and has no such limits.

## Project Structure

- `public/` - Application pages and styles
- `src/` - Database connection, sessions and helper functions
- `bin/init-db.php` - Production database initialization
- `schema.sql` - Database structure
- `schema.demo.sql` - Additional structure for the public demo
- `Dockerfile` - Local PHP environment
- `compose.yaml` - Local container configuration
- `Dockerfile.production` - Production image
- `docker/apache.conf` - Production web server configuration

## Project Purpose

This project was developed as a hands-on learning exercise
to practice PHP, PostgreSQL, CRUD operations, database
integration and web development fundamentals.

## Scope

Learning project without user authentication. The local environment is for
personal use on your own computer. The production image is only a public demo:
it is not intended for storing real or personal data.

## Author

Zade Coku