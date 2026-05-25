# TravelSphere 🌍

**TravelSphere** is a premium, full-stack, monolithic travel planning and booking platform built with **Laravel 11**, **Blade**, and **Bootstrap 5**. It features a modern, responsive user experience with curated HSL color themes, smooth micro-animations, glassmorphic UI elements, and a robust backend.

---

## Key Features

### 🌟 Customer Experience
- **Dynamic Search & Filters**: Browse and filter travel destinations, hotels, and holiday packages.
- **Interactive Trip Planner**: Construct and customize multi-day itineraries with a drag-and-drop or checklist feel.
- **Secure Payment Checkout**: Fully integrated Stripe checkout that gracefully falls back to a **Local/Offline Mock Checkout** mode for test runs without internet or real keys.
- **User Dashboard**: Track active bookings, review booking histories, manage wishlists, update notifications, and customize your profile (including avatar upload, address, and phone).
- **PDF Invoice Downloads**: Download professional invoices for confirmed bookings with rupee format displays.
- **Review System**: Share ratings and reviews with media attachments.

### 🛡️ Administrative Portal
- **Dashboard Analytics**: Real-time stats and interactive Chart.js graphs mapping revenue and booking statistics.
- **Resource Management**: Fully functional CRUD management for destinations, hotels, room inventories, holiday packages, and blog posts.
- **Review Moderation**: Approve or delete customer-submitted reviews before they appear publicly.
- **Payment Logs & Audits**: Inspect raw transaction meta-logs, view billing details, and issue instant booking refunds and cancellations.

---

## Quick Setup Instructions

### 1. Prerequisites
- **PHP 8.2+**
- **Composer**
- **XAMPP** (or any local environment running Apache and MySQL)

### 2. Database Configuration
1. Open XAMPP and start **Apache** and **MySQL**.
2. Open phpMyAdmin (`http://localhost/phpmyadmin`) and create a new database named `travelsphere`.
3. In the root of the project, ensure your `.env` configuration file has the correct database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=travelsphere
   DB_USERNAME=root
   DB_PASSWORD=
   ```

### 3. Install Dependencies
Run the following commands in your terminal:
```bash
composer install
npm install
```

### 4. Database Setup & Seeding
Populate the database with tables and dummy travel data:
```bash
php artisan migrate --seed
```

### 5. Storage Symlink
Create the public storage link so uploaded avatars and travel media load correctly:
```bash
php artisan storage:link
```

### 6. Run the Application
Start the development server:
```bash
php artisan serve
```
The website will be accessible at: **[http://localhost:8000](http://localhost:8000)**.

---

## Demo Login Credentials

For testing purposes, you can log in using these seeded accounts:

### 👤 Customer Account
- **Email**: `user@travelsphere.com`
- **Password**: `password`

### 🔑 Administrator Account
- **Email**: `admin@travelsphere.com`
- **Password**: `password`

---

## Local Offline Testing & Mock Checkout

To ensure the application can be fully tested out-of-the-box locally, we have configured robust, zero-configuration local mock testing fallbacks:

### 💳 Stripe Checkout Fallback
- **No API Keys Required**: If `STRIPE_KEY` or `STRIPE_SECRET` in your `.env` remain as placeholder/dummy values, or if your local server has no internet access, the secure checkout page will automatically detect this and switch to **Offline/Local Test Mock Mode**.
- **Simulated Payment**: You can complete the checkout using the pre-filled dummy test card (`4242 4242 4242 4242`) and submit. The application will simulate transaction processing delays and confirm the booking immediately on your local database.

### ✉️ Email Notifications
- **Logged Emails**: All system emails (including **Booking Confirmation** and **Payment Receipt** mailers) use the `log` driver in local development.
- **How to read**: Instead of trying to connect to a real SMTP server, emails are written directly to your local application logs. You can inspect all outbound email messages, headers, and compiled HTML inside the file:
  `storage/logs/laravel.log`
