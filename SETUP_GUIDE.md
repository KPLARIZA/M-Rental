# 🚀 Rental Gown System - Quick Start & Setup Guide

## ⚡ Quick Start (5 Minutes)

### 1. Start the Laravel Server

```bash
cd m-rent
php artisan serve
```

You'll see:
```
   INFO  Server running on [http://127.0.0.1:8000]
```

### 2. Open in Browser

Navigate to: **http://localhost:8000/gowns**

### 3. Add Sample Gowns

Click **"Add New Gown"** and fill in the form:

**Sample Gown 1:**
- Gown Name: `Graduation Gown Black`
- Category: `Graduation`
- Size: `L`
- Color: `Black`
- Rental Price: `500`
- Quantity: `5`
- Status: `Available`
- Description: `Beautiful black graduation gown with classic design`

**Sample Gown 2:**
- Gown Name: `Wedding Gown White`
- Category: `Wedding`
- Size: `M`
- Color: `White`
- Rental Price: `2000`
- Quantity: `3`
- Status: `Available`
- Description: `Elegant white wedding gown with pearl details`

### 4. Test REST API

In your browser, visit:
```
http://localhost:8000/api/gowns
```

You should see JSON response with all gowns!

---

## 🌐 Ngrok Setup (Making API Public)

### Step 1: Download & Install Ngrok

1. Go to https://ngrok.com/download
2. Download for your OS
3. Extract the file
4. Add to your PATH or remember the location

### Step 2: Authenticate Ngrok

1. Create free account at https://ngrok.com/signup
2. Get your auth token from: https://dashboard.ngrok.com/auth/your-authtoken
3. Run in terminal:

```bash
ngrok config add-authtoken YOUR_AUTH_TOKEN_HERE
```

### Step 3: Start Laravel Server

In Terminal 1:
```bash
cd m-rent
php artisan serve
```

### Step 4: Expose with Ngrok

In Terminal 2 (new terminal window):
```bash
ngrok http 8000
```

You'll see output like:
```
Forwarding    https://e8a9-115-240-123-45.ngrok-free.app -> http://localhost:8000
```

**Copy this URL:** `https://e8a9-115-240-123-45.ngrok-free.app`

### Step 5: Test Public API

In your browser, visit:
```
https://e8a9-115-240-123-45.ngrok-free.app/api/gowns
```

✅ Your API is now public!

---

## 🍳 FlutterFlow Integration (Step-by-Step)

### Step 1: Login to FlutterFlow

1. Go to https://app.flutterflow.io
2. Login with your account
3. Open your Flutter project (or create new one)

### Step 2: Add Backend API Call

1. In FlutterFlow, go to **Backend**
2. Click **API Calls** tab
3. Click **Create** → **REST API**

### Step 3: Configure API Endpoint

Fill in these details:

| Field | Value |
|-------|-------|
| **Name** | `GetAllGowns` |
| **Method** | GET |
| **URL** | `https://YOUR_NGROK_URL/api/gowns` |

Example: `https://e8a9-115-240-123-45.ngrok-free.app/api/gowns`

Leave other fields empty (no auth needed).

### Step 4: Click "Test"

FlutterFlow will test the API and show you the response structure.

You should see:
```json
[
  {
    "id": 1,
    "gown_name": "Graduation Gown Black",
    "category": "Graduation",
    ...
  }
]
```

### Step 5: Create Gowns List Page

1. In FlutterFlow Canvas, add a **ListView** widget
2. In the Inspector (right panel):
   - Set **Items Source** to: `GetAllGowns > (body)`
   - Set **Item Count** to: `GetAllGowns.itemCount` or use dynamic

### Step 6: Design List Item

For each item in ListView, add a **Column**:

```
┌─ Column (list item)
│
├─ Image
│  └── Source: `GetAllGowns[index].image_path`
│  └── If null, use placeholder
│
├─ Text (Gown Name)
│  └── `${GetAllGowns[index].gown_name}`
│
├─ Text (Category)
│  └── `${GetAllGowns[index].category}`
│
├─ Row
│  ├─ Text (Size)
│  │  └── `Size: ${GetAllGowns[index].size}`
│  │
│  ├─ Text (Price)
│  │  └── `₱${GetAllGowns[index].rental_price}`
│  │
│  └─ Badge (Status)
│     └── `${GetAllGowns[index].status}`
│
└─ Text (Description)
   └── `${GetAllGowns[index].description}`
```

### Step 7: Add Image URL

For the Image widget:

1. Click Image widget
2. Set **Image Source** to **URL**
3. URL: `https://YOUR_NGROK_URL/storage/${GetAllGowns[index].image_path}`

If image is null, use placeholder:
```
https://via.placeholder.com/300x400?text=No+Image
```

### Step 8: Add Detail Page (Optional)

1. Create new page: `GownDetailPage`
2. Add parameter: `gownId` (integer)
3. Add API call: `GetSingleGown`
   - URL: `https://YOUR_NGROK_URL/api/gowns/${gownId}`
4. Display full gown information

### Step 9: Link Pages

1. In list item, add **OnTap** action
2. Select **Navigate To** → `GownDetailPage`
3. Pass parameter: `gownId` = `GetAllGowns[index].id`

### Step 10: Test in FlutterFlow

1. Click **Run** button (play icon)
2. You should see list of gowns
3. Click item → should navigate to detail page
4. Images should load (or show placeholder)

---

## 📱 Mobile App Features

Your FlutterFlow app should have:

✅ **Homepage - Gown List**
- ListView showing all gowns
- Gown image
- Gown name
- Category
- Rental price
- Status badge
- Click to view details

