# API Guide - Encore Learning Management System

## 🎯 Project Scope

**Laravel App ini terdiri dari:**
- **Web Interface**: Hanya untuk instructor/teacher
- **REST API**: Untuk student mobile app (tidak ada web interface student)

## 🔐 Authentication

### JWT Token Authentication

Encore API menggunakan JWT (JSON Web Token) untuk authentication API endpoints student mobile app.

#### Login API

```http
POST /api/login
Content-Type: application/json

{
    "email": "teacher@encore.com", 
    "password": "password123"
}
```

**Response Success:**
```json
{
    "success": true,
    "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
    "user": {
        "id": "uuid",
        "email": "teacher@encore.com",
        "role": 2,
        "instructor": {
            "id": "uuid",
            "name": "John Teacher"
        }
    }
}
```

#### Menggunakan Token

Semua endpoint yang memerlukan authentication harus menyertakan header:

```http
Authorization: Bearer your_jwt_token_here
```

## 📚 Core API Endpoints

### 1. Profile Management

#### Get User Profile
```http
GET /api/profile
Authorization: Bearer {token}
```

#### Update Family Info
```http
PUT /api/family
Authorization: Bearer {token}
Content-Type: application/json

{
    "father_name": "John Doe",
    "mother_name": "Jane Doe",
    "address": "123 Main St",
    "phone": "+1234567890"
}
```

### 2. Classes Management

#### List All Classes
```http
GET /api/classes
Authorization: Bearer {token}
```

#### Create New Class
```http
POST /api/classes
Authorization: Bearer {token}
Content-Type: application/json

{
    "name": "Piano Beginner",
    "description": "Basic piano lessons",
    "instructor_id": "uuid",
    "category_id": "uuid",
    "location_id": "uuid",
    "time_id": "uuid",
    "type_id": "uuid",
    "season_id": "uuid",
    "max_students": 10,
    "price": 100.00
}
```

#### Get Classes by Instructor
```http
GET /api/classes/instructor/{instructorId}
Authorization: Bearer {token}
```

### 3. Students Management

#### List Students
```http
GET /api/students
Authorization: Bearer {token}
```

#### Get Student Details
```http
GET /api/students/{studentId}
Authorization: Bearer {token}
```

#### Get Student's Classes
```http
GET /api/students/{studentId}/classes
Authorization: Bearer {token}
```

#### Get Student's Schedules
```http
GET /api/students/{studentId}/schedules
Authorization: Bearer {token}
```

### 4. Schedules

#### List All Schedules
```http
GET /api/schedules
Authorization: Bearer {token}
```

#### Today's Schedules
```http
GET /api/schedules/today
Authorization: Bearer {token}
```

#### Upcoming Schedules
```http
GET /api/schedules/upcoming
Authorization: Bearer {token}
```

#### Create Schedule
```http
POST /api/schedules
Authorization: Bearer {token}
Content-Type: application/json

{
    "class_id": "uuid",
    "date": "2024-01-15",
    "start_time": "10:00:00",
    "end_time": "11:00:00",
    "status": "scheduled"
}
```

### 5. Chat/Messaging

#### Get Conversations
```http
GET /api/chat/conversations
Authorization: Bearer {token}
```

#### Get Class Messages
```http
GET /api/chat/class/{classId}/messages
Authorization: Bearer {token}
```

#### Send Message
```http
POST /api/chat/send
Authorization: Bearer {token}
Content-Type: application/json

{
    "class_id": "uuid",
    "message": "Hello everyone!",
    "message_type": "text"
}
```

#### Send Message with File
```http
POST /api/chat/send
Authorization: Bearer {token}
Content-Type: multipart/form-data

class_id: uuid
message: Check this file
message_type: file
attachment: [file upload]
```

### 6. File Management

#### Upload File
```http
POST /api/files
Authorization: Bearer {token}
Content-Type: multipart/form-data

title: Lesson Plan
description: Piano lesson plan for beginners
file: [file upload]
category: lesson_plan
```

#### Download File
```http
GET /api/files/{fileId}/download
Authorization: Bearer {token}
```

#### File Statistics
```http
GET /api/files/{fileId}/stats
Authorization: Bearer {token}
```

