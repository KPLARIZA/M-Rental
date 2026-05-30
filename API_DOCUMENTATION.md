# Rental Gown System - API Documentation

## Base URL

**Local Development:**
```
http://localhost:8000/api
```

**Production (with Ngrok):**
```
https://xxxx.ngrok-free.app/api
```

## Authentication

Currently, the API has **NO authentication** required. All endpoints are public and read-only for FlutterFlow integration.

**Note:** For production use, consider implementing API token authentication.

## Endpoints

### 1. Get All Gowns

Retrieves a list of all available gowns.

**Endpoint:** `GET /api/gowns`

**Parameters:** None

**Success Response:**
- **Code:** 200
- **Content:**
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
    "image_path": "gowns/sample1.jpg",
    "description": "Beautiful black graduation gown with classic design",
    "created_at": "2026-05-29T10:30:00.000000Z",
    "updated_at": "2026-05-29T10:30:00.000000Z"
  },
  {
    "id": 2,
    "gown_name": "Wedding Gown White",
    "category": "Wedding",
    "size": "M",
    "color": "White",
    "rental_price": "2000.00",
    "quantity": 3,
    "status": "Available",
    "image_path": "gowns/sample2.jpg",
    "description": "Elegant white wedding gown",
    "created_at": "2026-05-29T10:35:00.000000Z",
    "updated_at": "2026-05-29T10:35:00.000000Z"
  }
]
```

**Example Usage:**

Using Curl:
```bash
curl -X GET "http://localhost:8000/api/gowns" \
  -H "Accept: application/json"
```

Using JavaScript/Fetch:
```javascript
fetch('http://localhost:8000/api/gowns')
  .then(response => response.json())
  .then(data => console.log(data))
  .catch(error => console.error('Error:', error));
```

Using Dart (Flutter):
```dart
final response = await http.get(
  Uri.parse('http://localhost:8000/api/gowns'),
  headers: {'Accept': 'application/json'},
);

if (response.statusCode == 200) {
  final gowns = jsonDecode(response.body);
  print(gowns);
} else {
  print('Failed to load gowns');
}
```

---

### 2. Get Specific Gown

Retrieves details of a specific gown by ID.

**Endpoint:** `GET /api/gowns/{id}`

**URL Parameters:**
- `id` (required) - Integer. The ID of the gown to retrieve.

**Success Response:**
- **Code:** 200
- **Content:**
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
  "image_path": "gowns/sample1.jpg",
  "description": "Beautiful black graduation gown with classic design",
  "created_at": "2026-05-29T10:30:00.000000Z",
  "updated_at": "2026-05-29T10:30:00.000000Z"
}
```

**Error Response:**
- **Code:** 404 Not Found
- **Content:**
```json
{
  "message": "Not found"
}
```

**Example Usage:**

Using Curl:
```bash
curl -X GET "http://localhost:8000/api/gowns/1" \
  -H "Accept: application/json"
```

Using JavaScript/Fetch:
```javascript
const gownId = 1;

fetch(`http://localhost:8000/api/gowns/${gownId}`)
  .then(response => {
    if (!response.ok) throw new Error('Gown not found');
    return response.json();
  })
  .then(data => console.log(data))
  .catch(error => console.error('Error:', error));
```

Using Dart (Flutter):
```dart
final gownId = 1;
final response = await http.get(
  Uri.parse('http://localhost:8000/api/gowns/$gownId'),
  headers: {'Accept': 'application/json'},
);

