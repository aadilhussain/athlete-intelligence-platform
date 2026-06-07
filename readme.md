# Athlete Intelligence Platform

A full-stack athlete management platform built from scratch using Advanced PHP, PostgreSQL, React.js and Docker.

## Features

- Custom MVC Framework
- PSR-4 Autoloading
- Dependency Injection Container
- Custom Router
- Middleware System
- Authentication & Authorization
- Role Based Access Control
- PostgreSQL Database
- Repository Pattern
- Service Layer Architecture
- REST APIs
- React Frontend
- Docker Environment
- GitHub Actions CI/CD

## Tech Stack

Backend
- PHP 8.5
- PostgreSQL
- Composer

Frontend
- React
- Vite
- Axios

Infrastructure
- Docker
- Nginx
- Redis

Architecture
- MVC
- SOLID Principles
- Design Patterns

## Local Development

Backend API:

```bash
cd backend
cp .env.example .env
php -S 127.0.0.1:8001 -t public
```

Frontend UI:

```bash
cd frontend
npm install
npm run dev
```

Open `http://127.0.0.1:5173/` for the React dashboard. The Vite dev server proxies `/api` requests to `http://127.0.0.1:8001`.

## Current API Endpoints

- `GET /` - API health response
- `GET /api/athletes` - list athletes, with optional `?search=`
- `GET /api/athletes/{id}` - show one athlete
- `POST /api/athletes` - create an athlete
