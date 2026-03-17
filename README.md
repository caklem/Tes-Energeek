# LeaveHub — Sistem Manajemen Cuti TES Energeek

Aplikasi web manajemen cuti karyawan berbasis **Laravel 12** + **Vue 3** + **PostgreSQL** dengan fitur admin dashboard, user management, leave request tracking, dan role switcher.

---

## ⚡ QUICK START (3 Menit)

```bash
# 1. Install dependencies
composer install
npm install

# 2. Setup environment
cp .env.example .env
php artisan key:generate

# 3. Migrasi database (SQLite)
php artisan migrate

# 4. Seed data (test user & leave types)
php artisan db:seed

# 5. Build frontend
npm run build

# 6. Jalankan server (di terminal baru)
npm run dev          # Terminal 1: Vite dev server
php artisan serve   # Terminal 2: Laravel server

# 7. Buka http://localhost:8000 → Auto redirect ke login
# Login dengan:
#   Email:    test@example.com
#   Password: password
```

---

## 🎯 Fitur Utama

### ✅ Admin Dashboard
- Lihat semua leave requests (pending, approved, rejected)
- Approve/Reject permohonan dengan notes
- Manage user (add, edit password, delete)
- Lihat history penerimaan/penolakan cuti
- Role switcher ke User Dashboard

### ✅ User Dashboard
- Lihat sisa kuota cuti (Annual & Sick Leave)
- Progress bar visualisasi penggunaan kuota
- Ajukan permohonan cuti baru
- Lihat riwayat pengajuan
- Cancel permohonan yang pending

### ✅ Leave Management
- Automatic balance tracking
- Overlap detection (cegah bentrok tanggal)
- Soft delete dengan audit trail
- Admin notes untuk approval/rejection

---

## 📋 Prerequisites

Pastikan sudah terinstall:

- **Node.js** 18+ & **npm** (atau **yarn**/bun)
- **PHP** 8.2+
- **Composer** 2.0+
- **PostgreSQL** 12+ (atau SQLite untuk testing)
- **pgAdmin** (opsional, untuk GUI database)

---

## ⚙️ Instalasi & Setup

### 1️⃣ Clone Repository & Install Dependencies

```bash
# Clone repo
git clone <repo-url>
cd tes-energeek

# Install PHP dependencies
composer install

# Install npm dependencies
npm install
```

### 2️⃣ Setup Environment

```bash
# Copy .env.example ke .env
cp .env.example .env

# Generate app key
php artisan key:generate
```

### 3️⃣ Konfigurasi Database

Edit `.env` dan sesuaikan dengan PostgreSQL Anda:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=tes_energeek
DB_USERNAME=postgres
DB_PASSWORD=your_password

# (Atau gunakan SQLite untuk development)
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

Jika menggunakan **PostgreSQL**, pastikan database sudah dibuat:

```bash
createdb tes_energeek
```

### 4️⃣ Migrasi Database

```bash
# Run migrations
php artisan migrate

# Seed leave types & test user (all in one)
php artisan db:seed
```

### 5️⃣ Build Frontend & Jalankan Server

**Option A: Production Build**
```bash
npm run build
php artisan serve
```

**Option B: Development Mode (dengan HMR)**
Buka 2 terminal:

```bash
# Terminal 1: Vite dev server (auto-reload)
npm run dev

# Terminal 2: Laravel server
php artisan serve
```

Akses di browser: **http://localhost:8000**

Auto redirect ke `/login`

---

## 🚀 Pertama Kali Akses

Saat pertama kali akses aplikasi, Anda akan otomatis diarahkan ke **halaman Login**.

### Default Test Credentials

Setelah run `php artisan db:seed`, gunakan credentials ini:

```
Email:    test@example.com
Password: password
```

> **Note:** Jika tidak ada user, buat via Tinker (lihat bagian "Membuat User Manual" di bawah)

### Flow Pertama Kali

```
1. Akses http://localhost:8000
   ↓
2. Diarahkan ke /login (halaman login)
   ↓
3. Input email & password
   ↓
4. Masuk ke Admin Dashboard (/dashboard)
   ↓
5. Bisa switch ke User Dashboard via tombol "User" di dashboard
```

---

## 📖 Panduan Penggunaan

### 📱 Admin Dashboard (`/dashboard`)

#### Fitur:
1. **Stats Cards** — Tampil Pending, Approved, Rejected count
2. **Pending Requests Table** — Lihat request yang menunggu approval
   - Klik "Approve" → modal dengan balance info & notes field
   - Klik "Reject" → modal dengan rejection reason
3. **Request History Table** — Lihat 50 request terakhir
4. **User Management** — Tombol "Kelola User"
5. **Role Switcher** — Tombol "User" untuk switch ke user interface