### 7. Attendance

#### Record Attendance
```http
POST /api/attendances
Authorization: Bearer {token}
Content-Type: application/json

{
    "schedule_id": "uuid",
    "student_id": "uuid", 
    "status": "present",
    "notes": "Good participation"
}
```

#### Get Attendance History
```http
GET /api/students/{studentId}/attendance
Authorization: Bearer {token}
```

### 8. Payments (Stripe Integration)

#### Create Payment Intent
```http
POST /api/payments/create-payment-intent
Authorization: Bearer {token}
Content-Type: application/json

{
    "amount": 10000,
    "currency": "usd",
    "class_id": "uuid",
    "student_id": "uuid"
}
```

#### Payment History
```http
GET /api/payments/history
Authorization: Bearer {token}
```

## 📡 WebSocket Events

### Real-time Chat

#### Join Channel
```javascript
Echo.join(`class.${classId}`)
    .here((users) => {
        console.log('Users in class:', users);
    })
    .joining((user) => {
        console.log('User joined:', user);
    })
    .leaving((user) => {
        console.log('User left:', user);
    });
```

#### Listen for Messages
```javascript
Echo.channel(`class.${classId}`)
    .listen('MessageSent', (e) => {
        console.log('New message:', e.message);
    });
```

#### Update Typing Status
```http
POST /api/chat/typing
Authorization: Bearer {token}
Content-Type: application/json

{
    "class_id": "uuid",
    "is_typing": true
}
```

## 🔧 API Response Format

### Success Response
```json
{
    "success": true,
    "data": {
        // Response data
    },
    "message": "Operation successful"
}
```

### Error Response
```json
{
    "success": false,
    "error": "Error message",
    "errors": {
        "field": ["Validation error message"]
    }
}
```

### Pagination Response
```json
{
    "success": true,
    "data": [...],
    "meta": {
        "current_page": 1,
        "last_page": 5,
        "per_page": 15,
        "total": 75
    }
}
```

## 📊 HTTP Status Codes

| Code | Meaning |
|------|---------|
| 200 | OK - Request successful |
| 201 | Created - Resource created |
| 400 | Bad Request - Invalid input |
| 401 | Unauthorized - Authentication required |
| 403 | Forbidden - Access denied |
| 404 | Not Found - Resource not found |
| 422 | Unprocessable Entity - Validation error |
| 500 | Internal Server Error |

## 🔍 Testing API

### Postman Setup

1. Import collection dari `docs/API_DOCUMENTATION.md`
2. Set environment variables:
   - `base_url`: http://localhost:8000
   - `auth_token`: Bearer token dari login

### cURL Examples

#### Login
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"teacher@encore.com","password":"password123"}'
```

#### Get Profile
```bash
curl -X GET http://localhost:8000/api/profile \
  -H "Authorization: Bearer your_token_here"
```

#### Create Class
```bash
curl -X POST http://localhost:8000/api/classes \
  -H "Authorization: Bearer your_token_here" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Piano Advanced",
    "description": "Advanced piano techniques",
    "max_students": 5,
    "price": 150.00
  }'
```

## 🐛 Common API Errors

### Authentication Errors

**Token Expired:**
```json
{
    "success": false,
    "error": "Token has expired"
}
```
**Solution:** Login ulang untuk mendapatkan token baru

**Invalid Token:**
```json
{
    "success": false,
    "error": "Token invalid"
}
```
**Solution:** Pastikan format header `Authorization: Bearer {token}`

### Validation Errors

```json
{
    "success": false,
    "error": "The given data was invalid.",
    "errors": {
        "email": ["The email field is required."],
        "password": ["The password must be at least 8 characters."]
    }
}
```

### Permission Errors

```json
{
    "success": false,
    "error": "You don't have permission to access this resource"
}
```
**Solution:** Pastikan user memiliki role yang tepat (instructor/student/admin)

## 📝 Rate Limiting

API menggunakan rate limiting:
- **Default**: 60 requests per minute
- **Authentication endpoints**: 5 attempts per minute
- **File uploads**: 10 requests per minute

Header response:
```
X-RateLimit-Limit: 60
X-RateLimit-Remaining: 59
X-RateLimit-Reset: 1640995200
```
