# IMPLEMENTATION PLAN - RBAC

## FASE 1 — AUDIT PROJECT

### Tugas
- [x] Periksa struktur folder
- [x] Periksa model User
- [x] Periksa autentikasi
- [x] Periksa route
- [x] Periksa migration
- [x] Periksa layout AdminLTE
- [x] Periksa seluruh modul existing
- [x] Identifikasi route dan tindakan yang harus dilindungi
- [x] Buat dokumentasi hasil audit

### Hasil Audit
- Laravel 13 terpasang
- Spatie Laravel Permission 8.6.1 terpasang (via composer.json)
- Tabel database existing: users, password_reset_tokens, sessions, cache, jobs, calon_peserta_pelatihan, jadwal, data_instruktur, rekap_kegiatan
- Route existing: dashboard, users (CRUD), calon-peserta-pelatihan (CRUD + export/template/import), jadwal (CRUD + export/template/import), data-instruktur (CRUD + export/template/import + dokumen), rekap-kegiatan (CRUD), login, logout
- Route RBAC (sudah ada sebagai stub): /roles (resource, tanpa show), /permissions (index, create, store, edit, update, destroy)
- User model extends Authenticatable tanpa HasRoles trait
- Belum ada tabel RBAC (roles, permissions, model_has_roles, model_has_permissions, permission_role)

### Kondisi Aplikasi
- Aplikasi manajemen pelatihan sudah berjalan
- Fitur calon peserta, jadwal, data instruktur, rekap kegiatan sudah ada
- Tidak ada fitur role/permission aktif (stub controller dan route sudah ada, tapi method masih kosong)

### Risiko
- Penambahan tabel RBAC baru tidak memengaruhi data existing (tabel baru)
- Perubahan route bisa memengaruhi alur user yang sudah ada
- Super Admin perlu dilindungi agar administrator biasa tidak bisa menghapusnya

---

## FASE 2 — DATABASE DAN PACKAGE

### Tugas
- [ ] Periksa apakah Spatie Laravel Permission sudah terpasang
- [ ] Instal versi yang kompatibel dengan Laravel 13
- [ ] Jalankan migration secara aman
- [ ] Buat konfigurasi permission cache

### Status
- Spatie Laravel Permission 8.6.1 terpasang (composer.json + vendor)
- Migration tables: BELUM ADA (perlu publish/install dari vendor/spatie/laravel-permission)
- Konfigurasi: BELUM DIPUBLISH (config/permission.php belum ada)

### Catatan
- Package spatie/laravel-permission versi 8.6.1 kompatibel dengan Laravel 13
- Tables yang perlu dibuat: roles, permissions, model_has_roles, model_has_permissions, permission_role
- Permission perlu kolom tambahan: modul, deskripsi, status (sesuai spesifikasi)

---

## FASE 3 — PERMISSION MASTER

### Tugas
- [ ] Buat daftar permission berdasarkan modul existing
- [ ] Kelompokkan permission berdasarkan modul
- [ ] Buat seeder awal
- [ ] Pastikan seeder idempotent
- [ ] Sediakan mekanisme penambahan permission dinamis

### Daftar Permission Awal (berdasarkan modul existing)
Modul: dashboard
- dashboard.view

Modul: calon-peserta-pelatihan
- calon-peserta-pelatihan.view
- calon-peserta-pelatihan.create
- calon-peserta-pelatihan.update
- calon-peserta-pelatihan.delete

Modul: data-instruktur
- data-instruktur.view
- data-instruktur.create
- data-instruktur.update
- data-instruktur.delete
- data-instruktur.document.view

Modul: jadwal
- jadwal.view
- jadwal.create
- jadwal.update
- jadwal.delete

Modul: rekap-kegiatan
- rekap-kegiatan.view
- rekap-kegiatan.create
- rekap-kegiatan.update
- rekap-kegiatan.delete

Modul: honorarium
- honorarium.view
- honorarium.calculate
- honorarium.update

Modul: pengajuan
- pengajuan.view
- pengajuan.submit
- pengajuan.verify
- pengajuan.approve
- pengajuan.reject

Modul: pembayaran
- pembayaran.view
- pembayaran.create
- pembayaran.update

Modul: reports
- reports.operasional
- reports.keuangan

Modul: audit
- audit.view

Modul: settings
- settings.manage

### Seeder Awal
- Seeder harus idempotent (firstOrCreate)
- Seeder harus tidak membuat duplikasi permission yang sudah ada

### Mekanisme Penambahan Permission Dinamis
- Halaman admin untuk menambah permission baru
- Form: nama permission, slug permission, modul, deskripsi
- Hanya Super Admin yang bisa menambah permission
- Setiap permission baru harus divalidasi apakah sudah ada di route/controller terkait

---

## FASE 4 — ROLE MANAGEMENT

### Tugas
- [ ] Buat controller role
- [ ] Buat route role
- [ ] Buat halaman CRUD role
- [ ] Buat pengaturan permission per role
- [ ] Implementasikan perlindungan Super Admin

---

## FASE 5 — USER ROLE ASSIGNMENT

### Tugas
- [ ] Integrasikan role dengan user existing
- [ ] Buat halaman pengaturan role user
- [ ] Dukung multi-role
- [ ] Tampilkan permission efektif user

---

## FASE 6 — SIDEBAR DAN AUTHORIZATION

### Tugas
- [ ] Integrasi permission ke menu sidebar
- [ ] Lindungi route
- [ ] Lindungi controller dan action
- [ ] Lindungi tombol dan form
- [ ] Implementasikan Policy untuk data sensitif

---

## FASE 7 — AUDIT LOG DAN TESTING

### Tugas
- [ ] Implementasikan audit log
- [ ] Test seluruh role
- [ ] Test seluruh permission
- [ ] Test akses langsung melalui URL
- [ ] Test request tanpa permission
- [ ] Test multi-role
- [ ] Test perubahan permission secara dinamis
- [ ] Test Super Admin
- [ ] Test user nonaktif
