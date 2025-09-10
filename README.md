# News Aggregator Backend

## Overview

A Laravel-based backend API for aggregating news from multiple sources, storing articles in PostgreSQL, and providing user authentication and preferences.

## Features

-   User authentication (register, login, logout, profile)
-   User preferences
-   Fetch and view articles
-   RESTful API under version `v1`
-   Docker-ready for easy local setup

## Tech Stack

-   PHP + Laravel
-   PostgreSQL
-   Sanctum for authentication
-   Docker & Docker Compose

## Installation (Local)

```bash
# Clone repo
git clone https://github.com/yourusername/news-aggregator-backend.git
cd news-aggregator-backend

# Copy environment file
cp .env.example .env

# Install PHP dependencies
composer install

# Generate app key
php artisan key:generate
```

## Database

Update .env with your PostgreSQL credentials:

```
DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=news_aggregator
DB_USERNAME=postgres
DB_PASSWORD=postgres
```

## Docker

```
# Build and start containers
docker-compose up -d --build

# Run migrations inside app container
docker-compose exec app php artisan migrate

# Seed database (optional)
docker-compose exec app php artisan db:seed
```
API is available at http://localhost:8000/api/v1.


# API Documentation (Scribe)
Scribe generates beautiful, interactive API docs.

Generate Docs
```
# Run Scribe to generate docs
php artisan scribe:generate

```

View Docs

Docs are generated in /public/docs/index.html. Open in a browser:

```
http://localhost:8000/docs
```
_Scribe automatically documents all routes, request parameters, and responses based on your PHPDoc annotations._

# Running Tests

```
docker-compose exec app php artisan test
```

# Future Improvements

- Redis caching for fast API responses
- Real-time updates via WebSockets
- User subscriptions to favorite categories or sources
- Improved duplicate detection with title similarity
