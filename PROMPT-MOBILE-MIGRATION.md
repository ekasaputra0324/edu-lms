# Prompt: Migrasi Flutter Mobile App (Encore LMS)

Saya punya app Flutter mobile di folder `encore-mobile/` yang sebelumnya sangat kompleks (50+ model, messaging, scheduling, monthly billing, families, dll). Backend sudah di-simplify total. Sekarang saya butuh kamu **rewrite/modifikasi Flutter app** supaya sesuai backend baru.

---

## ARSITEKTUR BACKEND BARU

### Database Schema (12 tabel)
```
users          → id, name, email, password, role(admin/siswa), number_phone, address
type_courses   → id, name
instructors    → id, name, role, avatar(nullable)
courses        → id, title, thumbnail, desc, type_courses_id(FK), instructor_id(FK nullable), price, date_publish
videos         → id, name, link, file, desc
materials      → id, name, video_id(FK), course_id(FK), order
tools          → id, name
tool_video     → tool_id, video_id (pivot)
vouchers       → id, code, discount_type, discount_value, min_purchase, max_discount, quota, used_count, start_date, end_date, is_active
payments       → id, method, amount, date, status(pending/success/failed/expired), payment_gateway_id, payment_gateway_response
transactions   → id, user_id(FK), course_id(FK), payment_id(FK), voucher_id(FK nullable), date, grand_total, discount_amount, apply_voucher
reviews        → id, user_id(FK), course_id(FK), rating(1-5), comment
```

### Bisnis Rules
- **Hanya 2 role**: `admin` (web only) dan `siswa` (mobile app)
- **Instructor** adalah entitas terpisah (tabel `instructors`) dengan name, role/specialty, dan avatar. Course berelasi ke instructor via `instructor_id` FK
- **Pembayaran 1x per course** (bukan monthly/subscription)
- **Voucher**: bisa percentage atau fixed discount
- **Review**: 1 user hanya bisa review 1x per course, harus sudah beli
- **Content locking**: materials/video tersembunyi (link/file hidden) jika belum beli course
- **TIDAK ADA lagi**: monthly payment, families, students, schedules, messaging/websocket, trial enrollment, trade requests, financial assistance, attendance, notification system, email verification flow, plan selection

---

## API ENDPOINTS (Base URL: `http://127.0.0.1:8000/api`)

### Headers Wajib
```
Accept: application/json
Content-Type: application/json
Authorization: Bearer {token}  ← untuk endpoint yang butuh auth
```

### Response Format Standard
```json
// Success
{ "success": true, "message": "Success", "data": { ... } }

// Error
{ "success": false, "message": "Error message", "errors": { ... } }

// Paginated
{ "success": true, "message": "Success", "data": { "current_page": 1, "data": [...], "last_page": 5, "per_page": 10, "total": 48 } }
```

### 1. AUTH (Public - tanpa token)

#### POST /register
```
Request:
{
  "name": "string|required",
  "email": "string|required|email|unique",
  "password": "string|required|min:6",
  "password_confirmation": "string|required",
  "number_phone": "string|optional",
  "address": "string|optional"
}

Response 201:
{
  "success": true,
  "message": "Registrasi berhasil",
  "data": {
    "user": { "id": 1, "name": "Budi", "email": "budi@gmail.com", "role": "siswa", "number_phone": "081...", "address": "Jakarta" },
    "token": "eyJ...",
    "token_type": "bearer"
  }
}
```

#### POST /login
```
Request:
{ "email": "string|required", "password": "string|required" }

Response 200:
{
  "success": true,
  "message": "Login berhasil",
  "data": {
    "user": { "id": 1, "name": "Budi", "email": "budi@gmail.com", "role": "siswa", ... },
    "token": "eyJ...",
    "token_type": "bearer"
  }
}

Error 401: { "success": false, "message": "Email atau password salah" }
```
Note: Login hanya untuk role `siswa`. Admin tidak bisa login via API.

#### POST /forgot-password
```
Request: { "email": "string|required|exists" }
Response: { "success": true, "message": "Link reset password telah dikirim ke email" }
```

### 2. AUTH (Protected - butuh token)

#### POST /logout
```
Response: { "success": true, "message": "Logout berhasil" }
```

### 3. PROFILE

#### GET /profile
```
Response: { "success": true, "data": { "id": 1, "name": "Budi", "email": "budi@gmail.com", "role": "siswa", "number_phone": "081...", "address": "Jakarta" } }
```

#### PUT /profile
```
Request:
{ "name": "string|optional", "number_phone": "string|optional", "address": "string|optional" }

Response: { "success": true, "message": "Profil berhasil diperbarui", "data": { ...updated user } }
```

