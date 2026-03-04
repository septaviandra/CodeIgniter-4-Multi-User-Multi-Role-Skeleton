Petunjuk assets untuk jalankan offline:

Beberapa stub vendor minimal sudah disertakan di `public/assets/vendor/` untuk keperluan testing offline.

Jika Anda ingin mengganti stub dengan file resmi (lebih lengkap), jalankan `tools/download_assets.ps1` di PowerShell untuk mengunduh dari CDN ke folder `public/assets/vendor/`.

Jalankan (Windows PowerShell):

```powershell
powershell -ExecutionPolicy Bypass -File .\tools\download_assets.ps1
```

Setelah selesai, refresh browser agar file baru dimuat.