# PT. Dirgantara Indonesia - Sistem Manajemen Dokumen

<div align="center">
  
  **Sistem Manajemen Dokumen Internal**
  
  [![Laravel](https://img.shields.io/badge/Laravel-12-red.svg)](https://laravel.com)
  [![PHP](https://img.shields.io/badge/PHP-8.2+-blue.svg)](https://php.net)
  [![Tailwind CSS](https://img.shields.io/badge/Tailwind-3.4-cyan.svg)](https://tailwindcss.com)
</div>

---

## 📋 Tentang Sistem

Sistem Manajemen Dokumen PT. Dirgantara Indonesia adalah aplikasi berbasis web untuk mengelola dokumen internal perusahaan dengan sistem role-based access control (RBAC). Sistem ini memungkinkan pengelolaan dokumen berdasarkan kategori dan memberikan akses yang berbeda untuk setiap peran pengguna.

### Fitur Utama

- ✅ **Authentication & Authorization** - Login aman dengan role-based permissions
- ✅ **Document Management** - CRUD dokumen dengan upload file
- ✅ **Role-Based Access Control** - 8 level akses pengguna
- ✅ **3 Section Management** - MUTU, MANUAL, dan UMUM
- ✅ **6 Document Categories** - DOA, QMS, ACS, Manual, Kebijakan, CMU
- ✅ **Responsive Design** - UI modern dengan Tailwind CSS
- ✅ **File Management** - Upload dan download dokumen
- ✅ **Version Control** - Tracking versi dokumen

---

## 🎯 Peran Pengguna

| Role | Deskripsi | Hak Akses |
|------|-----------|-----------|
| **User** | Karyawan biasa | READ: KEBIJAKAN, CMU, QMS, ACS |
| **DOA User** | DOA reguler | READ: KEBIJAKAN, CMU, QMS, ACS |
| **DOA Admin** | Admin DOA | READ: KEBIJAKAN, CMU, QMS, ACS<br>CRUD: DOA |
| **UMUM** | Manager Umum | READ: KEBIJAKAN, CMU, QMS, ACS<br>CRUD: KEBIJAKAN, CMU |
| **SK** | Manager Manual | READ: KEBIJAKAN, CMU, MANUAL, QMS, ACS<br>CRUD: MANUAL |
| **QMS** | Manager Mutu | READ: KEBIJAKAN, CMU, QMS, ACS<br>CRUD: QMS |
| **ACS** | Manager Kelayakan | READ: KEBIJAKAN, CMU, QMS, ACS<br>CRUD: ACS |
| **Master** | Super Admin | READ & CRUD: SEMUA |

---

## 🚀 Quick Start

### Prerequisites

- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL/PostgreSQL/SQLite

### Installation

```bash
# 1. Install dependencies
composer install
npm install

# 2. Setup environment
cp .env.example .env
php artisan key:generate

# 3. Configure database in .env file
# DB_DATABASE=dirgantara_db
# DB_USERNAME=root
# DB_PASSWORD=

# 4. Run migrations and seeders
php artisan migrate
php artisan db:seed --class=DocumentManagementSeeder

# 5. Link storage
php artisan storage:link

# 6. Build assets
npm run build

# 7. Start server
php artisan serve
```

### Default Login

| Email | Password | Role |
|-------|----------|------|
| master@ptdi.com | password123 | Master |
| user@ptdi.com | password123 | User |
| doa-admin@ptdi.com | password123 | DOA Admin |
| umum@ptdi.com | password123 | UMUM |
| sk@ptdi.com | password123 | SK |
| qms@ptdi.com | password123 | QMS |
| acs@ptdi.com | password123 | ACS |

Akses aplikasi di: `http://localhost:8000`

---

## 📁 Struktur Project

```
management-dirgantara/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   └── DocumentController.php
│   │   └── Middleware/
│   │       └── CheckDocumentPermission.php
│   └── Models/
│       ├── User.php
│       └── Document.php
├── database/
│   ├── migrations/
│   │   ├── 2025_01_23_000001_add_role_to_users_table.php
│   │   └── 2025_01_23_000002_update_documents_table.php
│   └── seeders/
│       └── DocumentManagementSeeder.php
├── resources/
│   └── views/
│       ├── auth/
│       │   └── login.blade.php
│       ├── documents/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   └── edit.blade.php
│       ├── dashboard.blade.php
│       └── sistemmanajemen.blade.php
├── routes/
│   └── web.php
├── DOCUMENTATION.md
├── SETUP_GUIDE.md
└── README.md
```

---

## 📚 Dokumentasi

### Dokumentasi Lengkap
Lihat [DOCUMENTATION.md](DOCUMENTATION.md) untuk dokumentasi lengkap tentang:
- Arsitektur sistem
- Database schema
- Permission matrix
- API routes
- Security features

### Quick Setup Guide
Lihat [SETUP_GUIDE.md](SETUP_GUIDE.md) untuk panduan setup cepat.

---

## 🔧 Development

### Running Development Server

```bash
# Terminal 1 - Laravel server
php artisan serve

# Terminal 2 - Vite dev server (hot reload)
npm run dev
```

### Useful Commands

```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Regenerate autoload
composer dump-autoload

# Run migrations fresh
php artisan migrate:fresh --seed
```

---

## 📊 Kategori Dokumen

### MUTU (Quality Section)
- **DOA** - Design Organization Approval
- **QMS** - Quality Management System
- **ACS** - Airworthiness Compliance System

### MANUAL (Manual Section)
- **BOARD OF MANUAL** - Panduan dan prosedur

### UMUM (General Section)
- **KEBIJAKAN** - Kebijakan perusahaan
- **COMMAND MEDIA UMUM** - Komunikasi dan media

---

## 🔒 Security

- ✅ Password hashing dengan bcrypt
- ✅ CSRF protection pada semua form
- ✅ SQL injection prevention dengan Eloquent ORM
- ✅ Role-based authorization
- ✅ File upload validation
- ✅ Session security

---

## 🛠️ Tech Stack

### Backend
- **Framework**: Laravel 12
- **PHP**: 8.2+
- **Database**: MySQL/PostgreSQL/SQLite
- **Authentication**: Laravel Sanctum

### Frontend
- **Template Engine**: Blade
- **CSS Framework**: Tailwind CSS 3.4
- **JavaScript**: Alpine.js 3.x
- **Build Tool**: Vite

### Development Tools
- **Package Manager**: Composer, NPM
- **Code Style**: Laravel Pint
- **Version Control**: Git

---

## 📝 License

© 2025 PT. Dirgantara Indonesia. All rights reserved.

---

## 👥 Support

Untuk bantuan dan pertanyaan:
- **Email**: support@ptdi.com
- **Documentation**: Lihat [DOCUMENTATION.md](DOCUMENTATION.md)

---

**Last Updated**: October 23, 2025  
**Version**: 1.0.0