#### Actions:
- **Approve**: Kuota otomatis berkurang, status → approved
- **Reject**: Dengan admin notes, kuota tidak berubah
- **Add User**: Otomatis assign Annual (12) & Sick (6) leave
- **Delete User**: Validasi (min 1 user, tidak bisa delete self)

---

### 👤 User Dashboard (`/user/quota`)

#### Fitur:
1. **Leave Quota Display** — Progress bar untuk Annual & Sick Leave
2. **Stats Cards** — Pending, Approved, Rejected personal requests
3. **Menu Sidebar** — Navigate ke Ajukan Cuti, Riwayat Cuti

#### Akses:
- Dari admin dashboard, klik tombol "User"
- Atau langsung akses `/user/quota`

---

### 📝 Ajukan Cuti (`/user/request`)

#### Form:
1. **Jenis Cuti** — Pilih Annual atau Sick Leave
2. **Tanggal Mulai** — Harus >= hari ini
3. **Tanggal Selesai** — Harus >= tanggal mulai
4. **Alasan** — Deskripsi alasan cuti
5. **Submit** — Tombol untuk kirim

#### Validasi Frontend:
- ✅ Semua field harus terisi
- ✅ Tanggal valid (tidak di masa lalu)
- ✅ Kuota cukup
- ✅ Tidak ada overlap

#### Validasi Backend:
- ✅ Date range validation
- ✅ Overlap detection (pending/approved)
- ✅ Sufficient balance check
- ✅ Transaction rollback jika error

#### Status:
Setelah submit, request masuk dengan status **Pending** menunggu approval admin.

---

### 📋 Riwayat Cuti (`/user/history`)

#### Fitur:
1. **Lihat semua request** — Dengan status badge
2. **Cancel Pending** — Cancel request yang masih pending
3. **Filter/Search** — (opsional) Search by periode

#### Status Badge:
- 🟡 **Pending** — Waiting approval
- 🟢 **Approved** — Sudah disetujui
- 🔴 **Rejected** — Ditolak (dengan reason)

---

### 👨‍💼 User Management (`/users`)

#### Fitur:
1. **List Users** — Tampil semua users (max 2)
2. **Add User** — Modal form (name, email, password)
3. **Edit Password** — Modal list users, klik → edit password
4. **Delete User** — Tombol delete per user (dengan confirm)
5. **Slot Status** — "Slot Tersedia" atau "Kuota Penuh"

#### Validasi:
- Min 1 user, max 2 users
- Tidak bisa delete self
- Email harus unique
- Password otomatis hashed
- Auto-assign leave balance: Annual 12, Sick 6

---

## 🔐 Authentikasi

### Login (`/login`)

```
POST /login (via form)
- Email: user@example.com
- Password: password

Response:
- ✅ Berhasil → redirect ke /dashboard
- ❌ Gagal → tampil error message
```

### Logout

Di sidebar atau dropdown menu → "Logout" → redirect ke `/login`

---

## 📊 Database Schema

### Users
```sql
- id (PK)
- name
- email (unique)
- password (hashed)
- email_verified_at
- remember_token
- created_at, updated_at
```

### Leave Types
```sql
- id (PK)
- name (annual, sick)
- default_quota (12, 6)
- created_at, updated_at
```

### Leave Balances
```sql
- id (PK)
- user_id (FK)
- leave_type_id (FK)
- year
- total_quota
- used
- created_at, updated_at
```

### Leave Requests
```sql
- id (PK)
- user_id (FK)
- leave_type_id (FK)
- start_date
- end_date
- total_days
- reason
- status (pending, approved, rejected)
- responded_by (FK → users)
- admin_notes
- responded_at
- deleted_at (soft delete)
- created_at, updated_at
```

---

## 🛠️ Development

### File Struktur Penting

```
app/
├── Http/Controllers/
│   ├── DashboardController.php        # Admin dashboard + approve/reject
│   ├── UserController.php             # User CRUD
│   ├── UserDashboardController.php    # User quota dashboard
│   ├── UserRequestController.php      # User leave requests
│   └── UserHistoryController.php      # User history & cancel
├── Models/
│   ├── User.php
│   ├── LeaveType.php
│   ├── LeaveBalance.php
│   └── LeaveRequest.php
│
database/
├── migrations/
│   ├── create_users_table.php
│   ├── create_leave_types_table.php
│   ├── create_leave_balances_table.php
│   └── create_leave_requests_table.php
├── seeders/
│   ├── LeaveTypeSeeder.php   # Seed Annual & Sick leave
│   └── UserSeeder.php        # Seed demo users
│
resources/js/
├── pages/
│   ├── auth/Login.vue           # Login form
│   ├── Dashboard.vue            # Admin dashboard
│   ├── UserDashboard.vue        # User quota dashboard
│   ├── UserRequest.vue          # Ajukan cuti form
│   ├── UserHistory.vue          # User riwayat cuti
│   └── UserManagement.vue       # Admin user CRUD
├── layouts/
│   └── AppLayout.vue            # Sidebar & layout
├── components/
│   └── AppSidebar.vue           # Navigation sidebar
│
routes/
├── web.php                       # Web routes (Inertia)
├── api.php                       # API routes (jika dipakai)
│
config/
├── database.php                  # Database config
└── auth.php                      # Auth config
```

