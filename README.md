# Event Booking System (Laravel Backend)

## Project Overview

This project is an Event Booking System Backend API developed using Laravel.

The system allows organizers to create events and tickets, customers to book tickets, and simulate payments with notifications and role-based access control.

Features implemented using Laravel best practices:
- RESTful API Design
- Laravel Sanctum Authentication
- Role-Based Access Control (RBAC)
- Custom Middleware
- Service Layer Architecture
- Notifications & Queues
- Automated Testing

--------------------------------------------------

## Features

Authentication
- User Registration
- Login / Logout
- Authenticated User API

Roles
- Admin
- Organizer
- Customer

Event Management
- Create Event
- Update Event
- Delete Event
- View Events

Ticket Management
- Create Tickets
- Update Tickets
- Delete Tickets

Booking System
- Book Ticket
- Cancel Booking
- Prevent Double Booking Middleware

Payment System
- Mock Payment Processing
- Booking Confirmation
- Payment Tracking

Notifications
- Booking confirmation notification using queues

Testing
- Feature Tests
- Unit Tests
- Edge Case Testing

--------------------------------------------------

## Tech Stack

PHP 8+
Laravel
MySQL
Laravel Sanctum
PHPUnit
Postman

--------------------------------------------------

## Installation & Setup

1. Clone Repository

git clone <repository-url>
cd event-booking

--------------------------------------------------

2. Install Dependencies

composer install

--------------------------------------------------

3. Environment Setup

Copy environment file:

cp .env.example .env

Generate application key:

php artisan key:generate

--------------------------------------------------

4. Configure Database

Update .env file:

DB_DATABASE=event_booking
DB_USERNAME=root
DB_PASSWORD=

--------------------------------------------------

5. Run Migrations & Seed Data

php artisan migrate:fresh --seed

Seeded Data:
- 2 Admin Users
- 3 Organizers
- 10 Customers
- 5 Events
- 15 Tickets
- 20 Bookings

--------------------------------------------------

6. Install Sanctum

php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
php artisan migrate

--------------------------------------------------

7. Run Application

php artisan serve

API Base URL:
http://127.0.0.1:8000/api

--------------------------------------------------

## Authentication Flow

1. Register user
2. Login user
3. Copy token
4. Add header:

Authorization: Bearer {token}

--------------------------------------------------

## Queue Setup (Notifications)

Run queue worker:

php artisan queue:work

--------------------------------------------------

## Running Tests

Run all tests:

php artisan test

--------------------------------------------------

## Project Structure

app/
 ├── Http/Controllers/Api
 ├── Middleware
 ├── Models
 ├── Services
 ├── Notifications

database/
 ├── factories
 └── seeders

tests/
 ├── Feature
 └── Unit

--------------------------------------------------

## Middleware Implemented

- RoleMiddleware
- PreventDoubleBooking
- Sanctum Authentication

--------------------------------------------------
