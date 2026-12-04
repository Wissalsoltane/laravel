# Laravel XSS Security Lab

## 1. Project Overview

Laravel XSS Security Lab is an educational web application developed using the Laravel framework to demonstrate Cross-Site Scripting (XSS) vulnerabilities and understand how they can be prevented.

The application provides two modes: a vulnerable mode and a secure mode, allowing users to compare unsafe and safe handling of user input.

This project is designed for cybersecurity learning and practical web security demonstrations.

## 2. Features

### Vulnerable Mode
- Accepts user input through a search form.
- Displays user input as raw HTML.
- Demonstrates how an attacker can inject malicious HTML or JavaScript.
- Includes practical XSS demonstrations:
  - Alert Popup.
  - Website Defacement.
  - Browser Redirection.

### Secure Mode
- Displays user input as plain text using Laravel's automatic HTML escaping.
- Prevents injected HTML and JavaScript from being interpreted by the browser.
- Demonstrates a safer approach to handling user input.

### Security Components
- Custom Security Headers Middleware.
- Content Security Policy (CSP) configuration.
- Protection-related HTTP security headers.

**Note:** The Security Headers middleware is implemented but is not currently enabled in the application configuration.

## 3. Technologies Used

- PHP 8.3+
- Laravel 13
- HTML5
- CSS3
- JavaScript
- Blade Template Engine
- SQLite
- Laragon

## 4. Requirements

Before installing the project, make sure you have:

- Laragon
- PHP 8.3 or later
- Composer
- SQLite PHP extension enabled

## 5. Installation and Setup (Laragon)

### Step 1: Extract the Project

Extract the project into the Laragon `www` directory.

Example:

```text
C:\laragon\www\laravel-xss-lab
```

### Step 2: Open the Project

Open Laragon Terminal and navigate to the project directory:

```bash
cd C:\laragon\www\laravel-xss-lab
```

### Step 3: Install Dependencies

Run:

```bash
composer install
```

### Step 4: Configure Environment

Create the `.env` file from the example configuration:

```bash
copy .env.example .env
```

Keep the SQLite database configuration:

```env
DB_CONNECTION=sqlite
```

### Step 5: Generate Application Key

```bash
php artisan key:generate
```

### Step 6: Run Database Migrations

```bash
php artisan migrate
```

This creates the required Laravel database tables.

### Step 7: Start the Application

```bash
php artisan serve
```

Open your browser and visit:

http://127.0.0.1:8000

## 6. How to Use the Application

1. Open the application in your browser.
2. Select **Vulnerable** to demonstrate XSS behavior.
3. Enter normal text or use the demonstration buttons.
4. Observe how injected content is interpreted by the browser.
5. Select **Secure** to compare the protected behavior.
6. Repeat the same tests and observe how the input is displayed as plain text.

## 7. Project Structure

```text
laravel-xss-lab/
├── app/
│   └── Http/
│       ├── Controllers/
│       │   └── SearchController.php
│       └── Middleware/
│           └── SecurityHeaders.php
├── database/
│   ├── migrations/
│   └── database.sqlite
├── public/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── script.js
├── resources/
│   └── views/
│       └── search.blade.php
├── routes/
│   └── web.php
├── .env.example
├── artisan
├── composer.json
└── README.md
```

## 8. Security Notice

This application intentionally includes a vulnerable mode for educational purposes.

It should only be executed in a local, isolated testing environment.

Do not deploy the vulnerable mode on a public production server or use it against websites without authorization.

## 9. Author

**Wissal Soltane**

GitHub: https://github.com/Wissalsoltane

---

*Academic Cybersecurity Project – Laravel XSS Demonstration Lab.*

