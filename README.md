# 📖 Blog API (Laravel + JWT)

<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-mark/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-mark-cmyk-red.svg" width="120" alt="Laravel Logo">
</p>

## 🚀 Overview

This project is a RESTful Blog API built with Laravel and JWT authentication.  
It supports user authentication, post management, and comment functionality with proper authorization and validation layers.

The API follows a clean architecture pattern using Controllers, Services, Form Requests, API Resources, and Policies to ensure maintainability and scalability.

---

## 🏗️ Architecture

The project is structured using separation of concerns:

- **Controllers** → Handle HTTP requests and responses
- **Services** → Contain business logic
- **Form Requests** → Handle validation
- **API Resources** → Format JSON responses
- **Policies** → Handle authorization (Post update/delete)
- **JWT Authentication** → Secures protected routes

---

## 🔐 Authentication (JWT Based)

All protected routes use:

### Endpoints

| Method | Endpoint | Description |
|--------|----------|------------|
| POST | `/api/auth/register` | Register new user |
| POST | `/api/auth/login` | Login user |
| POST | `/api/auth/logout` | Logout authenticated user |
| GET | `/api/auth/me` | Get current authenticated user |

Authentication is powered by **JWT (tymon/jwt-auth)**.

---

## 📝 Posts Module

Authenticated users can manage blog posts.

### Features

- Create Post
- View All Posts
- View Single Post
- Update Own Post (Policy Protected)
- Delete Own Post (Policy Protected)

### Post Fields

- `title`
- `slug`
- `content`
- `published_at`
- `author`
- `created_at`

### Endpoints

| Method | Endpoint | Description |
|--------|----------|------------|
| GET | `/api/posts` | Get all posts |
| POST | `/api/posts` | Create post |
| GET | `/api/posts/{id}` | Get single post |
| PUT | `/api/posts/{id}` | Update post |
| DELETE | `/api/posts/{id}` | Delete post |

---

## 💬 Comments Module

Users can comment on posts.

### Features

- Add comment to post (Authenticated)
- Fetch comments for a post (Public)
- Delete comment (Authenticated)

### Endpoints

| Method | Endpoint | Description |
|--------|----------|------------|
| GET | `/api/posts/{post}/comments` | Get post comments |
| POST | `/api/posts/{post}/comments` | Add comment |
| DELETE | `/api/comments/{id}` | Delete comment |

Comments are tied to:
- A specific post
- The authenticated user

---

## 🔄 Authorization

Post updates and deletions are protected using Laravel Policies:

- Only the post owner can update
- Only the post owner can delete

---

## 📦 Installation

1. Clone the repository

```bash
git clone <your-repo-url>
