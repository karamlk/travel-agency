# Travel Agency Management System

<p align="center">
  <b>Full-stack travel agency platform — Laravel REST API backend with React admin dashboard</b>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-11-red?style=for-the-badge&logo=laravel">
  <img src="https://img.shields.io/badge/PHP-8%2B-blue?style=for-the-badge&logo=php">
  <img src="https://img.shields.io/badge/React-Frontend-61DAFB?style=for-the-badge&logo=react">
  <img src="https://img.shields.io/badge/MySQL-Database-orange?style=for-the-badge&logo=mysql">
  <img src="https://img.shields.io/badge/Auth-Sanctum-green?style=for-the-badge">
  <img src="https://img.shields.io/badge/License-MIT-yellow?style=for-the-badge">
</p>

---

## Overview

A full-stack travel agency management system built with Laravel (API backend) and React (admin dashboard). Allows travel agencies to manage travels, tours, and bookings with role-based access control, analytics, and email notifications.

---

## Live Deployment

- **Frontend Dashboard (Netlify):** [https://travel-agency-n8cd.netlify.app/](https://travel-agency-n8cd.netlify.app/)
- **Backend API (Render):** [https://travel-agency-api-z8hz.onrender.com](https://travel-agency-api-z8hz.onrender.com)
- **API Base URL (`v1`):** `https://travel-agency-api-z8hz.onrender.com/api/v1`
- **API Documentation (Swagger UI):** [Explore the API](https://karamlk.github.io/travel-agency/)
- **Database:** Managed MySQL hosted on Clever Cloud, connected to the Laravel API on Render.

> **Note:** If the backend API has been idle, the first request may take a few moments to spin up on Render.

---

## Architecture

**Backend:** RESTful API with role-based access (Admin/Customer) using Laravel Sanctum. UUID-based resource identification for all entities prevents sequential ID enumeration.

**Frontend:** React admin dashboard with Context API state management, axios interceptors for token handling, and protected routes. Real-time toast notifications via React Toastify.

**Deployment:** Frontend hosted on Netlify, Laravel 11 backend deployed on Render (`VITE_API_URL` pointing to `/api/v1`), and MySQL database hosted on Clever Cloud.

---

## Features

### Admin Dashboard
- Travel and tour management (create, view, edit, delete)
- Booking management — view and confirm customer bookings
- Refund management — view, update, and track refund requests
- Analytics — top countries, top customers, refund reasons, sales summary
- Dashboard overview with key metrics

### Customer API
- Browse travels and tours
- Book and cancel tours
- Request refunds
- Rate tours

### General
- Role-based access control (Admin vs Customer)
- Email notifications for bookings, cancellations, and refunds via Mailtrap

---

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | Laravel 11 |
| Database | MySQL, Eloquent ORM |
| Auth | Laravel Sanctum |
| Email | Mailtrap |
| Frontend | React, React Router DOM |
| Styling | TailwindCSS |
| HTTP | Axios |
| Notifications | React Toastify |
| Icons | Lucide-react |
| API Testing | Postman |
| Deployment | Netlify (Frontend), Render (Backend), Clever Cloud (MySQL) |

---

## Installation

### 1. Clone

```bash
git clone https://github.com/karamlk/travel-agency.git
cd travel-agency
```

### Backend Setup

```bash
cd backend
composer install
cp .env.example .env
```

Edit `.env` with your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

```bash
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

### Frontend Setup

Set your environment variable (`VITE_API_URL=http://localhost:8000/api/v1` for local development, or `https://travel-agency-api-z8hz.onrender.com/api/v1` for the hosted API) before starting the dev server:

```bash
cd frontend
npm install
npm run dev
```

- Backend API: `http://localhost:8000`
- Frontend Dashboard: `http://localhost:5173`

Login using the default admin credentials from the seeder (see `DatabaseSeeder.php`).

---

## Preview

### Login Page
![Login Page](./assets/screenshots/login.png)

### Dashboard Overview
![Dashboard Overview](./assets/screenshots/dashboard.png)

### Travels Management
![Travels Page](./assets/screenshots/travels.png)

### Bookings Management
![Bookings Page](./assets/screenshots/bookings.png)

---

## API Documentation

Explore the interactive API reference:

**[Travel Agency API — Swagger UI](https://karamlk.github.io/travel-agency/)**

The documentation is built using OpenAPI 3.0.3 and includes:

- API endpoints, HTTP methods, and request parameters.
- Request body schemas and JSON examples.
- Bearer-token authentication requirements.
- Response schemas, status codes, and response examples.

The OpenAPI specification is available at:

`backend/docs/openapi.yaml`

You can also import the Postman collection for manual API testing:

`backend/postman/Travel-Agency.postman_collection.json`

All protected endpoints require:

```http
Authorization: Bearer {token}
```
