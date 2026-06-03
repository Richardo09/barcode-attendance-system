# Barcode Attendance System

Barcode Attendance System adalah aplikasi absensi perkuliahan berbasis web menggunakan QR Code / Barcode. Aplikasi ini dibuat sebagai project pembelajaran untuk memahami alur sistem absensi kampus dengan beberapa role pengguna, yaitu admin, dosen, mahasiswa, dan orang tua.

Source code ini bebas digunakan untuk pembelajaran, referensi tugas, latihan, dan pengembangan pribadi. Silakan dipelajari, dimodifikasi, dan dikembangkan kembali sesuai kebutuhan.

## Fitur Utama

### Admin
- Kelola user.
- Kelola data mahasiswa, dosen, orang tua.
- Kelola mata kuliah.
- Hubungkan dosen dengan mata kuliah.
- Kelola jadwal perkuliahan.
- Validasi bentrok jadwal kelas, dosen, dan ruangan.
- Melihat laporan absensi mahasiswa.
- Cetak laporan absensi.
- Export laporan absensi ke CSV.
- Melihat ringkasan data pada dashboard.

### Dosen
- Melihat jadwal mengajar.
- Membuat QR Code absensi.
- QR Code aktif dalam batas waktu tertentu.
- Melihat daftar kehadiran mahasiswa.
- Validasi surat izin/sakit mahasiswa.
- Mengubah jadwal mengajar dengan validasi bentrok.
- Melihat ringkasan jadwal, surat pending, dan sesi absensi pada dashboard.

### Mahasiswa
- Scan QR Code absensi menggunakan kamera.
- Upload surat izin/sakit.
- Melihat status pengajuan izin/sakit.
- Melihat persentase absensi per mata kuliah.
- Mengubah password.
- Mengubah foto profil.

### Orang Tua
- Melihat rekap absensi anak.
- Melihat detail absensi anak per mata kuliah.
- Mengubah password.
- Mengubah foto profil.

## Teknologi yang Digunakan

- PHP 8
- Laravel 12
- MySQL / MariaDB
- XAMPP
- HTML
- CSS
- JavaScript
- QR Code / Barcode scanner berbasis kamera
- jsQR
- Ngrok untuk testing kamera melalui HTTPS
- Git
- GitHub

## Struktur Role

Aplikasi ini memiliki 4 role utama:

1. Admin
2. Dosen
3. Mahasiswa
4. Orang Tua

Setiap role memiliki dashboard dan akses fitur yang berbeda.

## Database

File struktur database tersedia di:

```txt
database/backups/barcode_attendance_system_tables_only.sql
