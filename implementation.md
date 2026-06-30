HANDOVER DOCUMENT - SLEEPINGPPKD HOTEL MANAGEMENT SYSTEM
Untuk AI Agent / Developer Selanjutnya

1. 🏨 PROJECT OVERVIEW
Nama Project	SleepingPPKD Hotel Management System
Base Project	CallMeHotel (Laravel 12)
Status	70% Selesai (Struktur & Logic Core OK, Views & beberapa Controller perlu diisi)
Tujuan	Sistem manajemen hotel untuk walk-in check-in, check-out, pembersihan kamar, dan manajemen breakfast.
Target User	Usia 20-45 tahun (UI/UX friendly).
2. 🔄 FLOW BISNIS YANG SUDAH TERIMPLEMENTASI (Backend Logic)
FO (Front Office) login, pilih "Check-in".

Pilih Customer & Kamar (hanya status available).

Isi tanggal & include breakfast (Ya/Tidak).

Simpan → Status kamar berubah menjadi occupied.

Jika include breakfast → sistem otomatis buat data booking_breakfasts & notifikasi ke F&B.

Customer menginap.

FO klik "Check-out" → Status kamar menjadi need_cleaning & sistem buat cleaning_tasks + notifikasi ke HK.

HK lihat daftar tugas, klik "Selesai" → Status kamar menjadi available & notifikasi ke FO.

3. ✅ APA YANG SUDAH 100% SIAP (JANGAN DIUBAH)
Komponen	Keterangan
Authentication	Laravel Breeze (Login, Register, Logout, Reset Password).
Multi-Role System	Role: superadmin, front_office, house_keeping, fb. Sudah pakai Middleware role.
Database (Migration)	7 tabel: users, rooms, customers, bookings, booking_breakfasts, cleaning_tasks, notifications. Relasi lengkap.
Seeder	UserSeeder (ada 5 akun default) & RoomSeeder (25 kamar) sudah berhasil dijalankan.
Routes (web.php)	SUDAH LENGKAP & RAPI. Semua route untuk Admin, Staff (FO), HK, FB, dan User sudah didefinisikan dengan prefix & middleware.
Logic Core (3 Controller Ini SUDAH LENGKAP)	Staff/BookingController (Check-in/out), HouseKeeping/CleaningController (Selesai bersih), FoodBeverage/BreakfastController (Siapkan breakfast). Semua notifikasi otomatis sudah jalan di sini.
Notifikasi System	Model Notification siap pakai. Logic notifikasi sudah tertanam di Controller di atas.
4. 🚨 [ACTION REQUIRED] APA YANG KURANG & PERLU DISELESAIKAN (30%)
A. Controller yang KOSONG / PERLU DIISI (Prioritas Tertinggi)
AI Agent berikutnya WAJIB mengisi method di controller berikut:

Controller	File Path	Method yang KOSONG
Admin/DashboardController	app/Http/Controllers/Admin/DashboardController.php	index() → Ambil statistik (total kamar, booking, user, dll).
Admin/RoomManagementController	app/Http/Controllers/Admin/RoomManagementController.php	SEMUA (index, create, store, edit, update, destroy). Ini CRUD Kamar untuk Superadmin.
Admin/UserManagementController	app/Http/Controllers/Admin/UserManagementController.php	listUsers, listStaff, destroy, editRole, updateRole.
Admin/ReportController	app/Http/Controllers/Admin/ReportController.php	fo(), hk(), fb() (tampilkan laporan semua dept).
Staff/DashboardController	app/Http/Controllers/Staff/DashboardController.php	index() → Statistik untuk FO (check-in/out hari ini, kamar terisi).
Staff/CustomerController	app/Http/Controllers/Staff/CustomerController.php	SEMUA CRUD (index, create, store, edit, update, destroy).
Staff/RoomStatusController	app/Http/Controllers/Staff/RoomStatusController.php	index() → Tampilkan daftar kamar & statusnya (untuk FO lihat ketersediaan).
HouseKeeping/DashboardController	app/Http/Controllers/HouseKeeping/DashboardController.php	index() → Statistik untuk HK (kamar perlu cleaning, task selesai).
FoodBeverage/DashboardController	app/Http/Controllers/FoodBeverage/DashboardController.php	index() → Statistik untuk F&B (pesanan pending hari ini).
UserDashboardController	app/Http/Controllers/UserDashboardController.php	index() → Statistik untuk Customer (riwayat booking).
HomeController	app/Http/Controllers/HomeController.php	about() dan contact() (tampilkan halaman).
ReservationController	app/Http/Controllers/ReservationController.php	store() (jika customer melakukan booking online).
💡 Tips untuk AI Agent: Untuk mengisi controller di atas, cukup ambil data dari Model yang sesuai (Room::count(), Booking::whereDate(), dll.) dan kirim ke View masing-masing.

