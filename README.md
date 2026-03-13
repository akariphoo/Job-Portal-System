# Job Portal System (Laravel)

A full-featured Job Portal System built with Laravel.

## Features

### User Roles
- Admin
- Employer
- Recruiter
- Job Seeker

### Authentication
- User registration and login
- Role-based access control
- Secure password hashing

### Job Management
- CRUD jobs
- Job search and filtering
- Job expiration handling

### Application Management
- Apply for jobs with CV upload
- CV keyword screening
- Application status tracking

### Recruiter Features
- Review applications
- Shortlist or reject candidates
- Schedule interviews
- Track interview results

### Interview System
- Online / Offline interviews
- Meeting link support
- Email notifications
- Interview result tracking

### Dashboard & Reports
- User statistics
- Job statistics
- Application analytics
- CSV export reports

### Performance
- Email Queue for background processing
- Laravel Scheduler for job expiration

## Tech Stack

- Laravel 12
- MySQL
- Blade
- Queue (Database driver)

## Installation
# Job Portal System (Laravel)

A full-featured Job Portal System built with Laravel.

## Features

### User Roles
- Admin
- Employer
- Recruiter
- Job Seeker

### Authentication
- User registration and login
- Role-based access control
- Secure password hashing

### Job Management
- CRUD jobs
- Job search and filtering
- Job expiration handling with schedule (php artisan jobs:expire)

### Application Management
- Apply for jobs with CV upload
- CV keyword screening
- Application status tracking

### Recruiter Features
- Review applications
- Shortlist or reject candidates
- Schedule interviews
- Track interview results

### Interview System
- Online / Offline interviews
- Meeting link support
- Email notifications
- Interview result tracking

### Dashboard & Reports
- User statistics
- Job statistics
- Application analytics
- CSV export reports

### Performance
- Email
- Laravel Scheduler for job expiration

## Tech Stack

- Laravel 12
- MySQL
- Blade

## Installation
git clone https://github.com/yourname/job-portal-system-laravel.git
cd job-portal-system-laravel

composer install

cp .env.example .env

php artisan key:generate

php artisan migrate:fresh --seed

npm run build

php artisan serve