if (response.statusCode == 200) {
  final gown = jsonDecode(response.body);
  print(gown);
} else if (response.statusCode == 404) {
  print('Gown not found');
} else {
  print('Failed to load gown');
}
```

---

## Response Data Structure

### Gown Object

| Field | Type | Description | Example |
|-------|------|-------------|---------|
| id | Integer | Unique identifier | `1` |
| gown_name | String | Name of the gown | `"Graduation Gown Black"` |
| category | String | Category classification | `"Graduation"` |
| size | String | Size (S, M, L, XL) | `"L"` |
| color | String | Color of the gown | `"Black"` |
| rental_price | String (Decimal) | Price in PHP | `"500.00"` |
| quantity | Integer | Number available | `5` |
| status | String | Status (Available, Rented, Maintenance) | `"Available"` |
| image_path | String | Path to image (nullable) | `"gowns/sample1.jpg"` |
| description | String | Additional details (nullable) | `"Beautiful gown..."` |
| created_at | String (Timestamp) | Creation date & time | `"2026-05-29T10:30:00.000000Z"` |
| updated_at | String (Timestamp) | Last update date & time | `"2026-05-29T10:30:00.000000Z"` |

### Status Values

- **Available** - Gown is available for rental
- **Rented** - Gown is currently rented
- **Maintenance** - Gown is under maintenance

### Size Values

- **S** - Small
- **M** - Medium
- **L** - Large
- **XL** - Extra Large

### Category Examples

- Graduation
- Wedding
- Ball Gown
- Cocktail
- Prom
- Evening Gown
- Formal Wear

---

## Image Display

### Image Path Format

Images are stored in the public storage directory. To display an image in your mobile app:

**For local development:**
```
http://localhost:8000/storage/{image_path}
```

**For production with Ngrok:**
```
https://xxxx.ngrok-free.app/storage/{image_path}
```

### Example

If `image_path` is `"gowns/sample1.jpg"`, the full URL would be:

```
http://localhost:8000/storage/gowns/sample1.jpg
https://xxxx.ngrok-free.app/storage/gowns/sample1.jpg
```

### Handling Missing Images

If `image_path` is `null`, display a placeholder image instead:

```dart
String getImageUrl(String? imagePath, String baseUrl) {
  if (imagePath == null || imagePath.isEmpty) {
    return 'https://via.placeholder.com/300x400?text=No+Image';
  }
  return '$baseUrl/storage/$imagePath';
}
```

---

## Error Handling

### Common HTTP Status Codes

| Code | Meaning | Explanation |
|------|---------|-------------|
| 200 | OK | Request successful |
| 404 | Not Found | Requested gown does not exist |
| 500 | Server Error | Internal server error |

### Example Error Response

```json
{
  "message": "Not found"
}
```

---

## Rate Limiting

Currently, there are **no rate limits** implemented. This can be added in the future for production use.

---

## CORS Policy

The API allows requests from any origin. For security in production, configure CORS to allow only specific domains.

---

## FlutterFlow Integration Steps

### Step 1: Create API Call

1. In FlutterFlow, go to **Backend** → **API Calls**
2. Click **Create** → **REST API**

### Step 2: Configure Endpoints

**Endpoint 1: Get All Gowns**
- **Name:** GetAllGowns
- **Method:** GET
- **URL:** `https://xxxx.ngrok-free.app/api/gowns`
- **Request Headers:**
  ```
  Accept: application/json
  ```

**Endpoint 2: Get Single Gown**
- **Name:** GetGown
- **Method:** GET
- **URL:** `https://xxxx.ngrok-free.app/api/gowns/{gown_id}`
- **URL Parameters:**
  - `gown_id` (String)

### Step 3: Add to Page

1. Create a **ListView** component
2. Bind to `GetAllGowns` API response
3. Display gown information in list items

### Step 4: Build List Item

For each item, display:
- Gown image (or placeholder)
- Gown name
- Category badge
- Rental price
- Status badge
- On tap → Navigate to detail page

### Step 5: Create Detail Page

1. Create new page: "GownDetail"
2. Add `GetGown` API call with gown ID parameter
3. Display full gown information
4. Show image in larger format
5. Display description

---

## Testing the API

### Using cURL

```bash
# Get all gowns
curl -X GET "http://localhost:8000/api/gowns"

# Get specific gown
curl -X GET "http://localhost:8000/api/gowns/1"
```

### Using Postman

1. Open Postman
2. Create new Request
3. Method: **GET**
4. URL: `http://localhost:8000/api/gowns`
5. Click **Send**

### Using Python

```python
import requests

# Get all gowns
response = requests.get('http://localhost:8000/api/gowns')
gowns = response.json()
print(gowns)

# Get specific gown
response = requests.get('http://localhost:8000/api/gowns/1')
gown = response.json()
print(gown)
```

---

## Future Enhancements

- [ ] Add authentication (API tokens, OAuth)
- [ ] Add pagination support
- [ ] Add filtering by status, category, size
- [ ] Add search functionality
- [ ] Add sorting options
- [ ] Implement rate limiting
- [ ] Add booking endpoints
- [ ] Add review endpoints
- [ ] Cache responses for better performance

---

## Support

For issues or questions about the API, refer to:
- Main README: See `README.md`
- Laravel Documentation: https://laravel.com/docs
- API Design Best Practices: https://jsonapi.org/

---

**API Version:** 1.0  
**Last Updated:** May 29, 2026