### 4. COURSES

#### GET /courses?type_courses_id=1&search=laravel&per_page=10&page=1
```
Response (paginated):
{
  "success": true,
  "data": {
    "current_page": 1,
    "data": [
      {
        "id": 1,
        "title": "UI/UX Design Masterclass",
        "thumbnail": null,
        "desc": "Pelajari semua...",
        "type_courses_id": 1,
        "instructor_id": 1,
        "price": "299000.00",
        "date_publish": "2026-02-20",
        "type_course": { "id": 1, "name": "Design" },
        "instructor": { "id": 1, "name": "Pak Dimas Prasetyo", "role": "Instruktur Design", "avatar": null },
        "reviews_count": 2,
        "reviews_avg_rating": "4.5000"
      }
    ],
    "last_page": 1,
    "per_page": 10,
    "total": 5
  }
}
```
Note: Hanya course yang sudah dipublish (`date_publish <= now()`) yang muncul.

#### GET /courses/{id}
```
Response: course detail + materials + latest 5 reviews + type_course + reviews_count + reviews_avg_rating
{
  "success": true,
  "data": {
    "id": 1,
    "title": "UI/UX Design Masterclass",
    "thumbnail": null,
    "desc": "...",
    "instructor_id": 1,
    "price": "299000.00",
    "date_publish": "2026-02-20",
    "type_course": { "id": 1, "name": "Design" },
    "instructor": { "id": 1, "name": "Pak Dimas Prasetyo", "role": "Instruktur Design", "avatar": null },
    "materials": [
      { "id": 1, "name": "Pengenalan UI/UX", "order": 1, "video": { "id": 1, "name": "...", "link": "...", "desc": "..." } }
    ],
    "reviews": [
      { "id": 1, "rating": 5, "comment": "Bagus!", "user": { "id": 2, "name": "Budi" } }
    ],
    "reviews_count": 2,
    "reviews_avg_rating": "4.5000"
  }
}
```

#### GET /type-courses
```
Response:
{ "success": true, "data": [ { "id": 1, "name": "Design", "courses_count": 2 }, { "id": 2, "name": "Programming", "courses_count": 2 } ] }
```

### 5. MATERIALS & VIDEOS

#### GET /courses/{courseId}/materials
```
Response:
{
  "success": true,
  "data": {
    "course": { "id": 1, "title": "UI/UX Design Masterclass" },
    "has_purchased": true/false,
    "materials": [
      {
        "id": 1, "name": "Pengenalan UI/UX", "order": 1, "is_locked": false,
        "video": { "id": 1, "name": "...", "link": "https://youtube...", "desc": "..." }
      }
    ]
  }
}
```
Note: Jika `is_locked: true`, field `link` dan `file` di video disembunyikan oleh backend.

#### GET /materials/{id}
```
Response: { "success": true, "data": { "material": { ... + video + tools }, "is_locked": true/false } }
```

#### GET /videos/{id}
```
Response: { "success": true, "data": { "video": { id, name, link, file, desc, tools: [...] }, "is_locked": true/false } }
```

#### GET /videos/{videoId}/tools
```
Response: { "success": true, "data": [ { "id": 1, "name": "Figma" }, { "id": 2, "name": "Photoshop" } ] }
```

### 6. PAYMENT

#### POST /payments/create
```
Request:
{
  "course_id": 1,
  "method": "bank_transfer",
  "voucher_code": "DISKON20"  ← optional
}

Response 201:
{
  "success": true,
  "message": "Pembayaran berhasil",
  "data": {
    "transaction": {
      "id": 1, "user_id": 2, "course_id": 1, "payment_id": 1, "voucher_id": 1,
      "date": "2026-03-22", "grand_total": 239200, "discount_amount": 59800, "apply_voucher": true,
      "course": { ... },
      "payment": { "id": 1, "method": "bank_transfer", "amount": 239200, "status": "success" }
    },
    "payment": { ... }
  }
}

Error 400 (sudah beli): { "success": false, "message": "Anda sudah membeli course ini" }
```
Note: Saat ini payment langsung `status: success` (belum integrasi gateway). Nanti bisa diintegrasikan Midtrans.

### 7. TRANSACTIONS

#### GET /transactions?per_page=10&page=1
```
Response (paginated): list of user's transactions + course + payment + voucher info
```

#### GET /transactions/{id}
```
Response: transaction detail + course + type_course + payment + voucher
```

### 8. MY COURSES (Kursus yang sudah dibeli)

