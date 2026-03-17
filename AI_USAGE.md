# AI Usage Documentation - LeaveHub Project

Dokumentasi lengkap tentang penggunaan AI (Claude) dalam pengembangan LeaveHub Leave Management System.

---

## 📋 Overview

**Project:** LeaveHub - Sistem Manajemen Cuti TES Energeek
**AI Model:** Claude Opus 4.6 & Claude Haiku 4.5
**Duration:** 2026-03-17 (Session-based development)
**Purpose:** Full-stack leave management system dengan Laravel 12 + Vue 3 + PostgreSQL

---

## 🎯 Prompts Utama yang Digunakan

### 1. Initial Project Understanding
```
Context: Memahami requirement untuk sistem manajemen cuti karyawan
Output: Architecture design, database schema, feature list
Tools: Read, Glob, Grep
```

### 2. Admin Dashboard Implementation
```
Create admin dashboard with:
- Leave request management (approve/reject)
- User management (CRUD)
- Stats cards (pending, approved, rejected)
- Role switcher (Admin ↔ User)

Tech: Laravel 12, Vue 3, Inertia.js, Tailwind CSS
Output: Complete Dashboard.vue + DashboardController.php
```

### 3. User Dashboard & Leave Request Form
```
Create user-facing interfaces:
- Leave quota display with progress bars
- Leave request submission form
- Request history with cancel functionality
- Real-time balance calculation

Output: UserDashboard.vue, UserRequest.vue, UserHistory.vue
```

### 4. Documentation Generation
```
Create comprehensive README.md covering:
- QUICK START (3 menit setup)
- Installation steps
- API documentation (Postman format)
- Testing guide
- Troubleshooting

Output: 700+ line README with examples
```

### 5. Axios Integration (Latest)
```
Convert frontend from Inertia.js router to Axios:
- Create axios instance with interceptors
- Update form submissions to use /api endpoints
- Add error handling
- Implement token management (localStorage)

Output: resources/js/lib/axios.ts, updated Vue components
```

---

## 🔧 Tools & MCP Digunakan

### File Management
| Tool | Usage | Examples |
|------|-------|----------|
| **Read** | Membaca file source | Controllers, Vue components, migrations |
| **Write** | Membuat file baru | postman_collection.json, AI_USAGE.md, axios.ts |
| **Edit** | Memodifikasi existing files | Update imports, replace functions |
| **Glob** | Pattern matching files | Find *.vue, *.php, *.ts files |

### Code Intelligence
| Tool | Usage |
|------|-------|
| **Grep** | Search code patterns, find occurrences |
| **Bash** | Extract info, run git commands |

### Project Management
| Tool | Usage |
|------|-------|
| **Bash** | Git operations (commit, push, log) |
| **Git** | Version control, tracking changes |

---

## 📝 Dokumentasi Format

### API Documentation
**Format:** Postman Collection JSON
**File:** `postman_collection.json`
**Supports:** Postman, Insomnia, Bruno, VS Code Thunder Client

**Includes:**
- All endpoints with request/response examples
- Authentication flow (Bearer token)
- Environment variables (base_url, token)
- Pre-request scripts (auto-save token)

### README.md Structure
```
1. QUICK START (3 menit)
2. Features
3. Prerequisites
4. Installation (5 steps)
5. Usage Guide (Admin, User, API)
6. Database Schema
7. Development Setup
8. Testing
9. API Documentation (Postman)
10. Troubleshooting
11. AI Usage (this file)
```

---

## 🛠️ Implementation Patterns

### Frontend (Vue 3 + TypeScript)
```typescript
// Pattern 1: Axios with error handling
const submitForm = async () => {
  try {
    const response = await api.post('/endpoint', data)
    // Handle success
  } catch (error) {
    // Handle error
  }
}

// Pattern 2: Form validation
const canSubmit = computed(() => {
  return form.field1 && form.field2 && isValid.value
})
```

