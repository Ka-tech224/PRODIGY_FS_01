# Solostack Secure Auth

A secure user authentication application built with Laravel 13, PHP, Tailwind CSS 4, and MariaDB.

Developed as **Task FS-01 – Secure User Authentication** for the Prodigy InfoTech Full-Stack Web Development Internship.

## Features

- User registration with input validation.
- Secure password hashing.
- User login and logout.
- Remember Me functionality.
- Forgot password and password reset.
- Password reset token validation and expiration.
- Login rate limiting to help prevent brute-force attacks.
- Protected dashboard for authenticated users.
- Session regeneration after authentication.
- CSRF protection.
- Responsive authentication interface.
- Automated feature and unit tests.

## Technology Stack

| Technology      | Purpose                    |
| --------------- | -------------------------- |
| PHP 8.5+        | Backend language           |
| Laravel 13      | PHP framework              |
| MariaDB / MySQL | Database                   |
| Tailwind CSS 4  | Styling                    |
| Vite            | Frontend asset compilation |
| PHPUnit         | Automated testing          |

## Requirements

- PHP 8.5 or compatible Laravel 13 PHP version.
- Composer.
- Node.js and npm.
- MariaDB or MySQL.
- PHP extensions required by Laravel, including PDO MySQL.

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/Ka-tech224/PRODIGY_FS_01.git
cd PRODIGY_FS_01
```

### 2. Install dependencies

```bash
composer install
npm ci
```

### 3. Configure environment

```bash
cp .env.example .env
```

Update your `.env` file with your own database credentials:

```env
APP_NAME="Solostack Secure Auth"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password

MAIL_MAILER=log
```

Create the database before proceeding.

### 4. Generate application key

```bash
php artisan key:generate
```

### 5. Run database migrations

```bash
php artisan migrate
```

### 6. Build frontend assets

```bash
npm run build
```

### 7. Start the application

```bash
php artisan serve
```

Visit:

http://localhost:8000

## Password Reset Email Configuration

The default development configuration uses Laravel's `log` mailer.

Password reset email content is written to the application log rather than delivered to an actual inbox.

To enable real email delivery, configure a supported SMTP or email provider in your environment settings.

Never commit real email credentials.

## Running Tests

Run the complete automated test suite:

```bash
php artisan test
```

### Current Test Coverage

The project currently has **23 passing tests and 79 assertions**.

Tests cover:

- Registration and password hashing.
- Duplicate email rejection.
- Login and invalid credentials.
- Remember Me functionality.
- Logout and protected dashboard access.
- Password reset requests.
- Valid, invalid, and expired reset tokens.
- Login rate limiting.

## Security Considerations

- Passwords are stored using Laravel's hashing functionality.
- Authentication sessions are regenerated after login.
- CSRF protection is enabled for web forms.
- Login attempts are rate-limited.
- Password reset tokens are validated and expire.
- Sensitive environment configuration is excluded from version control.

For production deployment, configure HTTPS, disable debug mode, use secure session cookies, and configure a real email delivery provider.

## Project Structure

```text
app/
  Http/
    Controllers/Auth/
    Requests/Auth/
  Models/

config/
database/
  migrations/
resources/
  css/
  js/
  views/
routes/
  web.php
tests/
  Feature/
  Unit/
```

## Internship Information

**Organization:** Prodigy InfoTech
**Program:** Full-Stack Web Development Internship
**Task:** FS-01 – Secure User Authentication
**Developer:** Ka-tech224

## License

No separate license has been assigned to this project yet.