#### GET /my-courses?per_page=10&page=1
```
Response (paginated): list of purchased courses (only transactions with payment status = success)
Each item includes: course + type_course + materials_count + reviews_count + reviews_avg_rating
```

#### GET /my-courses/{id}
```
Response: course detail with UNLOCKED materials (video link/file visible) + reviews
{
  "success": true,
  "data": {
    "course": { ...full course with materials + videos + tools... },
    "purchased_at": "2026-02-25"
  }
}
```

### 9. VOUCHER

#### POST /vouchers/check
```
Request: { "code": "DISKON20", "amount": 299000 }

Response:
{
  "success": true,
  "message": "Voucher valid",
  "data": {
    "voucher": { "id": 1, "code": "DISKON20", "discount_type": "percentage", "discount_value": 20 },
    "original_amount": 299000,
    "discount_amount": 59800,
    "final_amount": 239200
  }
}

Error 404: { "success": false, "message": "Voucher tidak ditemukan" }
Error 400: { "success": false, "message": "Voucher sudah tidak berlaku atau kuota habis" }
```

### 10. REVIEWS

#### GET /courses/{courseId}/reviews?per_page=10&page=1
```
Response (paginated): list of reviews + user(id, name)
```

#### POST /courses/{courseId}/reviews
```
Request: { "rating": 5, "comment": "Bagus sekali!" }
Response 201: { "success": true, "message": "Review berhasil ditambahkan", "data": { review + user } }

Error 403: "Anda harus membeli course ini terlebih dahulu"
Error 400: "Anda sudah memberikan review untuk course ini"
```

#### DELETE /reviews/{id}
```
Response: { "success": true, "message": "Review berhasil dihapus" }
```
Note: Hanya bisa hapus review sendiri.

---

## YANG PERLU DIHAPUS DARI FLUTTER APP

Hapus semua file/feature/model/service/provider/page terkait:

1. **Billing feature** (seluruh `features/billing/`) → ganti dengan payment 1x beli
2. **Message/Chat feature** (seluruh `features/message/`) → tidak ada lagi
3. **WebSocket** (`websocket_service.dart`, `websocket_diagnostic.dart`, `active_chat_service.dart`) → tidak ada lagi
4. **Firebase/FCM** (`firebase_service.dart`, `fcm_test_service.dart`, `notification_navigation_service.dart`) → tidak dipakai saat ini
5. **Cart service** (`cart_service.dart`) → tidak perlu cart, beli langsung per course
6. **Notification feature** (notification pages, services, providers) → tidak ada
7. **Students/Family** (student models, services, providers, pages) → tidak ada
8. **Schedule** (schedule models, services) → tidak ada
9. **Assignment** (assignment models, services, pages) → tidak ada
10. **Instructor detail pages** (instructor list/detail pages dari app lama) → di mobile cukup tampilkan info instructor dari response course
11. **Plan selection** (`choose_plan`, `plans` pages, `registration_plan_service`) → tidak ada plan/subscription
12. **Email verification flow** (`email_verification` page) → tidak diperlukan
13. **Trade requests** (trade request models, services, providers, pages) → tidak ada
14. **Financial assistance** (financial assistance models, services, pages) → tidak ada
15. **Monthly payment** (monthly payment models, services, providers) → tidak ada
16. **Class enrollment/trial** (`class_enrollment_service`, `student_enroll_service`) → langsung beli
17. **Contact type** (`contact_type_service`, `contact_type.dart`) → tidak ada
18. **Family image** (`family_image_service`, `family_image_provider`) → tidak ada
19. **Class location, class time, class type, interest, us_state** models → tidak ada
20. **Performance utils, offline interceptor, cache interceptor** → simplify, opsional
21. **Search parameters model** → buat yang baru sesuai filter baru (type_courses_id, search keyword saja)
22. **Message activity** (models, services, providers) → tidak ada

## YANG PERLU DIBUAT/MODIFIKASI

### Models Baru (gunakan `json_serializable` yang sudah ada)

