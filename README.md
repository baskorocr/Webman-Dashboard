# Webman Authentication System

Sistem autentikasi lengkap untuk Webman PHP Framework dengan tampilan modern menggunakan Tailwind CSS.

## 🚀 Fitur

- ✅ Register & Login
- ✅ Password Hashing (bcrypt)
- ✅ Session Management
- ✅ Authentication Middleware
- ✅ Dashboard dengan Sidebar Responsive
- ✅ Modern UI dengan Tailwind CSS
- ✅ Database Migration System

## 📋 Requirements

- PHP >= 8.0
- MySQL >= 5.7
- Composer
- Webman Framework

## 🔧 Instalasi

### 1. Clone atau Download Project

```bash
git clone <repository-url>
cd webman
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Konfigurasi Database

Edit file `config/database.php`:

```php
'mysql' => [
    'driver'      => 'mysql',
    'host'        => '127.0.0.1',
    'port'        => '3306',
    'database'    => 'webman',      // Sesuaikan nama database
    'username'    => 'root',         // Sesuaikan username
    'password'    => '',             // Sesuaikan password
    'charset'     => 'utf8mb4',
    'collation'   => 'utf8mb4_general_ci',
],
```

### 4. Buat Database

```sql
CREATE DATABASE webman CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
```

### 5. Jalankan Migration

```bash
php migrate migrate
```

Output yang diharapkan:
```
Migrated: 2026_04_21_000001_create_users_table
Migration completed!
```

### 6. Jalankan Server

**Linux/Mac:**
```bash
php start.php start
```

**Windows:**
```bash
windows.bat
```

Server akan berjalan di: `http://127.0.0.1:8787`

## 📱 Halaman yang Tersedia

| URL | Deskripsi |
|-----|-----------|
| `/register` | Halaman registrasi user baru |
| `/login` | Halaman login |
| `/dashboard` | Dashboard (protected, perlu login) |
| `/logout` | Logout (POST method) |

## 🗂️ Struktur Project

```
webman/
├── app/
│   ├── controller/
│   │   └── AuthController.php       # Controller untuk auth
│   ├── middleware/
│   │   └── AuthMiddleware.php       # Middleware proteksi route
│   ├── model/
│   │   └── User.php                 # Model User
│   └── view/
│       └── auth/
│           ├── login.html           # Halaman login
│           ├── register.html        # Halaman register
│           └── dashboard.html       # Halaman dashboard
├── config/
│   ├── database.php                 # Konfigurasi database
│   └── route.php                    # Routing
├── database/
│   ├── Migration.php                # Migration engine
│   └── migrations/
│       └── 2026_04_21_000001_create_users_table.php
├── migrate                          # CLI untuk migration
└── README.md
```

## 🎨 Tampilan

### Login Page
- Modern gradient background
- Form validation
- Responsive design

### Register Page
- Clean interface
- Password minimal 6 karakter
- Email validation

### Dashboard
- Sidebar navigation (responsive)
- Stats cards
- User profile information
- Mobile-friendly dengan toggle sidebar

## 🔐 Keamanan

- Password di-hash menggunakan `password_hash()` dengan algoritma bcrypt
- Session-based authentication
- Middleware untuk proteksi route
- CSRF protection (built-in Webman)

## 📝 Migration Commands

**Jalankan migration:**
```bash
php migrate migrate
```

**Rollback migration terakhir:**
```bash
php migrate rollback
```

**Lihat help:**
```bash
php migrate help
```

## 🆕 Membuat Migration Baru

Buat file di `database/migrations/` dengan format:
```
YYYY_MM_DD_HHMMSS_nama_migration.php
```

Contoh:
```php
<?php
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Capsule\Manager as Capsule;

return new class {
    public function up() {
        Capsule::schema()->create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('content');
            $table->timestamps();
        });
    }

    public function down() {
        Capsule::schema()->dropIfExists('posts');
    }
};
```

## 🛠️ Development

**Restart server setelah perubahan code:**
```bash
php start.php restart
```

**Stop server:**
```bash
php start.php stop
```

**Check status:**
```bash
php start.php status
```

## 📚 Dokumentasi

- [Webman Documentation](https://webman.workerman.net)
- [Workerman Documentation](https://www.workerman.net)

## 🐛 Troubleshooting

### Error: "Call to a member function connection() on null"
Pastikan konfigurasi database di `config/database.php` sudah benar dan database sudah dibuat.

### Port 8787 sudah digunakan
Edit `config/server.php` dan ubah port:
```php
'listen' => 'http://0.0.0.0:8080'
```

### Session tidak berfungsi
Pastikan folder `runtime/sessions` memiliki permission write:
```bash
chmod -R 777 runtime/
```

## 📄 License

MIT License

## 👨‍💻 Author

Dibuat dengan ❤️ menggunakan Webman Framework