### Backend (Laravel 12)
```php
// Pattern 1: API Response
return response()->json([
  'message' => 'Success message',
  'data' => $resource
], 201);

// Pattern 2: Error Handling
throw ValidationException::withMessages([
  'field' => ['Error message']
]);
```

### Database (Migrations)
```php
// Pattern: Timestamped tables with soft deletes
Schema::create('table_name', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained();
    $table->string('field');
    $table->timestamps();
    $table->softDeletes();
});
```

---

## 🔄 Development Workflow

### 1. Planning Phase
- [ ] Read existing code
- [ ] Understand requirements
- [ ] Design architecture
- [ ] Create documentation

### 2. Implementation Phase
- [ ] Create/modify files
- [ ] Add business logic
- [ ] Write Vue components
- [ ] Implement API endpoints

### 3. Testing Phase
- [ ] Run migrations
- [ ] Test endpoints (Postman)
- [ ] Verify frontend
- [ ] Check validations

### 4. Documentation Phase
- [ ] Update README
- [ ] Add API docs
- [ ] Create examples
- [ ] Write comments

### 5. Version Control Phase
- [ ] Commit changes (semantic messages)
- [ ] Push to GitHub
- [ ] Track history

---

## 📊 Key Features Implemented

### Authentication & Authorization
- Login/Logout via Sanctum
- Token-based API access
- Session management (browser-based for web)
- Role-based access (Admin/User)

### Leave Management
- Submit leave requests
- Approve/Reject requests
- Track leave balance
- Cancel pending requests
- Soft delete requests

### User Management
- Add/Edit/Delete users
- Auto-assign leave balances
- Password management
- Validation (min 1, max 2 users)

### Data Validation
Frontend:
- Form field validation
- Date validation (no past dates)
- Quota sufficiency check
- Overlap detection

Backend:
- Request validation
- Permission checks
- Business logic validation
- Transaction safety

---

## 🚀 Deployment Checklist

- [ ] Install dependencies: `composer install && npm install`
- [ ] Setup .env: `cp .env.example .env`
- [ ] Generate key: `php artisan key:generate`
- [ ] Migrate DB: `php artisan migrate`
- [ ] Seed data: `php artisan db:seed`
- [ ] Build frontend: `npm run build`
- [ ] Test API: Use postman_collection.json
- [ ] Push to GitHub

---

## 📚 Documentation Files

| File | Purpose | Status |
|------|---------|--------|
| README.md | Main documentation | ✅ Complete |
| postman_collection.json | API testing | ✅ Complete |
| .env.example | Environment setup | ✅ Complete |
| AI_USAGE.md | This file | ✅ Complete |

---

## 🎓 Learning Resources Embedded

The codebase demonstrates:
- ✅ Laravel Service Container & DI
- ✅ Vue 3 Composition API
- ✅ TypeScript strict mode
- ✅ Tailwind CSS best practices
- ✅ RESTful API design
- ✅ Database relationships & constraints
- ✅ Form validation (frontend + backend)
- ✅ Authentication & Authorization patterns
- ✅ Error handling & exception management
- ✅ Git workflow & semantic commits

---

## 🤔 Design Decisions

### Why Axios over Inertia.js Router?
- Separation of concerns (API layer)
- Easier to test
- More flexible for token management
- Standard in API-driven apps
- Works with external clients (mobile, desktop)

### Why Soft Deletes?
- Preserve audit trail
- Easy recovery if needed
- Referential integrity (no orphaned records)
- Compliance with data retention

### Why Database Sessions?
- Shared across servers (scalable)
- More secure than file-based
- Easier to manage in cloud
- Better for production

---

## 📞 Future Enhancements

Possible improvements (not yet implemented):
- Email notifications for leave requests
- Dashboard charts & analytics
- Multiple leave types customization
- Approval workflows (multi-level)
- Holiday calendar management
- Bulk leave request import (CSV)
- Mobile app (React Native/Flutter)
- Real-time notifications (WebSockets)

---

## 📄 License

Proprietary © 2026 TES Energeek

---

**Generated:** 2026-03-17
**AI Model:** Claude Opus 4.6
**Version:** 1.0.0
