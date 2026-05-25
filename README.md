\# Minimart Secure Web Application



A secure Laravel 10 e-commerce inventory system built for IKB21503 Secure Software Development.



\## Security Features

\- CSRF Protection enabled on all forms

\- bcrypt Password Hashing

\- Role-Based Access Control (Admin / User)

\- Input Validation on all forms

\- SQL Injection prevention via Eloquent ORM

\- XSS Prevention via Blade templating

\- Audit Logging for security events

\- UUID-based file upload renaming

\- Secure session management with timeout



\## Installation

1\. Clone the repository

2\. Run `composer install`

3\. Copy `.env.example` to `.env`

4\. Run `php artisan key:generate`

5\. Configure database in `.env`

6\. Run `php artisan migrate`

7\. Run `php artisan serve`



\## Framework

\- Laravel 10 (PHP 8.1)

\- MariaDB / MySQL

\- Tailwind CSS



\## Team

IKB21503 SSD Project — UniKL MIIT 2025/2026

