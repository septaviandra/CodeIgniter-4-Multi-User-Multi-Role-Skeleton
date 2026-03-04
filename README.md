# CodeIgniter Multiuser Multirole Skeleton

Ringkasan: scaffold aplikasi menggunakan CodeIgniter (CI4) dengan fitur multi-user dan multi-role (Admin, Manager, Staff, Operator). Termasuk halaman admin untuk manage users dan CRUD roles. Frontend menggunakan Bootstrap, DataTables, Select2, Chart.js, FullCalendar, SweetAlert2; backend dipersiapkan untuk PhpSpreadsheet, DOMPDF, FPDI, FPDF. Dilengkapi audit logging dan backup/restore database.

Persyaratan:
- PHP 7.4+ (direkomendasikan 8.0+)
- Composer
- Webserver (Apache/Nginx) atau built-in PHP server

Langkah singkat setup:

1. Jalankan `composer install` untuk mengunduh dependensi PHP.
2. Buat database dan jalankan `sql/schema.sql` untuk membuat tabel awal.
3. Jalankan `php tools/create_admin.php` untuk membuat user admin.
4. (Optional) Jalankan `php tools/seed_demo_users.php` untuk membuat demo users (manager1, staff1, operator1).
5. Jalankan `php -S localhost:8080 -t public` untuk memulai server development.
6. (Optional) Unduh vendor frontend via `tools/download_assets.ps1` untuk file asli offline, atau gunakan stub bawaan.

Fitur Utama:
- ✓ Multi-user authentication dengan session-based login
- ✓ Multi-role (Admin, Manager, Staff, Operator) - dapat ditambah/diubah via UI
- ✓ Fine-grained permissions (manage_users, manage_roles, view_reports, dll)
- ✓ UI conditional (nav links & buttons) berdasarkan permission
- ✓ CRUD users, roles, dan role-permission assignments
- ✓ Audit logging otomatis untuk setiap perubahan data
- ✓ Backup & restore database via CLI
- ✓ Frontend assets bundle (offline-ready)
- ✓ Permission helper untuk cek permission di controller/view

Lihat [SETUP.md](SETUP.md) untuk panduan lengkap setup, testing, dan troubleshooting.
