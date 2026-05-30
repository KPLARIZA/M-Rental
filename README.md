# Rental Gown System

A simple, clean, and beginner-friendly Laravel 11 web application for managing a gown rental inventory. This project demonstrates full CRUD operations with a REST API that integrates with FlutterFlow mobile apps via ngrok.

## 🎯 Project Overview

**System Name:** Rental Gown System

**Use Case:** A gown rental shop manages gowns available for rent. Admins can add, edit, delete, and view gown inventory through the Laravel web app. The FlutterFlow mobile app reads and displays gown data through a REST API.

**Architecture:**
```
Laravel Web Application → MySQL Database → REST API → Ngrok → FlutterFlow Mobile App
```

## 📋 Features

### Web Application (Laravel)
- ✅ **Full CRUD Operations**
  - Create new gowns
  - View all gowns (with pagination)
  - Edit gown details
  - Delete gowns
  - View individual gown details

- ✅ **Bootstrap 5 UI**
  - Responsive design (desktop, tablet, mobile)
  - Clean and modern interface
  - Intuitive navigation
  - User-friendly forms with validation feedback

- ✅ **Form Validation**
  - Required field validation
  - Numeric validation for price and quantity
  - Image file validation
  - Size restrictions

- ✅ **Image Upload**
  - Upload gown images
  - Store images in public storage
  - Display image previews
  - Support for JPEG, PNG, JPG, GIF

### REST API (For FlutterFlow)
- ✅ **Read-Only Endpoints**
  - `GET /api/gowns` - Get all gowns
  - `GET /api/gowns/{id}` - Get specific gown details
  - Returns JSON response

- ✅ **Ngrok Integration**
  - Expose local server to public internet
  - Safe HTTPS tunnel
  - Perfect for mobile app testing

## 🛠️ Tech Stack

- **Backend:** Laravel 11
- **Database:** MySQL
- **Frontend:** Blade Templates + Bootstrap 5
- **Mobile Frontend:** FlutterFlow (Read-Only)
- **Tunneling:** Ngrok
- **API:** REST API (JSON Response)

## 📦 Database Schema

### Gowns Table

| Field | Type | Description |
|-------|------|-------------|
| id | BIGINT | Primary Key |
| gown_name | VARCHAR(255) | Name of the gown |
| category | VARCHAR(255) | Category (Graduation, Wedding, Ball Gown, etc.) |
| size | VARCHAR(255) | Size (S, M, L, XL) |
| color | VARCHAR(255) | Gown color |
| rental_price | DECIMAL(10,2) | Rental price in PHP |
| quantity | INTEGER | Available quantity |
| status | VARCHAR(255) | Status (Available, Rented, Maintenance) |
| image_path | VARCHAR(255) | Path to gown image (nullable) |
| description | TEXT | Additional details (nullable) |
| created_at | TIMESTAMP | Creation timestamp |
| updated_at | TIMESTAMP | Update timestamp |

## 🚀 Installation & Setup

### Prerequisites
- PHP 8.2 or higher
- MySQL 8.0 or higher
- Composer
- Node.js (optional, for asset compilation)

### Step 1: Environment Setup

1. Navigate to the project directory:
```bash
cd c:\xampp\htdocs\mariel_rental\m-rent
```

2. Copy the `.env` file and configure (already done):

3. Generate application key:
```bash
php artisan key:generate
```

### Step 2: Configure Database

Update your `.env` file with database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ngrok
DB_USERNAME=root
DB_PASSWORD=
DB_CHARSET=utf8mb4
DB_COLLATION=utf8mb4_unicode_ci
```

### Step 3: Run Migrations

```bash
php artisan migrate
```

This will create the `gowns` table.

### Step 4: Create Storage Link

For image uploads to work, create a symbolic link:

```bash
php artisan storage:link
```

### Step 5: Start Development Server

```bash
php artisan serve
```

The application will be available at: `http://localhost:8000`

## 📱 REST API Endpoints

### Get All Gowns
```
GET /api/gowns
```