### Tech Stack

- **Backend:** Laravel 12, PHP 8.2+
- **Frontend:** Vue 3, TypeScript, Tailwind CSS, Inertia.js
- **UI Components:** shadcn-vue, Lucide icons
- **Database:** PostgreSQL (atau SQLite)
- **Sessions:** Database-driven (sessions table)

### Jalankan Development Mode

```bash
# Terminal 1: Laravel server
php artisan serve

# Terminal 2: Vite dev server (HMR, auto-reload)
npm run dev
```

Akses via browser → changes otomatis refresh!

---

## 🧪 Testing

### Jalankan Unit Tests

```bash
php artisan test
```

### Test Spesifik Feature

```bash
php artisan test --filter=LeaveRequestTest
php artisan test --filter=UserManagementTest
```

---

## 🔌 API Documentation (Postman)

API base URL: **`http://localhost:8000/api`**

### 🔐 Authentication

#### 1. Login
```http
POST /api/login
Content-Type: application/json

{
  "email": "test@example.com",
  "password": "password"
}
```

**Response (200 OK):**
```json
{
  "message": "Login berhasil",
  "token": "1|xxxxxxxxxxxxxxxxxxxx",
  "user": {
    "id": 1,
    "name": "Test User",
    "email": "test@example.com",
    "email_verified_at": null,
    "created_at": "2026-03-17T12:00:00Z",
    "updated_at": "2026-03-17T12:00:00Z"
  }
}
```

**Gunakan token di setiap request authenticated:**
```http
Authorization: Bearer 1|xxxxxxxxxxxxxxxxxxxx
```

---

#### 2. Logout
```http
POST /api/logout
Authorization: Bearer {token}
```

**Response (200 OK):**
```json
{
  "message": "Berhasil logout"
}
```

---

### 📋 Leave Requests

#### 3. Get Leave Request History
```http
GET /api/leave-request
Authorization: Bearer {token}
```

**Response (200 OK):**
```json
{
  "data": [
    {
      "id": 1,
      "user_id": 1,
      "leave_type_id": 1,
      "start_date": "2026-04-01",
      "end_date": "2026-04-03",
      "total_days": 3,
      "reason": "Keperluan keluarga",
      "status": "pending",
      "responded_by": null,
      "admin_notes": null,
      "responded_at": null,
      "created_at": "2026-03-17T12:00:00Z",
      "updated_at": "2026-03-17T12:00:00Z"
    }
  ]
}
```

---

#### 4. Create Leave Request
```http
POST /api/leave-request
Authorization: Bearer {token}
Content-Type: application/json

{
  "leave_type_id": 1,
  "start_date": "2026-04-01",
  "end_date": "2026-04-03",
  "reason": "Keperluan keluarga"
}
```

**Response (201 Created):**
```json
{
  "message": "Leave request created successfully",
  "data": {
    "id": 2,
    "user_id": 1,
    "leave_type_id": 1,
    "start_date": "2026-04-01",
    "end_date": "2026-04-03",
    "total_days": 3,
    "reason": "Keperluan keluarga",
    "status": "pending"
  }
}
```

**Validasi yang dilakukan:**
- ✅ Tanggal valid (start_date ≤ end_date, tidak di masa lalu)
- ✅ Kuota cukup (sisa balance > total_days)
- ✅ Tidak ada overlap dengan request pending/approved

**Response (422 Unprocessable Entity) - Jika validasi gagal:**
```json
{
  "message": "Kuota tidak cukup",
  "errors": {
    "leave_type_id": ["Sisa kuota hanya 2 hari, Anda mengajukan 5 hari"]
  }
}
```

---

#### 5. Approve Leave Request
```http
POST /api/leave-request/{id}/approve
Authorization: Bearer {token}
Content-Type: application/json

{
  "admin_notes": "Disetujui"
}
```

**Response (200 OK):**
```json
{
  "message": "Leave request approved",
  "data": {
    "id": 1,
    "status": "approved",
    "responded_by": 1,
    "admin_notes": "Disetujui",
    "responded_at": "2026-03-17T13:00:00Z"
  }
}
```

