# Laravel Booking API

A clean, complete Laravel REST API for a booking system — customers register, browse services, and book time slots; admins manage services and bookings.

Built by **Muhammad Naseem**, Full Stack Developer (React, Laravel, Node.js, PHP, WordPress/WooCommerce).
Portfolio: https://mnaseem-portfolio.netlify.app/

## Features
- Token authentication with Laravel Sanctum (register, login, logout, profile)
- Services CRUD (admin creates/updates/deletes, public can browse)
- Bookings: create, list own bookings, cancel, admin status updates
- Slot conflict check — the same service cannot be double-booked at the same date/time
- Form Request validation and API Resources for clean JSON responses
- Seeders with demo services and an admin user
- Feature tests for auth, services and bookings

## Tech Stack
PHP 8.2+, Laravel 11, MySQL, Laravel Sanctum

## Setup
```bash
git clone https://github.com/muhammadnaseem160/laravel-booking-api.git
cd laravel-booking-api
composer install
cp .env.example .env
php artisan key:generate
# set DB credentials in .env, then:
php artisan migrate --seed
php artisan serve
```
API base URL: `http://localhost:8000/api`

Demo admin (after seeding): `admin@example.com` / `password`

## Endpoints
| Method | Endpoint | Auth | Description |
|---|---|---|---|
| POST | /api/register | No | Register a customer |
| POST | /api/login | No | Login, returns token |
| POST | /api/logout | Yes | Logout |
| GET | /api/me | Yes | Current user |
| GET | /api/services | No | List active services |
| GET | /api/services/{id} | No | Service details |
| POST | /api/services | Admin | Create service |
| PUT | /api/services/{id} | Admin | Update service |
| DELETE | /api/services/{id} | Admin | Delete service |
| GET | /api/bookings | Yes | My bookings (admin sees all) |
| POST | /api/bookings | Yes | Create booking |
| GET | /api/bookings/{id} | Yes | Booking details |
| PATCH | /api/bookings/{id}/cancel | Yes | Cancel booking |
| PATCH | /api/bookings/{id}/status | Admin | Update status (pending/confirmed/completed/cancelled) |

## Example: create a booking
```bash
curl -X POST http://localhost:8000/api/bookings \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"service_id":1,"booking_date":"2027-01-10","booking_time":"10:00","notes":"First visit"}'
```

## Project Structure
```
app/Http/Controllers/Api/   Auth, Service and Booking controllers
app/Http/Requests/          Validation rules
app/Http/Resources/         JSON response shaping
app/Models/                 User, Service, Booking
database/migrations/        Tables
database/seeders/           Demo data
routes/api.php              All API routes
tests/Feature/              API feature tests
```

## Tests
```bash
php artisan test
```