**Response Example:**
```json
[
  {
    "id": 1,
    "gown_name": "Graduation Gown Black",
    "category": "Graduation",
    "size": "L",
    "color": "Black",
    "rental_price": "500.00",
    "quantity": 5,
    "status": "Available",
    "image_path": "gowns/sample.jpg",
    "description": "Beautiful graduation gown",
    "created_at": "2026-05-29T10:30:00.000000Z",
    "updated_at": "2026-05-29T10:30:00.000000Z"
  }
]
```

### Get Specific Gown
```
GET /api/gowns/{id}
```

**Response Example:**
```json
{
  "id": 1,
  "gown_name": "Graduation Gown Black",
  "category": "Graduation",
  "size": "L",
  "color": "Black",
  "rental_price": "500.00",
  "quantity": 5,
  "status": "Available",
  "image_path": "gowns/sample.jpg",
  "description": "Beautiful graduation gown",
  "created_at": "2026-05-29T10:30:00.000000Z",
  "updated_at": "2026-05-29T10:30:00.000000Z"
}
```

## 🌐 Ngrok Integration Guide

### Step 1: Install Ngrok

Download from: https://ngrok.com/download

### Step 2: Set Ngrok Authentication

```bash
ngrok config add-authtoken YOUR_AUTH_TOKEN
```

### Step 3: Start Laravel Server

```bash
cd m-rent
php artisan serve
```

### Step 4: Expose with Ngrok

In a new terminal:
```bash
ngrok http 8000
```

You'll see output like:
```
Forwarding    https://xxxx.ngrok-free.app -> http://localhost:8000
```

### Step 5: API Access

Your API is now public at:
```
https://xxxx.ngrok-free.app/api/gowns
```

## 🍳 FlutterFlow Integration Guide

### Step 1: Add API Data Source in FlutterFlow

1. Open your FlutterFlow project
2. Go to **Backend** → **API Calls** → **Create** → **REST API**
3. Configure:
   - **Name:** Get Gowns
   - **Method:** GET
   - **URL:** `https://xxxx.ngrok-free.app/api/gowns` (replace xxxx)
   - **Authorization:** None (public API)

### Step 2: Add API Response Schema

4. Click **Test** to validate the endpoint
5. FlutterFlow will auto-generate the response schema:
   ```
   - id (integer)
   - gown_name (string)
   - category (string)
   - size (string)
   - color (string)
   - rental_price (decimal/number)
   - quantity (integer)
   - status (string)
   - image_path (string)
   - description (string)
   - created_at (string/datetime)
   - updated_at (string/datetime)
   ```

### Step 3: Create UI Components

#### 3.1 Add ListView to Display Gowns

1. Add a **ListView** widget to your page
2. Configure ListView:
   - **Items:** Bind to API response (array of gowns)
   - **Item Builder:** Create custom list item

#### 3.2 Design List Item Card

For each list item, add:

```
[Column]
├── [Image]
│   └── Source: imageUrl → ${image_path}
│       (or placeholder if null)
├── [Text] - Gown Name
│   └── ${gown_name}
├── [Text] - Category
│   └── ${category}
├── [Row]
│   ├── [Text] - Size: ${size}
│   ├── [Text] - Rental Price: ₱${rental_price}
│   └── [Badge] - ${status}
└── [Text] - Description
    └── ${description} (if available)
```

### Step 4: Add GridView Alternative

For a grid layout (optional):

1. Add **GridView** widget
2. Configure 2-3 columns (responsive)
3. Use same card design as ListView

### Step 5: Add View Details Page

1. Create new page: "GownDetails"
2. Add API Call: `GET /api/gowns/{gown_id}`
3. Display detailed gown information
4. Add action buttons (if booking feature later)

### Step 6: Add Search/Filter (Optional)

1. Add search box
2. Add filter by:
   - Category
   - Size
   - Status
   - Price range

## 🎨 Web UI Preview

### Pages Available

1. **Gowns List** (`/gowns`)
   - Table view of all gowns
   - Pagination support
   - Status badges
   - Quick action buttons
   - Responsive design

2. **Add Gown** (`/gowns/create`)
   - Form to add new gown
   - Image upload
   - Form validation
   - Error messages display

