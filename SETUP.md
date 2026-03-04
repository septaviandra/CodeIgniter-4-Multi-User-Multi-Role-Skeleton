# SETUP GUIDE - CI Multirole Skeleton

Panduan lengkap setup aplikasi CodeIgniter dengan multi-user, multirole, dan permissions.

## Prerequisites

- PHP 7.4+ (recommended 8.0+)
- MySQL/MariaDB 5.7+
- Composer
- Git (optional)

## Installation Steps

### 1. Persiapan Folder & Dependencies

```bash
# Navigate to project folder
cd d:\1 Claude

# Install PHP dependencies (CodeIgniter 4, DOMPDF, PhpSpreadsheet, FPDI/FPDF)
composer install
```

### 2. Setup Database

```bash
# Buat database baru (ganti ci_app dengan nama yang diinginkan)
mysql -u root -p
> CREATE DATABASE ci_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
> EXIT;

# Import schema
mysql -u root -p ci_app < sql/schema.sql
```

### 3. Konfigurasi Database (Optional - jika bukan root/localhost)

Edit `app/Config/Database.php`:
```php
public array $default = [
    'DSN'      => '',
    'hostname' => '127.0.0.1',  // Ubah host jika perlu
    'username' => 'root',        // Username DB
    'password' => '',            // Password DB
    'database' => 'ci_app',      // Nama database
    // ...
];
```

Juga edit `tools/create_admin.php`, `tools/seed_demo_users.php`, dan `tools/backup_db.php` dengan kredensial yang sama.

### 4. Buat Admin User

```bash
php tools/create_admin.php
# Output: Admin user created: admin (admin@example.com)
```

**Default admin:** username `admin`, password `admin123`  
**Catatan:** Ubah password setelah login pertama kali!

### 5. (Optional) Buat Demo Users untuk Testing

```bash
php tools/seed_demo_users.php
# Output:
# Created demo user: manager1 (manager@example.com) - Role ID: 2
# Created demo user: staff1 (staff@example.com) - Role ID: 3
# Created demo user: operator1 (operator@example.com) - Role ID: 4
```

**Demo Credentials:**
- Manager: `manager1` / `manager123`
- Staff: `staff1` / `staff123`
- Operator: `operator1` / `operator123`

**Permissions:**
- Admin: Semua
- Manager/Staff/Operator: Tidak ada (dapat diatur via Role Permissions page)

### 6. Download Frontend Vendor Files (Optional)

Aplikasi sudah disertakan stub offline untuk testing. Untuk file asli (opsional):

```powershell
# Windows PowerShell
powershell -ExecutionPolicy Bypass -File .\tools\download_assets.ps1
```

### 7. Jalankan Development Server

```bash
php -S localhost:8080 -t public
```

Buka browser dan akses: **http://localhost:8080**

### 8. Login Pertama Kali

1. Klik **Login** atau masuk **http://localhost:8080/auth/login**
2. Masukkan:
   - Username: `admin`
   - Password: `admin123`
3. Klik **Login**

## Features & Navigation

### Dashboard Home
- **Route:** `/`
- Halaman default untuk user yang sudah login

### Admin Area

**Manage Users** (Admin only)
- Route: `/admin/users`
- Permission: `manage_users`
- Buat, lihat user (edit/delete soon)

**Manage Roles** (Admin only)
- Route: `/admin/roles`
- Permission: `manage_roles`
- CRUD untuk role baru

**Role Permissions** (Admin only)
- Route: `/admin/role-permissions`
- Permission: `manage_roles`
- Assign permission ke role (checkbox UI)

## Permission Model

| Role | manage_users | manage_roles | view_reports |
|------|:----:|:----:|:----:|
| Admin | ✓ | ✓ | ✓ |
| Manager | ✗ | ✗ | ✗ |
| Staff | ✗ | ✗ | ✗ |
| Operator | ✗ | ✗ | ✗ |

*Note: Manager/Staff/Operator permissions dapat diatur di Role Permissions page*

## File Structure

```
d:\1 Claude\
├── app/
│   ├── Controllers/      (Auth, Admin, Home)
│   ├── Filters/          (AuthFilter, PermissionFilter, ViewPermissionsFilter)
│   ├── Models/           (User, Role, Permission, RolePermission)
│   ├── Views/
│   │   ├── layout/       (header, footer)
│   │   ├── auth/         (login)
│   │   ├── admin/        (users, roles, role_permissions)
│   │   ├── home/         (dashboard)
│   │   └── errors/       (forbidden)
│   ├── Helpers/          (permission_helper.php)
│   └── Config/           (Routes, Filters, Database)
├── public/
│   ├── index.php
│   └── assets/
│       └── vendor/       (Bootstrap, DataTables, Select2, Chart.js, etc.)
├── sql/
│   └── schema.sql        (DB schema + seeds)
├── tools/
│   ├── create_admin.php  (Buat user admin)
│   ├── seed_demo_users.php (Buat demo users)
│   ├── download_assets.ps1 (Download vendor files)
│   ├── backup_db.php     (Backup database)
│   └── restore_db.php    (Restore dari backup)
├── composer.json         (PHP dependencies)
└── README.md
```

## Troubleshooting

### Halaman kosong atau error 500
- Cek file config `app/Config/Database.php` — pastikan kredensial DB benar
- Lihat error di terminal atau log CodeIgniter

### Login tidak bekerja
- Pastikan user sudah dibuat via `tools/create_admin.php`
- Cek tabel `users` di database: `SELECT * FROM users;`

### Tombol tidak muncul di admin page
- Ini normal — fitur permission-based UI visibility
- login sebagai `admin` untuk melihat semua tombol
- Untuk role lain, assign permissions via Role Permissions page

### Asset (CSS/JS) tidak dimuat offline
- Gunakan stub yang sudah ada, atau
- Jalankan `tools/download_assets.ps1` untuk download vendor files asli

## Security Notes

✓ Password di-hash dengan `PASSWORD_DEFAULT` (PHP)
✓ Session-based auth
✓ Permission filter pada route
✓ CSRF token ready (uncomment di Filters.php jika perlu)
✓ SQL Injection protected (prepared statements)

⚠ Untuk production:
- Gunakan HTTPS
- Konfigurasi CORS jika perlu
- Update password default admin
- Backup DB secara berkala
- Setup audit logging (lihat fitur Audit Trail)

## Fitur Tambahan

### Audit Trail Logging
Sistem otomatis mencatat aktivitas user di tabel `audit_logs` (CRUD roles, user creation, permission changes).

Lihat logs:
```sql
SELECT * FROM audit_logs ORDER BY created_at DESC;
```

### Database Backup & Restore

Backup:
```bash
php tools/backup_db.php
# Output: Backup created: backups/ci_app_2026-03-04_120530.sql
```

Restore:
```bash
php tools/restore_db.php backups/ci_app_2026-03-04_120530.sql
```

## Next Steps

1. **Customize:** Edit views, controllers, dan permissions sesuai kebutuhan
2. **Test:** Login dengan demo users dan coba navigation
3. **Deploy:** Setup production server (Apache/Nginx)
4. **Monitor:** Cek audit logs secara berkala

## Support & Documentation

- CodeIgniter 4: https://codeigniter.com/user_guide/
- Bootstrap 5: https://getbootstrap.com/docs/5.0/
- DataTables: https://datatables.net/
