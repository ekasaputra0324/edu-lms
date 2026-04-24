# EduGaeni - Learning Management System

**EduGaeni** adalah platform Learning Management System (LMS) berbasis web dan mobile yang dirancang untuk memberikan pengalaman belajar online yang lengkap — mulai dari manajemen kursus, video streaming, kuis interaktif, hingga sertifikasi digital.

---

## Tech Stack

| Layer | Teknologi |
|-------|-----------|
| Backend | Laravel 12 (PHP 8.2+) |
| Database | MySQL 8.0+ |
| Authentication | JWT (API), Session (Web), Google OAuth 2.0, Google 2FA (Admin) |
| Payment Gateway | Midtrans (Snap + Core API) |
| Video Hosting | Bunny.net Stream (HLS) |
| Push Notification | Firebase Cloud Messaging (FCM) |
| Real-time | Laravel Reverb (WebSocket) |
| PDF Generation | DomPDF + QR Code |
| Audit Logging | Spatie Activity Log |

---

## Arsitektur Sistem

```
┌─────────────────────────────────────────────────────────────────┐
│                         CLIENT LAYER                            │
│                                                                 │
│   ┌──────────────┐   ┌──────────────┐   ┌──────────────┐       │
│   │  Mobile App  │   │  Web Student  │   │ Admin Panel  │       │
│   │  (REST API)  │   │  (Blade SSR) │   │ (Blade SSR)  │       │
│   │  JWT Auth    │   │  Session Auth│   │ Session+2FA  │       │
│   └──────┬───────┘   └──────┬───────┘   └──────┬───────┘       │
└──────────┼──────────────────┼──────────────────┼────────────────┘
           │                  │                  │
           ▼                  ▼                  ▼
┌─────────────────────────────────────────────────────────────────┐
│                     APPLICATION LAYER                           │
│                        Laravel 12                               │
│                                                                 │
│  ┌────────────┐   ┌──────────────┐   ┌───────────────────┐     │
│  │ API Routes │   │  Web Routes  │   │  Admin Routes     │     │
│  │ /api/*     │   │  /*          │   │  /admin/*         │     │
│  │ 14 Ctrl    │   │  6 Ctrl      │   │  20 Ctrl          │     │
│  └─────┬──────┘   └──────┬───────┘   └────────┬──────────┘     │
│        │                 │                     │                │
│        └─────────────────┼─────────────────────┘                │
│                          ▼                                      │
│  ┌──────────────────────────────────────────────────────────┐   │
│  │                   Middleware Layer                        │   │
│  │  AdminMiddleware · StudentMiddleware · TrackLastActive    │   │
│  └──────────────────────────┬───────────────────────────────┘   │
│                             ▼                                   │
│  ┌──────────────────────────────────────────────────────────┐   │
│  │              Models (26 Eloquent Models)                  │   │
│  │  User · Course · Material · Video · Quiz · Payment       │   │
│  │  Transaction · Certificate · MembershipPlan · Voucher    │   │
│  │  Review · Notification · NewsEvent · Instructor · etc.   │   │
│  └──────────────────────────┬───────────────────────────────┘   │
│                             ▼                                   │
│  ┌──────────────────────────────────────────────────────────┐   │
│  │                    Services Layer                         │   │
│  │  BunnyStreamService · FcmService · LevelService          │   │
│  └──────────────────────────────────────────────────────────┘   │
└──────────────────────────────┬──────────────────────────────────┘
                               │
         ┌─────────────────────┼─────────────────────┐
         ▼                     ▼                     ▼
┌────────────────┐  ┌──────────────────┐  ┌──────────────────┐
│    MySQL DB    │  │  External APIs   │  │  File Storage    │
│                │  │                  │  │                  │
│ 30+ tables     │  │ Midtrans         │  │ Thumbnails       │
│ UUID keys      │  │ Bunny.net Stream │  │ Avatars          │
│                │  │ Firebase FCM     │  │ Teaching files   │
│                │  │ Google OAuth     │  │ Certificates     │
│                │  │ Google 2FA       │  │ Partner logos    │
└────────────────┘  └──────────────────┘  └──────────────────┘
```

---

## Fitur Utama

### Manajemen Kursus
- CRUD kursus dengan multiple instructor
- Materi bertingkat (video & kuis per section)
- Draft/published status
- Level klasifikasi (beginner, intermediate, advanced)
- Kategori kursus (TypeCourse)
- Slug URL-friendly

### Video Streaming
- Hosting via **Bunny.net Stream** dengan protokol HLS
- Tracking progress video per user (VideoWatch)
- Teaching material (PDF/file) per video
- Tools yang terhubung ke setiap video

### Sistem Kuis
- Soal pilihan ganda (A, B, C, D)
- Time limit per kuis
- Riwayat percobaan (attempts) dengan scoring
- Passing score sebagai syarat sertifikat