```dart
// user_model.dart
class UserModel {
  final int id;
  final String name;
  final String email;
  final String role;
  final String? numberPhone;
  final String? address;
}

// auth_response.dart
class AuthResponse {
  final UserModel user;
  final String token;
  final String tokenType;
}

// instructor_model.dart
class InstructorModel {
  final int id;
  final String name;
  final String role;
  final String? avatar;
}

// course_model.dart
class CourseModel {
  final int id;
  final String title;
  final String? thumbnail;
  final String? desc;
  final int typeCoursesId;
  final int? instructorId;
  final String price; // "299000.00" → string from API
  final String? datePublish;
  final TypeCourseModel? typeCourse;
  final InstructorModel? instructor;
  final int? reviewsCount;
  final String? reviewsAvgRating;
}

// type_course_model.dart
class TypeCourseModel {
  final int id;
  final String name;
  final int? coursesCount;
}

// material_model.dart
class MaterialModel {
  final int id;
  final String name;
  final int videoId;
  final int courseId;
  final int order;
  final bool? isLocked;
  final VideoModel? video;
}

// video_model.dart
class VideoModel {
  final int id;
  final String name;
  final String? link;  // null jika locked
  final String? file;  // null jika locked
  final String? desc;
  final List<ToolModel>? tools;
}

// tool_model.dart
class ToolModel {
  final int id;
  final String name;
}

// transaction_model.dart
class TransactionModel {
  final int id;
  final int userId;
  final int courseId;
  final int paymentId;
  final int? voucherId;
  final String date;
  final double grandTotal;
  final double discountAmount;
  final bool applyVoucher;
  final CourseModel? course;
  final PaymentModel? payment;
  final VoucherModel? voucher;
}

// payment_model.dart
class PaymentModel {
  final int id;
  final String method;
  final double amount;
  final String date;
  final String status; // pending, success, failed, expired
}

// voucher_model.dart (untuk response check)
class VoucherCheckResponse {
  final VoucherInfo voucher;
  final double originalAmount;
  final double discountAmount;
  final double finalAmount;
}

class VoucherInfo {
  final int id;
  final String code;
  final String discountType;
  final double discountValue;
}

// review_model.dart
class ReviewModel {
  final int id;
  final int userId;
  final int courseId;
  final int rating;
  final String? comment;
  final UserModel? user; // only id + name
}
```

### Services Baru

```dart
// auth_service.dart → POST /register, POST /login, POST /logout, POST /forgot-password
// profile_service.dart → GET /profile, PUT /profile
// course_service.dart → GET /courses, GET /courses/{id}, GET /type-courses
// material_service.dart → GET /courses/{courseId}/materials, GET /materials/{id}, GET /videos/{id}, GET /videos/{id}/tools
// payment_service.dart → POST /payments/create
// transaction_service.dart → GET /transactions, GET /transactions/{id}
// my_course_service.dart → GET /my-courses, GET /my-courses/{id}
// voucher_service.dart → POST /vouchers/check
// review_service.dart → GET /courses/{courseId}/reviews, POST /courses/{courseId}/reviews, DELETE /reviews/{id}
```

### Pages/Screens Baru

```
features/
├── auth/
│   ├── pages/
│   │   ├── login_page.dart
│   │   ├── register_page.dart
│   │   └── forgot_password_page.dart
│   ├── providers/
│   └── services/
├── home/
│   ├── pages/
│   │   ├── home_page.dart          ← list courses, filter by type, search
│   │   └── course_detail_page.dart ← detail + materials preview + reviews + buy button
│   ├── providers/
│   └── widgets/
├── my_courses/
│   ├── pages/
│   │   ├── my_courses_page.dart    ← list purchased courses
│   │   └── course_content_page.dart ← unlocked materials + video player
│   ├── providers/
│   └── widgets/
├── transaction/
│   ├── pages/
│   │   ├── transactions_page.dart  ← history pembelian
│   │   └── transaction_detail_page.dart
│   ├── providers/
│   └── widgets/
├── profile/
│   ├── pages/
│   │   ├── profile_page.dart
│   │   └── edit_profile_page.dart
│   ├── providers/
│   └── widgets/
└── splash/
    └── splash_page.dart
```

### Navigation (GoRouter)

```dart
Routes:
/splash         → SplashPage (cek token, redirect)
/login          → LoginPage
/register       → RegisterPage
/forgot-password → ForgotPasswordPage
/home           → BottomNavbar → HomePage (tab 0), MyCoursesPage (tab 1), ProfilePage (tab 2)
/courses/:id    → CourseDetailPage
/my-courses/:id → CourseContentPage (unlocked materials)
/transactions   → TransactionsPage
/transactions/:id → TransactionDetailPage
/profile/edit   → EditProfilePage
```

### Bottom Navigation Bar (3 tab)
1. **Home** → Browse courses, search, filter by category
2. **My Courses** → List kursus yang sudah dibeli
3. **Profile** → Info profil, edit, logout

---

## FLOW UTAMA YANG HARUS BEKERJA

### 1. Auth Flow
```
Splash → cek token di storage → ada? → GET /profile → sukses? → Home : Login
                                → tidak ada? → Login
Login → POST /login → simpan token → Home
Register → POST /register → simpan token → Home
```

