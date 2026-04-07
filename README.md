# RideX - Bike Rental System

A full-featured PHP-based bike rental management system with user authentication, admin dashboard, booking management, GPS tracking, and payment integration ready.

## Features

- **User Features**: Register/Login, Browse bikes, Book rentals, Wishlist, Reviews, Dashboard, Invoice download, Live GPS tracking
- **Admin Panel**: Manage bikes, View bookings, Manage users, Revenue stats, Dashboard analytics
- **Payment**: Stripe integration ready (keys configurable)
- **Security**: CSRF protection, password hashing, XSS prevention, session security, PDO prepared statements
- **UI/UX**: Glassmorphism design, Dark mode, Responsive (mobile-first), Toast notifications, Smooth animations

## Tech Stack

- **Backend**: PHP 8+ with PDO
- **Database**: MySQL/MariaDB
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Maps**: Leaflet.js (OpenStreetMap)
- **Calendar**: Flatpickr
- **Payment**: Stripe (ready for integration)

## Project Structure

```
bikerental/
├── config/
│   ├── db.php           # PDO database connection
│   └── env.php          # Environment variable loader
├── includes/
│   ├── header.php       # Navigation component
│   ├── footer.php       # Footer with scripts
│   ├── admin_header.php
│   └── admin_footer.php
├── components/
│   ├── bike-card.php    # Reusable bike card
│   └── map-widget.php   # Leaflet map component
├── api/
│   ├── get_bikes.php
│   ├── get_location.php
│   ├── update_location.php
│   └── toggle_wishlist.php
├── dashboard/
│   ├── index.php        # User dashboard
│   └── download_invoice.php
├── admin/
│   ├── dashboard.php
│   ├── manage_bikes.php
│   ├── edit_bike.php
│   ├── view_bookings.php
│   ├── manage_users.php
│   └── login.php
├── php/
│   ├── process_booking.php
│   ├── logout.php
│   └── db_config.php
├── css/
│   ├── main.css
│   └── admin.css
├── js/
│   ├── main.js
│   └── validation.js
├── sql/
│   └── admin_setup.sql
├── .env                 # Environment variables (DO NOT commit)
├── .gitignore
├── index.php           # Homepage
├── bikes.php           # Bike listing
├── booking.php         # Booking page
├── login.php           # User login
├── register.php        # User registration
└── bike_rental_database.sql
```

## Setup Instructions

### 1. Requirements
- PHP 8.0+
- MySQL/MariaDB
- Web server (Apache/Nginx with PHP)

### 2. Database Setup
- Create a MySQL database named `bike_rental`
- Import `bike_rental_database.sql` via phpMyAdmin or command line:
  ```bash
  mysql -u root -p bike_rental < bike_rental_database.sql
  ```

### 3. Configuration
Copy `.env.example` to `.env` (or rename the provided `.env` file) and update:
```env
DB_HOST=localhost
DB_USER=root
DB_PASSWORD=your_password
DB_NAME=bike_rental

SITE_NAME=RideX
SITE_URL=http://localhost/bikerental
SITE_EMAIL=noreply@ridex.com

# Stripe keys (get from https://dashboard.stripe.com/test/apikeys)
STRIPE_PUBLIC_KEY=pk_test_your_key
STRIPE_SECRET_KEY=sk_test_your_key
```

### 4. Web Server
- **XAMPP**: Place in `C:\xampp\htdocs\bikerental\`
- **WAMP**: Place in `C:\wamp64\www\bikerental\`
- **Linux/Mac**: Place in `/var/www/html/bikerental/` or use built-in server

### 5. Default Login Credentials
| Role  | Username     | Password  |
|-------|--------------|-----------|
| Admin | admin        | admin123  |

### 6. Run (Optional - PHP Built-in Server)
```bash
cd bikerental
php -S localhost:8000
```

## Access URLs

- **Homepage**: http://localhost/bikerental/
- **User Login**: http://localhost/bikerental/login.php
- **User Register**: http://localhost/bikerental/register.php
- **Admin Login**: http://localhost/bikerental/admin/login.php
- **Admin Dashboard**: http://localhost/bikerental/admin/dashboard.php

## API Endpoints

| Endpoint | Method | Description |
|----------|--------|-------------|
| `/api/get_bikes.php` | GET | Get bikes with filters |
| `/api/get_location.php?bike_id=1` | GET | Get bike GPS location |
| `/api/update_location.php` | POST | Update bike location |
| `/api/toggle_wishlist.php` | POST | Toggle wishlist |

## Stripe Integration

1. Get API keys from [Stripe Dashboard](https://dashboard.stripe.com/test/apikeys)
2. Add keys to `.env`:
   ```
   STRIPE_PUBLIC_KEY=pk_test_xxx
   STRIPE_SECRET_KEY=sk_test_xxx
   ```
3. Install Stripe PHP SDK (optional): `composer require stripe/stripe-php`

## Security Notes

- Never commit `.env` or sensitive files
- Always use environment variables for secrets
- Update default admin password in production
- Enable HTTPS for production deployments

## License

MIT License