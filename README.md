# Recipe Book API

A RESTful API built with CakePHP 5 for managing recipes and ingredients. Uses JWT for stateless authentication.

## Setup

**Requirements:** PHP 8.x, Composer

```bash
composer install
cp config/app_local.example.php config/app_local.php
bin/cake migrations migrate
bin/cake server -p 8765
```

## Authentication

All endpoints except `/api/auth/register` and `/api/auth/login` require a Bearer token in the Authorization header.

### Register
```
POST /api/auth/register
```
```json
{
  "username": "alex",
  "email": "alex@example.com",
  "password": "yourpassword"
}
```

### Login
```
POST /api/auth/login
```
```json
{
  "email": "alex@example.com",
  "password": "yourpassword"
}
```
Returns a JWT token to use in subsequent requests.

## Recipes

### Get all recipes
```
GET /api/recipes
Authorization: Bearer <token>
```

### Get a recipe
```
GET /api/recipes/{id}
Authorization: Bearer <token>
```

### Create a recipe
```
POST /api/recipes
Authorization: Bearer <token>
```
```json
{
  "title": "Spaghetti Carbonara",
  "description": "Classic Italian pasta",
  "instructions": "Cook pasta. Mix eggs and cheese. Combine.",
  "ingredients": [
    { "name": "Spaghetti", "amount": "200g" },
    { "name": "Eggs", "amount": "2" }
  ]
}
```

### Update a recipe
```
PUT /api/recipes/{id}
Authorization: Bearer <token>
```

### Delete a recipe
```
DELETE /api/recipes/{id}
Authorization: Bearer <token>
```
