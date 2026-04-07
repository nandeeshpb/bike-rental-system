# RideX - Bike Rental System (Production-Level)

## Quick Setup Guide (Updated)

### 1. Database Setup (Recommended)

**Option A - Using the Installer:**
Simply visit: http://localhost/bikerental/install.php

This will automatically:
- Create the `bike_rental` database
- Create all required tables with proper schema
- Create admin user (username: `admin`, password: `admin123`)
- Add 25 sample bikes with online images
- Add 8 pickup locations
- Add GPS locations for tracking

**Option B - Using phpMyAdmin:**
1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Create a database named `bike_rental`
3. Import `bike_rental_database.sql`

**Option C - Manual Import:**
```bash
# Import the upgraded database schema
mysql -u root -p < bike_rental_database.sql
```

### 2. Configuration (Environment Variables)
Copy `.env.example` to `.env` and update the values:
```bash
# Copy and edit .env file
DB_HOST=localhost
DB_USER=root
DB_PASSWORD=your_password_here
DB_NAME=bike_rental
```
Or edit `.env` directly:
```php
// config/db.php now uses environment variables from .env
// No manual editing needed - just set values in .env file
```

### 3. Web Server
Place the project in your web server root:
- **XAMPP**: `C:\xampp\htdocs\bikerental\`
- **WAMP**: `C:\wamp64\www\bikerental\`
- **MAMP**: `/Applications/MAMP/htdocs/bikerental/`

### 4. Access
- **Frontend**: http://localhost/bikerental/
- **User Login**: http://localhost/bikerental/login.php
- **User Register**: http://localhost/bikerental/register.php
- **Admin Login**: http://localhost/bikerental/admin/login.php
- **Admin Dashboard**: http://localhost/bikerental/admin/dashboard.php (must be logged in)

### 5. Default Credentials
| Role  | Username/Email     | Password  |
|-------|---------------------|-----------|
| Admin | admin             | admin123  |
| User  | (self-register)   | (your choice) |

---

## Project Structure
```
bikerental/
├── config/
│   └── db.php                    # PDO database connection + helpers
├── includes/
│   ├── header.php                # Glassmorphism navbar component
│   └── footer.php                # Footer + Leaflet + Flatpickr scripts
├── components/
│   ├── bike-card.php             # Reusable bike card component
│   └── map-widget.php            # Leaflet.js map component
├── api/
│   ├── toggle_wishlist.php       # AJAX wishlist toggle
│   ├── get_location.php          # Get bike GPS location
│   ├── update_location.php       # Update bike GPS location
│   └── get_bikes.php             # JSON API for bikes
├── dashboard/
│   ├── index.php                 # User dashboard (bookings, wishlist, tracking, reviews)
│   └── download_invoice.php      # Generate invoice HTML
├── admin/
│   ├── dashboard.php             # Admin overview + stats
│   ├── manage_bikes.php          # Add/delete bikes
│   ├── edit_bike.php             # Edit bike details
│   ├── view_bookings.php         # Manage all bookings
│   └── manage_users.php          # View/delete users
├── css/
│   └── main.css                  # Full CSS (glassmorphism, dark mode, responsive)
├── js/
│   └── main.js                   # Dark mode, filters, toast, wishlist, tracking, flatpickr
├── php/
│   ├── process_booking.php       # Booking handler
│   └── logout.php                # Session destroy
├── index.php                     # Homepage
├── bikes.php                     # Bike listing
├── booking.php                   # Booking page
├── login.php                     # Login (CSRF protected)
├── register.php                  # Registration
├── database.sql                  # Original schema
└── database_upgrade.sql          # NEW - Full schema with all features
```

---

## Features Implemented

### Core System
- [x] MVC-like architecture with shared components
- [x] PDO database connection (secure)
- [x] CSRF token protection on all forms
- [x] Session management with secure cookies

### UI/UX
- [x] Glassmorphism design
- [x] Dark mode toggle (persisted in localStorage)
- [x] Preloader animation
- [x] Toast notifications (JS-driven)
- [x] Smooth scroll animations (Intersection Observer)
- [x] Fully responsive (mobile-first)
- [x] Flatpickr calendar date picker

### User Features
- [x] Login/Register with password_hash
- [x] User dashboard with stats
- [x] Booking history with status
- [x] Cancel booking
- [x] Download invoice (HTML)
- [x] Wishlist (heart icon, AJAX toggle)
- [x] Write reviews (1-5 stars)
- [x] Live GPS tracking (Leaflet.js + AJAX polling)

### Admin Panel
- [x] Dashboard with stats (users, bookings, revenue)
- [x] Add/Edit/Delete bikes with full details
- [x] Manage bookings (pending → confirmed → active → completed)
- [x] Manage users (view/delete)
- [x] Revenue overview by month

### Live Tracking
- [x] Leaflet.js maps (free, no API key needed)
- [x] GPS location storage in database
- [x] AJAX polling every 5 seconds
- [x] Route visualization
- [x] Multiple bike markers on map

### Payment (Stripe Ready)
- [x] Payments table schema
- [x] Payment status tracking
- [x] Stripe keys configured in config (replace with real keys)

### Email Notifications
- [x] Email log table
- [x] Booking confirmation emails
- [x] Welcome emails on registration
- [x] sendEmail() helper function

---

## API Endpoints

| Endpoint | Method | Description |
|----------|--------|-------------|
| `api/get_bikes.php` | GET | Get all bikes (JSON) with filters |
| `api/get_location.php` | GET | Get bike current GPS location |
| `api/update_location.php` | POST | Update bike GPS location |
| `api/toggle_wishlist.php` | POST | Add/remove bike from wishlist |

### API Examples

**Get Bikes with filters:**
```
GET /api/get_bikes.php?category=sports&search=kawasaki&min_price=50&max_price=200
```

**Get Bike Location:**
```
GET /api/get_location.php?bike_id=1
Response: {"success":true,"location":{"latitude":12.9716,"longitude":77.5946}}
```

**Update Location (for GPS device):**
```
POST /api/update_location.php
Body: {"bike_id":1,"latitude":12.9720,"longitude":77.5950,"speed":45.5,"heading":90}
```

**Toggle Wishlist:**
```
POST /api/toggle_wishlist.php
Body: {"bike_id":1}
Response: {"success":true,"action":"added","message":"Added to wishlist"}
```

---

## Database Tables

| Table | Description |
|-------|-------------|
| `users` | User accounts (name, email, phone, password, role) |
| `bikes` | Bike catalog (name, brand, category, price, specs, location) |
| `bookings` | Reservations (dates, locations, pricing, status, payment) |
| `payments` | Payment records (Stripe IDs, amounts, status) |
| `reviews` | User reviews (rating 1-5, title, comment) |
| `wishlist` | User wishlist (user_id, bike_id) |
| `bike_locations` | GPS tracking (lat, lng, speed, heading) |
| `email_log` | Email notification log |

---

## Stripe Payment Integration

1. Get your Stripe keys from https://dashboard.stripe.com/test/apikeys
2. Update `config/db.php`:
```php
define('STRIPE_PUBLIC_KEY', 'pk_test_YOUR_KEY_HERE');
define('STRIPE_SECRET_KEY', 'sk_test_YOUR_KEY_HERE');
```
3. Install Stripe PHP SDK: `composer require stripe/stripe-php`

---

## Security Checklist
- [x] PDO prepared statements (SQL injection prevention)
- [x] CSRF tokens on all forms
- [x] Password hashing (password_hash with bcrypt)
- [x] XSS protection (htmlspecialchars on output)
- [x] Session security (httponly, secure, samesite cookies)
- [x] Input validation (client + server side)
- [x] Role-based access control (user/admin)
