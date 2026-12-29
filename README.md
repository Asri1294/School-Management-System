# School-Management-System (Sistem Manajemen Sekolah)

School-Management-System (SIM-SD) adalah aplikasi web untuk mengelola data siswa, guru, kelas, mata pelajaran, dan jadwal pelajaran di sekolah dasar.

Aplikasi ini dibuat sebagai proyek akhir magang di GameLab, berupa simulasi dengan data rekaan.

## Fitur

**Akun**
- Login dan logout, dengan hak akses sesuai peran
- Profil pengguna, termasuk foto profil (JPG/PNG, maksimal 2 MB)
- Ganti kata sandi dengan memasukkan kata sandi lama
- Akun yang diarsipkan otomatis dikeluarkan dari sistem

**Dashboard**
- Admin dan guru: jumlah siswa, guru, kelas, dan mata pelajaran, grafik siswa per kelas, serta daftar guru pengampu
- Siswa: data diri dan jadwal kelas, dengan penanda hari ini

**Data sekolah**
- Tambah, lihat, ubah, dan hapus data siswa, guru, kelas, mata pelajaran, dan jadwal
- Pencarian, filter, dan pengurutan pada data siswa, guru, kelas, dan mata pelajaran
- Filter jadwal berdasarkan kelas dan semester
- Konfirmasi sebelum menghapus
- Cetak daftar siswa, guru, kelas, mata pelajaran, serta jadwal siswa
- Alamat halaman ubah memakai slug, dilengkapi breadcrumb

## Hak Akses

| Fitur | Admin | Guru | Siswa |
|---|---|---|---|
| Login, dashboard, dan profil | Ya | Ya | Ya |
| Melihat data siswa, guru, kelas, mata pelajaran | Ya | Ya | Tidak |
| Melihat jadwal | Ya | Ya | Kelasnya saja |
| Menambah, mengubah, menghapus data | Ya | Tidak | Tidak |

Pembatasan diterapkan pada rute dengan middleware.

## Aturan Data

- NIS, nama, dan kelas siswa wajib diisi
- NIP boleh kosong, tetapi tidak boleh sama dengan guru lain
- Kode mata pelajaran harus unik
- Gabungan nama kelas dan tahun ajaran harus unik
- Satu guru bisa mengampu beberapa mata pelajaran
- Jadwal berisi mata pelajaran atau kegiatan, salah satu
- Jam selesai harus sesudah jam mulai, dan jadwal satu kelas tidak boleh bentrok
- Bahasa Inggris hanya dijadwalkan untuk kelas 3 sampai 6
- Mata pelajaran dan kelas yang masih dipakai tidak bisa dihapus
- Data yang dihapus diarsipkan (kolom `archived`), jadi masih tersimpan di database

## Teknologi/Tools

- Laravel 12 dan PHP 8.3
- MySQL (XAMPP)
- Blade, HTML, CSS, dan JavaScript
- Login dibuat sendiri, tanpa Laravel Breeze
- Flatpickr untuk pilihan tanggal, disimpan lokal (tanpa CDN)

## Struktur Database

Nama database: `school_management_system`

| Tabel | Isi |
|---|---|
| `tbl_users` | Akun, peran, dan foto profil |
| `tbl_students` | Data siswa |
| `tbl_teachers` | Data guru |
| `tbl_classes` | Kelas dan tahun ajaran |
| `tbl_subjects` | Mata pelajaran |
| `tbl_teacher_subjects` | Penghubung guru dan mata pelajaran |
| `tbl_schedules` | Jadwal pelajaran dan kegiatan |

Relasi:
- `tbl_students` dan `tbl_teachers` terhubung ke `tbl_users` lewat `user_id`
- `tbl_students` terhubung ke `tbl_classes` lewat `class_id`
- `tbl_teachers` dan `tbl_subjects` terhubung lewat `tbl_teacher_subjects`
- `tbl_schedules` terhubung ke `tbl_classes`, dan bila berisi pelajaran, ke `tbl_subjects`

## Cara Menjalankan

Kebutuhan: PHP 8.3, Composer, XAMPP, dan Git. Internet diperlukan saat mengunduh.

1. Nyalakan MySQL di XAMPP (Apache juga, untuk phpMyAdmin).

2. Unduh proyek.

```bash
git clone https://github.com/Asri1294/School-Management-System.git
cd School-Management-System
```

3. Pasang pustaka.

```bash
composer install
```

4. Siapkan pengaturan.

```bash
copy .env.example .env
php artisan key:generate
```

5. Buat database `school_management_system` di http://localhost/phpmyadmin. Pengaturan bawaan memakai pengguna `root` tanpa kata sandi. Sesuaikan `.env` bila MySQL Anda berbeda.

6. Buat tabel dan isi data contoh.

```bash
php artisan migrate
php artisan db:seed
php artisan db:seed --class=ScheduleSeeder
```

Perhatian: `ScheduleSeeder` mengganti seluruh jadwal semester 1. Perubahan jadwal dari aplikasi akan hilang bila dijalankan lagi.

7. Jalankan aplikasi, lalu buka http://127.0.0.1:8000

```bash
php artisan serve
```

## Akun Contoh

Email dan kata sandi contoh untuk admin, guru, dan siswa ada di berkas seeder pada folder `database/seeders`. Akun ini hanya untuk pengujian lokal.

## Folder Penting

```
app/Http/          controller dan middleware
app/Models/        model
database/          migration dan seeder
public/            CSS, JavaScript, dan gambar
resources/views/   tampilan Blade
routes/web.php     rute
```

## Batasan dan Rencana Pengembangan

- Akun siswa belum bisa dibuat dari aplikasi
- Belum ada menu pengelolaan pengguna
- Guru pengajar belum dicatat di jadwal, sehingga belum ada jadwal per guru
- Belum ada impor data, absensi, serta pergantian tahun ajaran dan kelulusan
- Masih dijalankan secara lokal, belum di hosting