✅ **Detail Page**
- Full gown image
- Complete information
- Large description
- Size, color info
- Stock quantity
- Status

✅ **Optional Features**
- Search gowns by name
- Filter by category
- Filter by size
- Sort by price
- View bookings (future)

---

## 🧪 Testing Checklist

### Web App Testing

- [ ] Access http://localhost:8000/gowns
- [ ] View list of gowns
- [ ] Add new gown
- [ ] Edit gown details
- [ ] Upload gown image
- [ ] View gown details
- [ ] Delete gown
- [ ] Form validation works

### API Testing

- [ ] `GET http://localhost:8000/api/gowns` returns JSON array
- [ ] `GET http://localhost:8000/api/gowns/1` returns single gown
- [ ] Image URLs are accessible
- [ ] All fields are present in response

### Ngrok Testing

- [ ] Ngrok tunnel is active
- [ ] `GET https://xxxx.ngrok-free.app/api/gowns` works
- [ ] Can access web app via ngrok URL
- [ ] API returns correct data

### FlutterFlow Testing

- [ ] API call connects successfully
- [ ] Data displays in list
- [ ] Images load correctly
- [ ] Navigation works
- [ ] Detail page shows correct data

---

## 🔧 Troubleshooting

### Problem: "SQLSTATE[HY000]: Unknown collation"

**Solution:**
- Ensure `.env` has: `DB_COLLATION=utf8mb4_unicode_ci`
- Run: `php artisan config:clear`
- Run: `php artisan migrate`

### Problem: Images don't upload

**Solution:**
```bash
php artisan storage:link
chmod 777 storage/app/public/gowns
```

### Problem: Ngrok URL changes each time

**Solution:**
- Upgrade to ngrok paid plan for static URLs
- Or update ngrok URL in FlutterFlow each session

### Problem: FlutterFlow can't connect to API

**Solution:**
1. Ensure ngrok is running
2. Use HTTPS URL (not HTTP)
3. Ensure `ngrok http 8000` is in separate terminal
4. Check firewall settings

### Problem: API returns empty array

**Solution:**
- Add sample data via web app first
- Or use Tinker: `php artisan tinker`

```php
App\Models\Gown::create([
    'gown_name' => 'Test Gown',
    'category' => 'Graduation',
    'size' => 'L',
    'color' => 'Black',
    'rental_price' => 500,
    'quantity' => 5,
    'status' => 'Available',
]);
```

---

## 📊 Project Structure

```
m-rent/
├── app/Http/Controllers/
│   ├── GownController.php (Web CRUD)
│   └── Api/GownController.php (REST API)
├── app/Models/
│   └── Gown.php
├── database/migrations/
│   └── 2026_05_29_123057_create_gowns_table.php
├── resources/views/
│   ├── layouts/app.blade.php
│   └── gowns/
│       ├── index.blade.php
│       ├── create.blade.php
│       ├── edit.blade.php
│       └── show.blade.php
├── routes/
│   ├── web.php
│   └── api.php
├── storage/app/public/gowns/ (images)
├── .env (database config)
├── README.md
└── API_DOCUMENTATION.md
```

---

## 🎓 Demo Script for Presentation

### Slide 1: Introduction
- "This is Rental Gown System"
- "Built with Laravel and displayed in FlutterFlow"
- "Shows full CRUD operations and REST API"

### Slide 2: Demo - Web App

1. Open http://localhost:8000/gowns
2. Show list of gowns
3. Click "Add New Gown"
4. Fill form and create gown
5. Show gown appears in list
6. Click gown to view details
7. Show edit and delete options

### Slide 3: Demo - REST API

1. Open http://localhost:8000/api/gowns in browser
2. Show JSON response with all gowns
3. Click on individual gown ID to show detail API

### Slide 4: Demo - Ngrok Tunnel

1. Show ngrok URL in terminal
2. Open https://xxxx.ngrok-free.app/api/gowns
3. Show it's the same API, but public!

### Slide 5: Demo - FlutterFlow (Optional)

1. Show FlutterFlow API connected
2. Show mobile app with gown list
3. Show clicking on gown navigates to detail
4. Show images loaded from API

### Slide 6: Architecture Diagram
```
Web App (http://localhost:8000)
    ↓
  MySQL (ngrok db)
    ↓
  REST API (/api/gowns)
    ↓
  Ngrok Tunnel (https://xxxx.ngrok-free.app)
    ↓
  FlutterFlow Mobile App
```

---

## 💡 Key Learning Points

1. **Full CRUD**: Create, Read, Update, Delete operations
2. **REST API**: JSON responses for mobile consumption
3. **Database Design**: Simple schema with essential fields
4. **Responsive UI**: Bootstrap 5 for desktop and mobile browsers
5. **Image Upload**: Storing and displaying images
6. **Form Validation**: Server-side validation
7. **API Integration**: Consuming API from frontend
8. **Mobile First**: Supporting mobile access

---

## 🚀 Next Steps (Future Enhancements)

- Add user authentication
- Implement booking system
- Add payment integration
- Email notifications
- Admin dashboard
- Advanced search and filtering
- Reviews and ratings
- API rate limiting

---

## 📚 Resources

- **Laravel Docs:** https://laravel.com/docs/11.x
- **Bootstrap 5:** https://getbootstrap.com/docs/5.3/
- **Ngrok:** https://ngrok.com/docs
- **FlutterFlow:** https://docs.flutterflow.io/
- **REST API Design:** https://jsonapi.org/

---

**Created:** May 29, 2026  
**Updated:** May 29, 2026  
**Version:** 1.0