---

#### 6. Reject Leave Request
```http
POST /api/leave-request/{id}/reject
Authorization: Bearer {token}
Content-Type: application/json

{
  "admin_notes": "Alasan penolakan"
}
```

**Response (200 OK):**
```json
{
  "message": "Leave request rejected",
  "data": {
    "id": 1,
    "status": "rejected",
    "responded_by": 1,
    "admin_notes": "Alasan penolakan",
    "responded_at": "2026-03-17T13:00:00Z"
  }
}
```

---

#### 7. Cancel Leave Request
```http
POST /api/leave-request/{id}/cancel
Authorization: Bearer {token}
```

**Response (200 OK):**
```json
{
  "message": "Leave request cancelled",
  "data": {
    "id": 1,
    "status": "cancelled"
  }
}
```

---

#### 8. Delete Leave Request
```http
DELETE /api/leave-request/{id}
Authorization: Bearer {token}
```

**Response (200 OK):**
```json
{
  "message": "Leave request deleted"
}
```

---

### 📌 API Response Status Codes

| Code | Meaning | Contoh |
|------|---------|---------|
| 200 | OK | Request berhasil |
| 201 | Created | Resource berhasil dibuat |
| 400 | Bad Request | Format request salah |
| 401 | Unauthorized | Token invalid/expired |
| 422 | Unprocessable Entity | Validasi gagal |
| 404 | Not Found | Resource tidak ditemukan |
| 500 | Internal Server Error | Server error |

---

### 🧪 Testing API dengan Postman

#### Langkah 1: Import ke Postman
Buat collection baru di Postman dengan environment:
```json
{
  "base_url": "http://localhost:8000",
  "token": ""
}
```

#### Langkah 2: Setup Requests

**Pre-request Script** (untuk semua request):
```javascript
// Placeholder - tidak perlu jika manual set token
```

**Authorization Tab:**
- Type: Bearer Token
- Token: `{{token}}`

#### Langkah 3: Login dulu
1. POST `/api/login` dengan credentials
2. Copy token dari response
3. Set variable `{{token}}` di Postman environment

#### Langkah 4: Test Endpoints
- GET `/api/leave-request` (lihat history)
- POST `/api/leave-request` (buat request baru)
- POST `/api/leave-request/1/approve` (approve)
- POST `/api/leave-request/1/reject` (reject)
- Etc.

---

## Membuat User Manual

Jika ingin menambah user baru via **Tinker**:

```bash
php artisan tinker
```

```php
// Create new user
$user = User::create([
    'name'     => 'John Doe',
    'email'    => 'john@example.com',
    'password' => bcrypt('password123'),
]);

// Auto-assign leave balances
$user->leaveBalances()->createMany([
    [
        'leave_type_id' => 1,  // Annual
        'year'          => now()->year,
        'total_quota'   => 12,
        'used'          => 0,
    ],
    [
        'leave_type_id' => 2,  // Sick
        'year'          => now()->year,
        'total_quota'   => 6,
        'used'          => 0,
    ],
]);

exit
```

Atau lewat **Admin Panel** → `/users` → tombol "Tambah User"

---

## 🐛 Troubleshooting

### ❌ Error: "Specified key was too long"

Solusi:
```bash
# Edit config/database.php
# Dalam array 'mysql', tambahkan: 'charset' => 'utf8'
```

### ❌ Error: "SQLSTATE[HY000]: General error"

Solusi: Pastikan database file memiliki permission write
```bash
chmod 777 database/
chmod 666 database/database.sqlite
```

### ❌ Form tidak tersubmit / tombol disabled

Cek browser **DevTools → Console**:
- Apakah ada JavaScript error?
- Apakah `canSubmit` validation gagal?
- Apakah balance insufficient?

### ❌ Database migration error

Solusi: Drop dan rebuild
```bash
php artisan migrate:refresh
php artisan db:seed --class=LeaveTypeSeeder
```

---

## 📞 Kontak & Support

Jika ada pertanyaan atau issue:
1. Cek console browser (F12 → Console tab)
2. Cek Laravel log: `storage/logs/laravel.log`
3. Cek database connection di `.env`

---

## 📄 License

Proprietary © 2026 TES Energeek

---

## Changelog

### v1.0.0 (2026-03-17)
✅ Complete leave management system
✅ Admin dashboard dengan approve/reject
✅ User dashboard dengan quota tracking
✅ User management (CRUD)
✅ Role switcher (Admin ↔ User)
✅ Leave balances tracking (Annual 12, Sick 6)
✅ Overlap detection & soft deletes
