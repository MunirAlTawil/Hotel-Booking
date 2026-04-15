# Hotel Booking System - Technical Documentation

## Table of Contents

1. [Project Overview](#project-overview)
2. [Architecture & Technology Stack](#architecture--technology-stack)
3. [System Requirements](#system-requirements)
4. [Installation & Setup](#installation--setup)
5. [Project Structure](#project-structure)
6. [Database Schema](#database-schema)
7. [User Roles & Permissions](#user-roles--permissions)
8. [Features & Functionality](#features--functionality)
9. [API & Routes Documentation](#api--routes-documentation)
10. [Models & Relationships](#models--relationships)
11. [Business Logic](#business-logic)
12. [Security Features](#security-features)
13. [File Storage](#file-storage)
14. [Development Guidelines](#development-guidelines)
15. [Testing](#testing)
16. [Deployment](#deployment)
17. [Troubleshooting](#troubleshooting)
18. [Contributing](#contributing)

---

## Project Overview

The **Hotel Booking System** is a comprehensive web application built with Laravel 12 that facilitates hotel room booking operations. The system provides a multi-role platform where users can search and book hotel rooms, hotels can manage their properties and bookings, and administrators can oversee the entire system.

### Key Objectives

- Provide a seamless booking experience for guests
- Enable hotels to manage their properties efficiently
- Offer comprehensive administrative controls
- Ensure secure payment processing
- Maintain real-time availability tracking
- Generate financial reports and analytics

### Project Status

- **Version:** 1.0.0
- **Framework:** Laravel 12.0
- **PHP Version:** 8.2+
- **License:** MIT

---

## Architecture & Technology Stack

### Backend

- **Framework:** Laravel 12.0
- **Language:** PHP 8.2+
- **Database:** MySQL/MariaDB
- **ORM:** Eloquent ORM
- **PDF Generation:** DomPDF 3.1

### Frontend

- **CSS Framework:** Bootstrap 5.3
- **Icons:** Font Awesome 6.4
- **Build Tool:** Vite 7.0
- **CSS Preprocessor:** Tailwind CSS 4.0 (via Vite)

### Development Tools

- **Package Manager:** Composer
- **Node Package Manager:** NPM
- **Version Control:** Git
- **Testing Framework:** PHPUnit 11.5

### Key Dependencies

```json
{
  "laravel/framework": "^12.0",
  "dompdf/dompdf": "^3.1",
  "laravel/tinker": "^2.10.1"
}
```

---

## System Requirements

### Server Requirements

- **PHP:** >= 8.2
- **Composer:** Latest version
- **Node.js:** >= 18.x
- **NPM:** >= 9.x
- **MySQL:** >= 8.0 or MariaDB >= 10.3
- **Web Server:** Apache 2.4+ or Nginx 1.18+

### PHP Extensions

- BCMath
- Ctype
- cURL
- DOM
- Fileinfo
- JSON
- Mbstring
- OpenSSL
- PDO
- Tokenizer
- XML

### Recommended Server Configuration

- **Memory Limit:** 256MB or higher
- **Upload Max Filesize:** 10MB or higher
- **Post Max Size:** 10MB or higher
- **Max Execution Time:** 300 seconds

---

## Installation & Setup

### Step 1: Clone the Repository

```bash
git clone <repository-url>
cd "HOTEL 1v (4)"
```

### Step 2: Install PHP Dependencies

```bash
composer install
```

### Step 3: Install Node Dependencies

```bash
npm install
```

### Step 4: Environment Configuration

```bash
cp .env.example .env
php artisan key:generate
```

### Step 5: Configure Database

Edit the `.env` file with your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hotel_booking
DB_USERNAME=root
DB_PASSWORD=your_password
```

### Step 6: Create Database

```sql
CREATE DATABASE hotel_booking CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Step 7: Run Migrations

```bash
php artisan migrate
```

### Step 8: Seed Database

```bash
php artisan db:seed
```

This will create:
- Admin user (admin@hotelbooking.com / admin123)
- Hotel user (hotel@hotelbooking.com / hotel123)
- Sample hotel and rooms

### Step 9: Create Storage Link

```bash
php artisan storage:link
```

### Step 10: Build Assets

```bash
npm run build
```

For development:

```bash
npm run dev
```

### Step 11: Start Development Server

```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

### Quick Setup Script

Alternatively, use the provided setup script:

```bash
composer run setup
```

---

## Project Structure

```
HOTEL 1v (4)/
├── app/
│   ├── Http/
│   │   └── Controllers/          # Application controllers
│   │       ├── AdminController.php
│   │       ├── AuthController.php
│   │       ├── BookingController.php
│   │       ├── HotelController.php
│   │       ├── UserController.php
│   │       ├── HomeController.php
│   │       ├── AboutController.php
│   │       └── ContactController.php
│   ├── Models/                    # Eloquent models
│   │   ├── User.php
│   │   ├── Hotel.php
│   │   ├── Room.php
│   │   ├── Booking.php
│   │   ├── Payment.php
│   │   ├── Notification.php
│   │   └── AdminSetting.php
│   └── Providers/
│       └── AppServiceProvider.php
├── bootstrap/
│   └── app.php                    # Application bootstrap
├── config/                        # Configuration files
├── database/
│   ├── migrations/                # Database migrations
│   └── seeders/                   # Database seeders
├── public/                        # Public assets
│   ├── index.php                  # Entry point
│   └── storage/                   # Public storage (symlinked)
├── resources/
│   ├── views/                     # Blade templates
│   │   ├── layouts/
│   │   ├── admin/
│   │   ├── hotel/
│   │   ├── user/
│   │   ├── auth/
│   │   └── bookings/
│   ├── css/
│   └── js/
├── routes/
│   └── web.php                    # Web routes
├── storage/                       # Application storage
│   ├── app/
│   ├── framework/
│   └── logs/
├── tests/                         # Test files
├── vendor/                        # Composer dependencies
├── .env                           # Environment configuration
├── composer.json                  # PHP dependencies
├── package.json                   # Node dependencies
└── vite.config.js                 # Vite configuration
```

---

## Database Schema

### Entity Relationship Diagram

```
Users (1) ────< (1) Hotels
Users (1) ────< (*) Bookings
Hotels (1) ────< (*) Rooms
Rooms (1) ────< (*) Bookings
Bookings (1) ────< (1) Payments
Users (1) ────< (*) Notifications
```

### Tables

#### users

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| name | string | User's full name |
| email | string | Unique email address |
| email_verified_at | timestamp | Email verification timestamp |
| password | string | Hashed password |
| role | enum | 'admin', 'hotel', 'user' |
| phone | string | Contact phone number |
| address | text | User address |
| is_banned | boolean | Account ban status |
| remember_token | string | Remember me token |
| created_at | timestamp | Creation timestamp |
| updated_at | timestamp | Update timestamp |

**Indexes:**
- Primary key on `id`
- Unique index on `email`

#### hotels

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| user_id | bigint | Foreign key to users |
| name | string | Hotel name |
| description | text | Hotel description |
| image | string | Hotel image path |
| address | string | Street address |
| city | string | City name |
| country | string | Country name |
| phone | string | Hotel phone |
| email | string | Hotel email |
| star_rating | integer | Star rating (1-5) |
| amenities | json | Array of amenities |
| is_banned | boolean | Hotel ban status |
| created_at | timestamp | Creation timestamp |
| updated_at | timestamp | Update timestamp |

**Relationships:**
- `belongsTo(User)`
- `hasMany(Room)`
- `hasMany(Booking)`

#### rooms

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| hotel_id | bigint | Foreign key to hotels |
| name | string | Room name |
| description | text | Room description |
| image | string | Room image path |
| max_guests | integer | Maximum guest capacity |
| price_per_night | decimal(10,2) | Price per night |
| features | json | Array of room features |
| amenities | json | Array of room amenities |
| status | enum | 'available', 'occupied', 'maintenance' |
| room_number | string | Room number/identifier |
| created_at | timestamp | Creation timestamp |
| updated_at | timestamp | Update timestamp |

**Relationships:**
- `belongsTo(Hotel)`
- `hasMany(Booking)`

#### bookings

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| user_id | bigint | Foreign key to users |
| room_id | bigint | Foreign key to rooms |
| hotel_id | bigint | Foreign key to hotels |
| check_in | date | Check-in date |
| check_out | date | Check-out date |
| guests | integer | Number of guests |
| total_amount | decimal(10,2) | Total booking amount |
| admin_commission | decimal(10,2) | Admin commission amount |
| hotel_amount | decimal(10,2) | Hotel revenue amount |
| status | enum | 'pending', 'confirmed', 'cancelled', 'completed' |
| guest_name | string | Guest name |
| guest_email | string | Guest email |
| guest_phone | string | Guest phone |
| special_requests | text | Special requests |
| created_at | timestamp | Creation timestamp |
| updated_at | timestamp | Update timestamp |

**Relationships:**
- `belongsTo(User)`
- `belongsTo(Room)`
- `belongsTo(Hotel)`
- `hasOne(Payment)`

#### payments

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| booking_id | bigint | Foreign key to bookings |
| payment_method | enum | 'card', 'cash' |
| amount | decimal(10,2) | Payment amount |
| status | enum | 'pending', 'completed', 'failed', 'refunded' |
| transaction_id | string | Transaction identifier |
| card_last_four | string | Last 4 digits of card |
| payment_details | json | Additional payment data |
| created_at | timestamp | Creation timestamp |
| updated_at | timestamp | Update timestamp |

**Relationships:**
- `belongsTo(Booking)`

#### notifications

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| user_id | bigint | Foreign key to users |
| type | string | Notification type |
| title | string | Notification title |
| message | text | Notification message |
| is_read | boolean | Read status |
| created_at | timestamp | Creation timestamp |
| updated_at | timestamp | Update timestamp |

**Relationships:**
- `belongsTo(User)`

#### admin_settings

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| key | string | Setting key |
| value | text | Setting value |
| created_at | timestamp | Creation timestamp |
| updated_at | timestamp | Update timestamp |

---

## User Roles & Permissions

### 1. Guest/User Role

**Capabilities:**
- Register and create account
- Search hotels and rooms
- View hotel and room details
- Make bookings
- View personal bookings
- Download booking PDFs
- Manage profile
- View notifications
- Contact support

**Restrictions:**
- Cannot access admin or hotel dashboards
- Cannot manage hotels or rooms
- Cannot approve/reject bookings

### 2. Hotel Role

**Capabilities:**
- Create and manage hotel profile
- Add, edit, and delete rooms
- View all bookings for their hotel
- Approve or reject bookings
- View financial reports
- Manage room availability
- Upload hotel and room images

**Restrictions:**
- Cannot access admin dashboard
- Cannot manage other hotels
- Cannot ban users
- Cannot modify system settings

### 3. Admin Role

**Capabilities:**
- Full system access
- Manage all users (ban/unban)
- Manage all hotels (create, edit, delete, ban)
- Manage all rooms
- View all bookings
- Manage system settings
- View comprehensive statistics
- Generate reports
- Configure commission rates

**Restrictions:**
- None (full system control)

---

## Features & Functionality

### Authentication System

- **Registration:** Multi-role registration (user/hotel)
- **Login:** Secure authentication with remember me
- **Logout:** Session termination
- **Password Hashing:** Bcrypt encryption
- **Account Banning:** Admin can ban/unban accounts

### Hotel Management

- **Hotel Profile:** Create and edit hotel information
- **Image Upload:** Hotel image management
- **Amenities:** JSON-based amenities storage
- **Location:** Address, city, country tracking
- **Star Rating:** 1-5 star rating system

### Room Management

- **Room CRUD:** Full create, read, update, delete operations
- **Availability Check:** Real-time availability validation
- **Pricing:** Per-night pricing system
- **Capacity:** Maximum guest limits
- **Features & Amenities:** JSON-based feature storage
- **Status Management:** Available, occupied, maintenance states

### Booking System

- **Booking Creation:** Multi-step booking process
- **Date Validation:** Prevents past date bookings
- **Availability Check:** Real-time room availability
- **Guest Capacity:** Validates guest count against room capacity
- **Status Workflow:** Pending → Confirmed/Cancelled → Completed
- **PDF Generation:** Booking confirmation PDFs
- **Special Requests:** Guest special request handling

### Payment Processing

- **Payment Methods:** Card and cash options
- **Card Processing:** Visa and Mastercard support
- **Transaction Tracking:** Transaction ID storage
- **Payment Status:** Pending, completed, failed, refunded states
- **Commission Calculation:** Automatic admin commission calculation

### Notification System

- **Real-time Notifications:** Booking status updates
- **Read/Unread Status:** Notification tracking
- **Mark as Read:** Individual and bulk read operations
- **Type-based Notifications:** Categorized notification types

### Financial Management

- **Commission System:** Configurable admin commission percentage
- **Revenue Tracking:** Hotel and admin revenue separation
- **Financial Reports:** Hotel-specific financial analytics
- **Booking Analytics:** Revenue and booking statistics

### Admin Dashboard

- **User Management:** View, ban, unban users
- **Hotel Management:** Full hotel CRUD operations
- **Room Management:** System-wide room management
- **Booking Overview:** All bookings visibility
- **Statistics:** Comprehensive system statistics
- **Settings:** System configuration management

### Search & Discovery

- **Hotel Listing:** Browse all hotels
- **Hotel Details:** Comprehensive hotel information
- **Room Details:** Detailed room information
- **Availability Search:** Date-based availability filtering

---

## API & Routes Documentation

### Public Routes

#### Home & Discovery

```
GET  /                          Home page
GET  /about                     About page
GET  /contact                   Contact page
POST /contact                   Submit contact form
GET  /hotels                    List all hotels
GET  /hotels/{id}               Show hotel details
GET  /hotels/{hotelId}/rooms/{roomId}  Show room details
```

#### Authentication

```
GET  /login                     Show login form
POST /login                     Process login
GET  /register                  Show registration form
POST /register                  Process registration
POST /logout                    Logout user
```

### Authenticated Routes

#### Booking Routes

```
POST /bookings                  Create new booking
GET  /bookings/{id}/pdf         Download booking PDF
```

### Admin Routes (Prefix: /admin)

All admin routes require authentication and admin role.

#### Dashboard

```
GET  /admin/dashboard           Admin dashboard
```

#### User Management

```
GET  /admin/users               List all users
POST /admin/users/{id}/ban      Ban user
POST /admin/users/{id}/unban    Unban user
```

#### Hotel Management

```
GET  /admin/hotels              List all hotels
GET  /admin/hotels/{id}         Show hotel details
GET  /admin/hotels/{id}/edit    Edit hotel form
POST /admin/hotels/{id}         Update hotel
DELETE /admin/hotels/{id}       Delete hotel
POST /admin/hotels/{id}/ban     Ban hotel
POST /admin/hotels/{id}/unban   Unban hotel
```

#### Room Management

```
GET  /admin/hotels/{hotelId}/rooms/create    Create room form
POST /admin/hotels/{hotelId}/rooms           Store new room
GET  /admin/hotels/{hotelId}/rooms/{roomId}  Show room details
GET  /admin/hotels/{hotelId}/rooms/{roomId}/edit  Edit room form
POST /admin/hotels/{hotelId}/rooms/{roomId}  Update room
DELETE /admin/hotels/{hotelId}/rooms/{roomId}  Delete room
GET  /admin/rooms               List all rooms
```

#### Settings & Bookings

```
GET  /admin/settings            System settings
POST /admin/settings            Update settings
GET  /admin/bookings            List all bookings
```

### Hotel Routes (Prefix: /hotel)

All hotel routes require authentication and hotel role.

#### Dashboard & Profile

```
GET  /hotel/dashboard           Hotel dashboard
GET  /hotel/profile/create      Create hotel profile form
POST /hotel/profile/create      Store hotel profile
GET  /hotel/profile/edit        Edit hotel profile form
POST /hotel/profile/edit        Update hotel profile
```

#### Room Management

```
GET  /hotel/rooms               List hotel rooms
GET  /hotel/rooms/create        Create room form
POST /hotel/rooms               Store new room
GET  /hotel/rooms/{id}/edit     Edit room form
POST /hotel/rooms/{id}          Update room
DELETE /hotel/rooms/{id}        Delete room
```

#### Booking Management

```
GET  /hotel/bookings            List hotel bookings
POST /hotel/bookings/{id}/approve  Approve booking
POST /hotel/bookings/{id}/reject   Reject booking
```

#### Reports

```
GET  /hotel/financial-reports   Financial reports
```

### User Routes (Prefix: /user)

All user routes require authentication and user role.

#### Dashboard & Bookings

```
GET  /user/dashboard            User dashboard
GET  /user/bookings             List user bookings
GET  /user/bookings/{id}        Show booking details
```

#### Notifications

```
GET  /user/notifications        List notifications
POST /user/notifications/{id}/read  Mark notification as read
POST /user/notifications/read-all   Mark all as read
```

#### Profile

```
GET  /user/profile              User profile
POST /user/profile              Update profile
```

---

## Models & Relationships

### User Model

**Location:** `app/Models/User.php`

**Relationships:**
```php
hasOne(Hotel::class)
hasMany(Booking::class)
hasMany(Notification::class)
```

**Methods:**
- `isAdmin(): bool` - Check if user is admin
- `isHotel(): bool` - Check if user is hotel
- `isUser(): bool` - Check if user is regular user

**Fillable Attributes:**
- name, email, password, role, phone, address, is_banned

### Hotel Model

**Location:** `app/Models/Hotel.php`

**Relationships:**
```php
belongsTo(User::class)
hasMany(Room::class)
hasMany(Booking::class)
```

**Fillable Attributes:**
- user_id, name, description, image, address, city, country, phone, email, star_rating, is_banned, amenities

**Casts:**
- amenities → array

### Room Model

**Location:** `app/Models/Room.php`

**Relationships:**
```php
belongsTo(Hotel::class)
hasMany(Booking::class)
```

**Methods:**
- `isAvailable($checkIn, $checkOut): bool` - Check room availability for date range

**Fillable Attributes:**
- hotel_id, name, description, image, max_guests, price_per_night, features, status, room_number, amenities

**Casts:**
- features → array
- amenities → array

### Booking Model

**Location:** `app/Models/Booking.php`

**Relationships:**
```php
belongsTo(User::class)
belongsTo(Room::class)
belongsTo(Hotel::class)
hasOne(Payment::class)
```

**Fillable Attributes:**
- user_id, room_id, hotel_id, check_in, check_out, guests, total_amount, admin_commission, hotel_amount, status, guest_name, guest_email, guest_phone, special_requests

**Casts:**
- check_in → date
- check_out → date
- total_amount → decimal:2
- admin_commission → decimal:2
- hotel_amount → decimal:2

### Payment Model

**Location:** `app/Models/Payment.php`

**Relationships:**
```php
belongsTo(Booking::class)
```

**Fillable Attributes:**
- booking_id, payment_method, amount, status, transaction_id, card_last_four, payment_details

**Casts:**
- amount → decimal:2
- payment_details → array

### Notification Model

**Location:** `app/Models/Notification.php`

**Relationships:**
```php
belongsTo(User::class)
```

---

## Business Logic

### Booking Flow

1. **User Selection:**
   - User browses hotels and selects a room
   - Views room details and availability

2. **Booking Creation:**
   - User fills booking form (dates, guests, payment method)
   - System validates:
     - Room availability for selected dates
     - Guest count doesn't exceed room capacity
     - Check-in date is in the future
     - Check-out date is after check-in

3. **Price Calculation:**
   - Calculate nights: `check_out - check_in`
   - Total amount: `nights × price_per_night`
   - Admin commission: `total_amount × commission_percentage / 100`
   - Hotel amount: `total_amount - admin_commission`

4. **Payment Processing:**
   - Create payment record
   - Store payment method and details
   - Set payment status to 'pending'

5. **Booking Status:**
   - Initial status: 'pending'
   - Hotel can approve → 'confirmed'
   - Hotel can reject → 'cancelled'
   - After check-out → 'completed'

### Room Availability Logic

The `Room::isAvailable()` method checks:

1. Room status must be 'available'
2. No conflicting confirmed bookings exist where:
   - Booking check-in is between requested dates
   - Booking check-out is between requested dates
   - Booking completely covers requested period

### Commission System

- Commission percentage stored in `admin_settings` table
- Calculated automatically on booking creation
- Split between admin and hotel amounts
- Visible in financial reports

### Notification System

Notifications are created when:
- Booking is approved by hotel
- Booking is rejected by hotel
- Booking status changes

---

## Security Features

### Authentication Security

- **Password Hashing:** Bcrypt with cost factor 10
- **CSRF Protection:** All forms protected with CSRF tokens
- **Session Management:** Secure session handling
- **Remember Me:** Secure remember token storage

### Authorization

- **Role-based Access Control:** Middleware-based role checking
- **Route Protection:** Authenticated routes require login
- **Resource Ownership:** Users can only access their own resources

### Input Validation

- **Form Validation:** Laravel validation rules
- **SQL Injection Prevention:** Eloquent ORM parameter binding
- **XSS Protection:** Blade template escaping
- **File Upload Validation:** File type and size restrictions

### Data Protection

- **Sensitive Data:** Passwords never stored in plain text
- **Card Information:** Only last 4 digits stored
- **Database Transactions:** Critical operations wrapped in transactions

### Security Best Practices

- Environment variables for sensitive data
- `.env` file excluded from version control
- Secure headers configuration
- Error messages don't expose sensitive information

---

## File Storage

### Storage Structure

```
storage/
├── app/
│   ├── public/
│   │   ├── hotels/          # Hotel images
│   │   └── rooms/           # Room images
│   └── private/             # Private files
└── logs/
    └── laravel.log          # Application logs
```

### Public Storage

Public storage is symlinked to `public/storage` for direct web access.

**Symlink Creation:**
```bash
php artisan storage:link
```

### File Upload Handling

- **Hotel Images:** Stored in `storage/app/public/hotels/`
- **Room Images:** Stored in `storage/app/public/rooms/`
- **File Naming:** Unique filenames using timestamps
- **File Validation:** Image types (jpg, jpeg, png, gif)
- **Size Limits:** Configurable via PHP settings

### Image Management

- Old images are deleted when new ones are uploaded
- Images are associated with hotel/room records
- Public URLs generated via `Storage::url()`

---

## Development Guidelines

### Code Style

- Follow PSR-12 coding standards
- Use Laravel Pint for code formatting:
  ```bash
  ./vendor/bin/pint
  ```

### Naming Conventions

- **Controllers:** PascalCase (e.g., `AdminController`)
- **Models:** PascalCase, singular (e.g., `User`, `Booking`)
- **Routes:** kebab-case (e.g., `/admin/dashboard`)
- **Variables:** camelCase (e.g., `$totalAmount`)
- **Database Tables:** snake_case, plural (e.g., `bookings`, `hotel_bookings`)

### Database Migrations

- Always create migrations for schema changes
- Use descriptive migration names
- Include rollback functionality in `down()` method
- Never modify existing migrations in production

### Controllers

- Keep controllers thin; move business logic to models or services
- Use resource controllers where appropriate
- Validate input in controllers
- Return appropriate HTTP status codes

### Models

- Define relationships clearly
- Use fillable/guarded appropriately
- Add accessors/mutators when needed
- Use model events for side effects

### Views

- Use Blade components for reusable UI elements
- Keep views clean and readable
- Avoid complex logic in views
- Use partials for repeated sections

### Error Handling

- Use try-catch blocks for critical operations
- Log errors appropriately
- Return user-friendly error messages
- Use Laravel's exception handling

---

## Testing

### Running Tests

```bash
php artisan test
```

### Test Structure

```
tests/
├── Feature/          # Feature tests
└── Unit/             # Unit tests
```

### Writing Tests

- Test critical business logic
- Test authentication and authorization
- Test form validation
- Test database operations
- Use factories for test data

### Example Test

```php
public function test_user_can_create_booking()
{
    $user = User::factory()->create();
    $room = Room::factory()->create();
    
    $response = $this->actingAs($user)
        ->post('/bookings', [
            'room_id' => $room->id,
            'check_in' => now()->addDay(),
            'check_out' => now()->addDays(3),
            // ... other fields
        ]);
    
    $response->assertRedirect();
    $this->assertDatabaseHas('bookings', [
        'user_id' => $user->id,
        'room_id' => $room->id,
    ]);
}
```

---

## Deployment

### Pre-Deployment Checklist

- [ ] Update `.env` with production values
- [ ] Set `APP_DEBUG=false`
- [ ] Set `APP_ENV=production`
- [ ] Generate application key
- [ ] Run migrations
- [ ] Seed initial data (if needed)
- [ ] Build assets (`npm run build`)
- [ ] Create storage symlink
- [ ] Set proper file permissions
- [ ] Configure web server
- [ ] Set up SSL certificate
- [ ] Configure queue workers (if using queues)
- [ ] Set up scheduled tasks (cron jobs)

### Production Environment Variables

```env
APP_NAME="Hotel Booking System"
APP_ENV=production
APP_KEY=base64:...
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hotel_booking
DB_USERNAME=production_user
DB_PASSWORD=secure_password

MAIL_MAILER=smtp
MAIL_HOST=mail.example.com
MAIL_PORT=587
MAIL_USERNAME=noreply@example.com
MAIL_PASSWORD=mail_password
```

### File Permissions

```bash
# Storage and cache directories
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### Web Server Configuration

#### Apache (.htaccess)

Laravel includes `.htaccess` in the `public` directory for Apache configuration.

#### Nginx Configuration

```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /path/to/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### Optimization

```bash
# Cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Optimize autoloader
composer install --optimize-autoloader --no-dev
```

### Scheduled Tasks

Add to crontab:

```bash
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

---

## Troubleshooting

### Common Issues

#### Issue: Storage link not working

**Solution:**
```bash
php artisan storage:link
# Or manually:
ln -s ../storage/app/public public/storage
```

#### Issue: Permission denied errors

**Solution:**
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

#### Issue: 500 Internal Server Error

**Check:**
- `.env` file exists and is configured
- Application key is generated
- File permissions are correct
- PHP extensions are installed
- Check `storage/logs/laravel.log` for details

#### Issue: Database connection failed

**Check:**
- Database credentials in `.env`
- Database server is running
- Database exists
- User has proper permissions

#### Issue: Assets not loading

**Solution:**
```bash
npm run build
# Or for development:
npm run dev
```

#### Issue: Migration errors

**Solution:**
```bash
php artisan migrate:fresh
# Or rollback and re-run:
php artisan migrate:rollback
php artisan migrate
```

### Debugging

Enable debug mode temporarily:

```env
APP_DEBUG=true
```

Check logs:

```bash
tail -f storage/logs/laravel.log
```

Use Tinker for debugging:

```bash
php artisan tinker
```

---

## Contributing

### Development Workflow

1. **Fork the repository**
2. **Create a feature branch:**
   ```bash
   git checkout -b feature/your-feature-name
   ```
3. **Make your changes**
4. **Follow coding standards**
5. **Write tests for new features**
6. **Commit your changes:**
   ```bash
   git commit -m "Add: Description of changes"
   ```
7. **Push to your branch:**
   ```bash
   git push origin feature/your-feature-name
   ```
8. **Create a Pull Request**

### Commit Message Format

- **Add:** New feature
- **Fix:** Bug fix
- **Update:** Feature update
- **Refactor:** Code refactoring
- **Docs:** Documentation changes
- **Style:** Code style changes
- **Test:** Test additions/changes

### Code Review Process

- All code must be reviewed before merging
- Tests must pass
- Code must follow style guidelines
- Documentation must be updated

---

## Additional Resources

### Laravel Documentation

- [Laravel 12 Documentation](https://laravel.com/docs/12.x)
- [Eloquent ORM](https://laravel.com/docs/12.x/eloquent)
- [Blade Templates](https://laravel.com/docs/12.x/blade)
- [Validation](https://laravel.com/docs/12.x/validation)

### External Libraries

- [Bootstrap 5 Documentation](https://getbootstrap.com/docs/5.3/)
- [Font Awesome Icons](https://fontawesome.com/icons)
- [DomPDF Documentation](https://github.com/dompdf/dompdf)

### Support

Munir altawil
---