### 2. Browse & Beli Course
```
Home → GET /courses (paginated, filter, search)
     → tap course → GET /courses/{id} (detail + preview materials + reviews)
     → tap "Beli" → (optional) input voucher → POST /vouchers/check
     → confirm → POST /payments/create → sukses → navigate ke My Courses
```

### 3. Akses Materi (setelah beli)
```
My Courses → GET /my-courses
           → tap course → GET /my-courses/{id} (unlocked materials)
           → tap material → play video / view content
```

### 4. Review
```
My Courses → course detail → tap "Tulis Review" → POST /courses/{id}/reviews
           → atau lihat reviews → GET /courses/{id}/reviews
           → hapus review sendiri → DELETE /reviews/{id}
```

### 5. Transaction History
```
Profile/Menu → Transactions → GET /transactions
             → tap → GET /transactions/{id}
```

---

## KONFIGURASI

### AppConfig
```dart
class AppConfig {
  // Ganti sesuai kebutuhan
  static const String baseUrl = 'http://127.0.0.1:8000/api';

  // Android emulator: http://10.0.2.2:8000/api
  // iOS simulator: http://127.0.0.1:8000/api
}
```

### Dio Setup
```dart
final dio = Dio(BaseOptions(
  baseUrl: AppConfig.baseUrl,
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',  // ← WAJIB! Tanpa ini Laravel redirect ke web login
  },
));

// Auth interceptor: tambahkan Bearer token dari storage
// Error interceptor: handle 401 → logout & redirect ke login
```

### Token Storage
Tetap gunakan `flutter_secure_storage` yang sudah ada untuk simpan JWT token.

---

## AKUN TESTING

```
Siswa 1: budi@gmail.com / password     (sudah punya 2 course: UI/UX + Laravel)
Siswa 2: siti@gmail.com / password     (sudah punya 2 course: UI/UX + Digital Marketing)
Siswa 3: ahmad@gmail.com / password    (1 pending transaction: Flutter)
```

### Voucher Testing
```
DISKON20  → 20% discount, min purchase 200rb, max discount 100rb
HEMAT50K  → Rp50.000 fixed discount, min purchase 100rb
```

---

## DEPENDENCY YANG BISA DIHAPUS DARI pubspec.yaml

```yaml
# Hapus:
web_socket_channel     # tidak ada WebSocket lagi
firebase_core          # tidak pakai Firebase saat ini
firebase_messaging     # tidak pakai FCM
midtrans_sdk           # belum diintegrasikan (bisa ditambah nanti)
table_calendar         # tidak ada schedule
flutter_multi_formatter # tidak diperlukan
app_links              # tidak ada deep linking
flutter_pdfview        # tidak ada PDF viewer
webview_flutter        # tidak diperlukan saat ini
open_file              # tidak diperlukan
photo_view             # opsional
video_player           # opsional (jika video via YouTube link, pakai url_launcher saja)
chewie                 # opsional (sama dengan video_player)
http                   # sudah pakai Dio

# Pertahankan:
flutter_riverpod       # state management
riverpod_annotation    # code gen
go_router              # navigation
dio                    # HTTP client
json_annotation        # serialization
freezed_annotation     # optional, jika masih mau pakai
shared_preferences     # simple storage
flutter_secure_storage # token storage
image_picker           # upload foto profil (opsional)
cupertino_icons        # icons
lottie                 # animasi splash/loading
flutter_svg            # SVG icons
url_launcher           # buka link YouTube
awesome_snackbar_content # snackbar
permission_handler     # permissions
dropdown_search        # filter dropdown
```

---

## CATATAN PENTING

1. **Accept header WAJIB** `application/json` di setiap request. Tanpa ini, Laravel akan redirect ke halaman login web (bukan return JSON error).

2. **Price dari API berupa string** `"299000.00"` (decimal). Parse dengan `double.parse()` di Flutter.

3. **Pagination** menggunakan format Laravel standard. Field penting: `data.data` (array items), `data.current_page`, `data.last_page`, `data.total`.

4. **Content locking**: Backend otomatis hide field `link` dan `file` di video jika user belum beli course. Frontend cukup cek field `is_locked` yang dikembalikan API.

5. **reviews_avg_rating** dari API berupa string `"4.5000"` atau `null`. Handle di model.

6. **Thumbnail** course bisa `null`. Siapkan placeholder image.

7. **instructor** adalah object `{ id, name, role, avatar }` yang di-eager load di response course. Tampilkan nama dan role instructor di detail course.

8. Semua endpoint yang butuh auth akan return `401` jika token expired/invalid. Handle di Dio interceptor → clear token → redirect ke login.

9. **Jangan buat fitur admin** di mobile app. Admin hanya via web.
