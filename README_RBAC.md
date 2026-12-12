# README - RBAC Dynamic Role-Based Access Control

## Aplikasi Manajemen Pelatihan menggunakan Laravel 13

### Deskripsi
Sistem RBAC dinamis yang memungkinkan Super Admin mengelola role, permission, dan akses user melalui antarmuka aplikasi tanpa perlu mengubah source code.

### Fitur Utama
1. **Manajemen Role** - Buat, edit, hapus role secara dinamis
2. **Manajemen Permission** - Buat, edit, kelompokkan permission per modul
3. **Pengesian Role ke User** - Memberikan satu atau beberapa role ke user
4. **Multi-Role Support** - User bisa memiliki lebih dari satu role
5. **Super Admin Protection** - Role Super Admin tidak bisa dihapus dan memiliki akses penuh
6. **Sidebar Dinamis** - Menu AdminLTE 4 tampil berdasarkan permission user
7. **Audit Log** - Catat semua perubahan RBAC
8. **Authorized Routes** - Semua route dilindungi berdasarkan permission

### Fase Implementasi
- FASE 1: Audit Project - SELESAI
- FASE 2: Database dan Package - BELUM SELESAI
- FASE 3: Permission Master - DALAM PROGRES
- FASE 4: Role Management - BELUM MULAI
- FASE 5: User Role Assignment - BELUM MULAI
- FASE 6: Sidebar dan Authorization - BELUM MULAI
- FASE 7: Audit Log dan Testing - BELUM MULAI

### Struktur Database (rencana)
- `roles` table - Menyimpan data role
- `permissions` table - Menyimpan data permission (dengan kolom modul, deskripsi, status tambahan)
- `model_has_roles` table - Relasi user-ke-role
- `model_has_permissions` table - Relasi user-ke-permission
- `permission_role` table - Relasi role-ke-permission

### Cara Menggunakan
1. Login sebagai Super Admin
2. Akses halaman /roles untuk mengelola role
3. Akses halaman /permissions untuk mengelola permission
4. Assign role ke user melalui halaman /users/{id}/roles
5. Menu sidebar akan otomatis berubah berdasarkan permission user

### Super Admin
- Role khusus dengan akses penuh ke seluruh fitur
- Tidak dapat dihapus melalui antarmuka administrasi
- Hanya bisa dilempatkan melalui mekanisme yang aman

### Keamanan
- Semua proses membutuhkan autentikasi
- Validasi nama role unik
- Permission harus terdaftar sebelum diberikan
- Gunakan database transaction untuk operasi sinkronisasi
- Lindungi data sensitif menggunakan Policy