3. **Edit Gown** (`/gowns/{id}/edit`)
   - Edit existing gown
   - Image preview and update
   - Form pre-filled with current data

4. **View Gown Details** (`/gowns/{id}`)
   - Full gown information
   - Large image display
   - Color preview
   - Status indicator
   - Action buttons

## 🧪 Testing the System

### Test Add Gown:
1. Navigate to http://localhost:8000/gowns/create
2. Fill in form with sample data
3. Upload gown image
4. Click "Create Gown"
5. Should redirect to list with success message

### Test API Endpoint:
```bash
# Get all gowns
curl http://localhost:8000/api/gowns

# Get specific gown
curl http://localhost:8000/api/gowns/1
```

### Test Ngrok Tunnel:
```bash
# Using the ngrok URL provided
curl https://xxxx.ngrok-free.app/api/gowns
```

## 📝 Sample Data Queries

For quick testing, you can add sample data via Laravel Tinker:

```bash
php artisan tinker
```

```php
App\Models\Gown::create([
    'gown_name' => 'Elegant Graduation Gown',
    'category' => 'Graduation',
    'size' => 'L',
    'color' => 'Black',
    'rental_price' => 500.00,
    'quantity' => 5,
    'status' => 'Available',
    'description' => 'Beautiful black graduation gown'
]);

App\Models\Gown::create([
    'gown_name' => 'White Wedding Gown',
    'category' => 'Wedding',
    'size' => 'M',
    'color' => 'White',
    'rental_price' => 2000.00,
    'quantity' => 3,
    'status' => 'Available',
    'description' => 'Classic white wedding gown'
]);

// Exit Tinker
exit
```

## 🔧 Troubleshooting

### Storage Link Error
If images don't display, ensure storage link exists:
```bash
php artisan storage:link
```

### Database Connection Error
Ensure `.env` has correct database credentials and restart the server.

### Ngrok HTTPS Error in FlutterFlow
Use the HTTPS URL (not HTTP) provided by ngrok.

### Image Upload Not Working
Check folder permissions:
```bash
chmod 777 storage/app/public/gowns
```

## 📚 Project Structure

```
m-rent/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── GownController.php (Web CRUD)
│   │       └── Api/
│   │           └── GownController.php (REST API)
│   └── Models/
│       └── Gown.php
├── database/
│   └── migrations/
│       └── 2026_05_29_123057_create_gowns_table.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       └── gowns/
│           ├── index.blade.php
│           ├── create.blade.php
│           ├── edit.blade.php
│           └── show.blade.php
├── routes/
│   ├── web.php
│   └── api.php
└── storage/
    └── app/
        └── public/
            └── gowns/ (images stored here)
```

## 🎓 For Student Presentation

### Key Points to Explain:

1. **CRUD Operations**
   - Create: Add new gowns to inventory
   - Read: View gowns in list and detail view
   - Update: Edit gown information
   - Delete: Remove gowns from inventory

2. **Database Design**
   - Simple schema with essential fields
   - Timestamps for tracking changes
   - Image support for product display

3. **API Integration**
   - REST API for mobile app consumption
   - JSON response format
   - Ngrok for local development exposure

4. **Mobile Integration**
   - FlutterFlow reads data via API
   - No backend required for mobile app
   - Real-time data sync

### Demo Steps:

1. Show web dashboard with gowns list
2. Create a new gown with image
3. Edit gown details
4. Access API endpoint in browser
5. Show ngrok tunnel active
6. (Optional) Show FlutterFlow app displaying data from API

## 📞 Support & Resources

- Laravel Documentation: https://laravel.com/docs
- Bootstrap 5 Docs: https://getbootstrap.com/docs/5.3/
- Ngrok Documentation: https://ngrok.com/docs
- FlutterFlow Documentation: https://docs.flutterflow.io/

## 📄 License

This is a student project for learning purposes.

## ✨ Features Can Be Extended To:

- User authentication
- Booking system
- Payment integration
- Rating and reviews
- Admin dashboard
- Email notifications
- Advanced search and filtering

---

**Happy Learning! 🚀**

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