B. View / Blade Template yang BELUM DIBUAT (Wajib dibuat)
Folder	File yang Hilang
resources/views/layouts/	hk.blade.php dan fb.blade.php (copy dari staff.blade.php, ubah menu).
resources/views/staff/bookings/	index.blade.php, create.blade.php, show.blade.php (untuk cetak tanda tangan).
resources/views/staff/customers/	index.blade.php, create.blade.php, edit.blade.php.
resources/views/admin/rooms/	index.blade.php, create.blade.php, edit.blade.php.
resources/views/admin/users/	index.blade.php, edit-role.blade.php.
resources/views/admin/reports/	fo.blade.php, hk.blade.php, fb.blade.php.
resources/views/hk/cleaning/	index.blade.php (tampilkan daftar task).
resources/views/fb/breakfast/	index.blade.php (tampilkan daftar pesanan).
💡 Tips: Template untuk staff/bookings/create, hk/cleaning/index, dan fb/breakfast/index sudah diberikan di chat sebelumnya (bisa di-copy).

C. Issue / Bug yang Perlu DICEK & DIPERBAIKI
Foto Kamar Tidak Muncul:

Cek path di database (kolom image atau photo).

Pastikan sudah menjalankan php artisan storage:link.

Jika masih error, ganti path di View menjadi {{ asset('storage/'.$room->image) }}.

Menu Sidebar:

File staff.blade.php sudah ada, tapi menu untuk HK dan F&B belum dibuat.

AI Agent harus membuat file layouts/hk.blade.php dan layouts/fb.blade.php dengan menu masing-masing (referensi ada di chat sebelumnya).

Form Tanda Tangan Digital:

Belum ada. Tambahkan library signature_pad di halaman staff/bookings/show.blade.php.

5. 🔐 AKUN DEFAULT UNTUK LOGIN (Gunakan untuk Testing)
Role	Email	Password
Superadmin	superadmin@hotel.com	password123
Front Office	fo@hotel.com	password123
House Keeping	hk@hotel.com	password123
F&B	fb@hotel.com	password123
Customer	customer@test.com	password123
6. 🗄️ DATABASE SCHEMA (Referensi Cepat)
users: id, name, email, password, role, ...

rooms: id, room_number, floor, room_type, price_per_night, status (enum: available, occupied, need_cleaning, maintenance, reserved), has_breakfast, facilities, ...

customers: id, name, identity_number, phone, email, address

bookings: id, booking_code, customer_id, room_id, user_id, check_in_date, check_out_date, check_in_at, check_out_at, total_nights, total_price, include_breakfast, status, notes

booking_breakfasts: id, booking_id, breakfast_date, status, prepared_by

cleaning_tasks: id, room_id, booking_id, assigned_to, status, started_at, completed_at

notifications: id, user_id, type, title, message, link, is_read

7. 🛠️ PERINTAH AWAL YANG WAJIB DIJALANKAN OLEH AI AGENT BERIKUTNYA
bash
# 1. Pindah ke direktori project
cd /path/to/project-website-semester2  # atau nama folder anda

# 2. Install dependencies (jika belum)
composer install
npm install

# 3. Copy .env (jika belum ada)
cp .env.example .env

# 4. Konfigurasi database di .env (DB_DATABASE=hotel_ku)

# 5. Generate key
php artisan key:generate

# 6. Jalankan migrasi & seeder (jika perlu reset)
php artisan migrate:fresh --seed

# 7. Buat storage link
php artisan storage:link

# 8. Clear semua cache
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear

# 9. Jalankan server
php artisan serve
8. 📝 RINGKASAN TINDAKAN UNTUK AI AGENT BERIKUTNYA
Fokus utama: Buka file-file di poin 4.A (Controller kosong) dan isi method-nya dengan logika query database. Gunakan Model yang sudah ada (Room, Booking, User, Customer, dll.).

Kedua: Buat semua file View yang hilang di poin 4.B. Gunakan template layouts/admin.blade.php atau layouts/staff.blade.php sebagai acuan.

Ketiga: Perbaiki issue foto & buat menu sidebar untuk HK/F&B.

Keempat: Test seluruh flow dari Login → Check-in (include breakfast) → Check-out → Cleaning → Selesai.

Terakhir: Customisasi tampilan (warna, font, loading animation) agar sesuai target user 20-45 tahun.

9. 🎯 STATUS AKHIR
Selesai (70%): Struktur database, routing, autentikasi, middleware, logic Booking/Cleaning/Breakfast, notifikasi.

Pending (30%): Controller kosong (Dashboard, RoomManagement, UserManagement, CustomerManagement, Report), sebagian besar View/Blade, UI/UX, dan fitur tanda tangan digital.

Catatan Penting: Jangan ubah struktur routes/web.php, model, atau migration yang sudah ada. Semua sudah terintegrasi dengan baik. Cukup fokus ke Controller dan View.