### Pembayaran (Midtrans)
- Integrasi **Midtrans Snap** + Core API
- Metode: kartu kredit, transfer bank (BCA, BNI, BRI, Mandiri, Permata), e-wallet
- Sistem voucher diskon (persentase/nominal, publik/privat, khusus user baru)
- Kursus gratis via voucher 100%
- Riwayat transaksi & kirim receipt via email

### Membership / Langganan
- Paket: bulanan, tahunan, lifetime, custom
- Featured plan display
- Manajemen langganan aktif dengan expiry otomatis

### Sertifikat Digital
- Generate otomatis setelah kursus selesai
- Nomor unik (format: `ENC-YYYYMMDD-XXXXX`)
- Download PDF dengan QR Code
- Syarat: score kuis >= passing score kursus

### Notifikasi
- Push notification via **Firebase Cloud Messaging**
- Notifikasi in-app (read/unread)
- Device token management untuk mobile
- Bulk send dari admin panel

### Autentikasi
- Register/login email + password
- **Google OAuth 2.0** (login & register)
- Email verification dengan kode OTP
- Forgot/reset password via email
- **Google 2FA** (TOTP) untuk admin

### Admin Panel
- Dashboard dengan monitoring user online
- Manajemen user (suspend, export CSV)
- CRUD kursus, materi, instruktur, tools
- Moderasi review
- Kirim notifikasi ke user
- Activity log / audit trail (Spatie)
- Partner logo management
- News & events posting

---

## Struktur Direktori

```
encore-api/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/           # 20 controller (dashboard, CRUD, dll)
│   │   │   ├── Api/             # 14 controller (mobile REST API)
│   │   │   └── Web/             # 6 controller (student web interface)
│   │   └── Middleware/
│   │       ├── AdminMiddleware
│   │       ├── StudentMiddleware
│   │       ├── TrackLastActive
│   │       └── LogApiRequest
│   ├── Models/                  # 26 Eloquent models (UUID primary keys)
│   └── Services/                # BunnyStream, FCM, Level
├── config/
│   ├── services.php             # Firebase, Bunny, Google, Stripe
│   ├── midtrans.php             # Midtrans payment gateway
│   ├── jwt.php                  # JWT token config
│   └── auth.php                 # Guards: api (JWT), web (session)
├── database/
│   ├── migrations/              # 30+ migration files
│   └── seeders/
├── resources/views/
│   ├── admin/                   # Admin panel (Blade)
│   ├── user/                    # Student dashboard (Blade)
│   └── *.blade.php              # Landing, catalog, legal pages
├── routes/
│   ├── api.php                  # REST API endpoints (JWT protected)
│   └── web.php                  # Web routes (session protected)
└── storage/
    └── app/firebase/            # Firebase service account JSON
```

---

## API Endpoints

### Public (Tanpa Auth)

| Method | Endpoint | Deskripsi |
|--------|----------|-----------|
| POST | `/api/register` | Registrasi user baru |
| POST | `/api/login` | Login, return JWT token |
| POST | `/api/auth/google` | Login/register via Google |
| POST | `/api/forgot-password` | Request reset password |
| POST | `/api/verify-email` | Verifikasi email (OTP) |
| POST | `/api/resend-verification-code` | Kirim ulang kode verifikasi |
| GET | `/api/news-events` | Daftar berita & event |
| GET | `/api/membership-plans` | Daftar paket membership |
| POST | `/api/payments/callback` | Midtrans webhook callback |

### Protected (JWT Required)

| Method | Endpoint | Deskripsi |
|--------|----------|-----------|
| **Kursus** |||
| GET | `/api/courses` | Daftar kursus |
| GET | `/api/courses/{id}` | Detail kursus |
| GET | `/api/type-courses` | Kategori kursus |
| GET | `/api/my-courses` | Kursus yang sudah dibeli |
| **Materi & Video** |||
| GET | `/api/courses/{id}/materials` | Materi kursus |
| GET | `/api/videos/{id}` | Detail video |
| GET | `/api/videos/{id}/stream` | HLS video streaming |
| POST | `/api/videos/{id}/watched` | Tandai video sudah ditonton |
| **Kuis** |||
| GET | `/api/quizzes/{id}` | Detail kuis + soal |
| POST | `/api/quizzes/{id}/submit` | Submit jawaban kuis |
| GET | `/api/quizzes/{id}/attempts/{attemptId}` | Review hasil kuis |
| **Pembayaran** |||
| POST | `/api/payments/create` | Buat pembayaran (Midtrans Snap) |
| POST | `/api/payments/charge` | Charge bank transfer |
| GET | `/api/payments/{id}/status` | Cek status pembayaran |
| **Transaksi** |||
| GET | `/api/transactions` | Riwayat transaksi |
| GET | `/api/transactions/{id}` | Detail transaksi |
| POST | `/api/transactions/{id}/send-receipt` | Kirim receipt via email |
| **Sertifikat** |||
| GET | `/api/certificates` | Daftar sertifikat |
| POST | `/api/certificates/claim/{courseId}` | Klaim sertifikat |
| GET | `/api/certificates/{id}/download` | Download PDF |
| **Voucher** |||
| POST | `/api/vouchers/check` | Validasi kode voucher |
| GET | `/api/my-vouchers` | Voucher milik user |
| **Review** |||
| GET | `/api/courses/{id}/reviews` | Review kursus |
| POST | `/api/courses/{id}/reviews` | Tambah review |
| **Membership** |||
| POST | `/api/memberships/subscribe` | Langganan paket |
| GET | `/api/my-membership` | Membership aktif |
| **Profil & Notifikasi** |||
| GET/PUT | `/api/profile` | Kelola profil |
| POST | `/api/profile/photo` | Upload foto profil |
| GET | `/api/notifications` | Daftar notifikasi |
| POST | `/api/notifications/{id}/read` | Tandai sudah dibaca |
| POST | `/api/device-tokens` | Register device token (FCM) |

