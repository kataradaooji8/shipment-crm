# Shipment CRM Laravel

## Overview
This project implements a Shipment Status Updater API for a logistics system using Laravel best practices.

## Features
- Register, Login, Logout
- Email Verification (MustVerifyEmail)
- Password Reset (broker)
- Token Expiry (custom)
- Refresh Token system
- Role-based middleware

## Setup
composer install
cp .env.example .env
php artisan key:generate

# Configure DB (MySQL recommended)
php artisan migrate

# Queue (database driver)
php artisan queue:table
php artisan migrate
php artisan queue:work

php artisan serve

## Endpoints
POST /api/register
POST /api/login
POST /api/logout
POST /api/refresh-token
POST /api/forgot-password
POST /api/reset-password

# Protected (verified )
PATCH /api/shipments/{id}/status

# Protected role:admin (option)

## Email Notification
- Sent only when status changes to delivered
- Processed asynchronously via queue
- Does not block API

## Indexing Strategy
Shipments:
- status
- updated_at
- email
- (status, updated_at)

Audit Logs:
- shipment_id
- created_at
- changed_by
- (shipment_id, created_at)

## Allowed Statuses
pending, in_transit, out_for_delivery, delivered, failed

## Business Rules
- Status can only move forward
- Enforced at model level

## Bug Fix Summary
- Null check using findOrFail
- Validation via FormRequest
- Removed duplicate queries
- Added transactions
- Added locking
- Async email
- Error handling

## Production Handling
- Queue monitoring
- Alerts setup
- Failed job recovery
- Supervisor auto-restart

## Conclusion
This system is scalable, reliable, and production-ready.