---

## Web Routes (Student)

| URL | Deskripsi |
|-----|-----------|
| `/` | Landing page |
| `/courses` | Katalog kursus (search & filter) |
| `/courses/{slug}` | Detail kursus |
| `/login` | Login (email + Google OAuth) |
| `/register` | Registrasi (email + Google OAuth) |
| `/membership` | Halaman paket membership |
| `/user/overview` | Dashboard siswa |
| `/user/my-classes` | Kursus yang diikuti |
| `/user/checkout/{course}` | Halaman checkout |
| `/user/certificates` | Daftar sertifikat |
| `/user/transactions` | Riwayat transaksi |
| `/user/profile` | Profil pengguna |

---

## Admin Routes

| URL | Deskripsi |
|-----|-----------|
| `/admin/login` | Login admin (+ 2FA) |
| `/admin/dashboard` | Dashboard utama |
| `/admin/courses` | Kelola kursus & materi |
| `/admin/instructors` | Kelola instruktur |
| `/admin/users` | Kelola user (suspend, export) |
| `/admin/transactions` | Lihat & export transaksi |
| `/admin/vouchers` | Kelola voucher diskon |
| `/admin/memberships` | Kelola paket membership |
| `/admin/certificates` | Lihat sertifikat |
| `/admin/reviews` | Moderasi review |
| `/admin/news-events` | Kelola berita & event |
| `/admin/notifications` | Kirim notifikasi |
| `/admin/activity-logs` | Audit trail |

---

## Setup & Instalasi

### Persyaratan
- PHP >= 8.2
- Composer
- MySQL >= 8.0
- Node.js >= 18

### Langkah Instalasi

```bash
# 1. Clone & install dependencies
git clone <repository-url>
cd encore-api
composer install
npm install

# 2. Setup environment
cp .env.example .env
php artisan key:generate
php artisan jwt:secret

# 3. Konfigurasi .env (lihat bagian Environment Variables)

# 4. Database
php artisan migrate
php artisan db:seed    # (opsional)

# 5. Jalankan
php artisan serve      # Server: http://localhost:8000
php artisan reverb:start  # WebSocket (terminal terpisah)
```

---

## Environment Variables

| Variable | Deskripsi |
|----------|-----------|
| `DB_*` | Koneksi database MySQL |
| `JWT_SECRET` | Secret key untuk JWT authentication |
| `GOOGLE_CLIENT_ID` | Google OAuth 2.0 Client ID |
| `MIDTRANS_SERVER_KEY` | Midtrans server key |
| `MIDTRANS_CLIENT_KEY` | Midtrans client key |
| `BUNNY_STREAM_API_KEY` | Bunny.net Stream API key |
| `BUNNY_STREAM_LIBRARY_ID` | Bunny.net library ID |
| `BUNNY_STREAM_CDN_HOSTNAME` | Bunny.net CDN hostname |
| `FIREBASE_PROJECT_ID` | Firebase project ID |
| `FIREBASE_CREDENTIALS` | Path ke Firebase service account JSON |
| `MAIL_*` | SMTP email (Gmail App Password) |
| `STRIPE_*` | Stripe payment (secondary) |
| `REVERB_*` | Laravel Reverb WebSocket config |

---

## Payment Flow

```
Student pilih kursus
        │
        ▼
Cek voucher (opsional) ──→ Diskon 100%? ──→ Langsung akses
        │
        ▼
Buat Payment (Midtrans Snap)
        │
        ▼
Redirect ke Midtrans ──→ Pilih metode bayar
        │                  (CC, Bank Transfer, E-Wallet)
        ▼
Midtrans Webhook callback
        │
        ▼
Update status payment ──→ Push notification (FCM)
        │
        ▼
Student bisa akses kursus
```

---

## Troubleshooting

```bash
# Clear semua cache
php artisan cache:clear && php artisan config:clear && php artisan route:clear

# Regenerate JWT secret
php artisan jwt:secret --force

# Fix storage permissions
chmod -R 775 storage bootstrap/cache

# Cek daftar routes
php artisan route:list

# Monitor log real-time
php artisan pail
```

---

## License

All rights reserved. &copy; EduGaeni
