# Testing Sistem Privilege AUCTOBID

## Akun Testing yang Tersedia

### 1. Administrator
- **Username**: admin
- **Password**: admin123
- **Email**: admin@auctobid.com
- **Role**: administrator

### 2. Petugas
- **Username**: petugas
- **Password**: petugas123
- **Role**: petugas

### 3. Masyarakat
- Gunakan akun yang sudah ada atau register baru
- **Role**: masyarakat

## API Endpoints untuk Testing

### Authentication
```bash
# Login Multi-Role
POST /api/login
{
    "username": "admin",
    "password": "admin123"
}

# Logout
POST /api/logout
Headers: Authorization: Bearer {token}

# Get Profile
GET /api/me
Headers: Authorization: Bearer {token}
```

### Registrasi (Privilege: administrator, masyarakat)
```bash
# Register Admin (hanya admin yang bisa)
POST /api/admin/register
Headers: Authorization: Bearer {admin_token}
{
    "nama_admin": "Admin Baru",
    "username": "admin2",
    "email": "admin2@test.com",
    "password": "password123",
    "password_confirmation": "password123",
    "level": "administrator"
}

# Register Petugas (hanya admin yang bisa)
POST /api/petugas/register
Headers: Authorization: Bearer {admin_token}
{
    "nama_petugas": "Petugas Baru",
    "username": "petugas2",
    "password": "password123",
    "level": "petugas"
}

# Register Masyarakat (public)
POST /api/masyarakat/register
{
    "nama_lengkap": "Masyarakat Baru",
    "username": "user1",
    "email": "user1@test.com",
    "password": "password123",
    "password_confirmation": "password123",
    "telp": "08123456789"
}
```

### Pendataan Barang (Privilege: administrator, petugas)
```bash
# List Lelang
GET /api/lelang
Headers: Authorization: Bearer {admin_or_petugas_token}

# Detail Lelang
GET /api/lelang/{id}
Headers: Authorization: Bearer {admin_or_petugas_token}
```

### Penawaran (Privilege: masyarakat)
```bash
# Buat Penawaran
POST /api/bid
Headers: Authorization: Bearer {masyarakat_token}
{
    "id_barang": 1,
    "penawaran_harga": 150000
}

# Lihat Penawaran Saya
GET /api/my-bids
Headers: Authorization: Bearer {masyarakat_token}

# Lihat Penawaran untuk Barang Tertentu
GET /api/barang/{id}/bids
Headers: Authorization: Bearer {masyarakat_token}
```

### Membuka/Menutup Lelang (Privilege: petugas)
```bash
# Buka Lelang
POST /api/lelang/{id}/buka
Headers: Authorization: Bearer {petugas_token}

# Tutup Lelang
POST /api/lelang/{id}/tutup
Headers: Authorization: Bearer {petugas_token}
```

### Generate Laporan (Privilege: administrator, petugas)
```bash
# Laporan Lelang
GET /api/laporan/lelang?tanggal_mulai=2025-01-01&tanggal_akhir=2025-12-31
Headers: Authorization: Bearer {admin_or_petugas_token}

# Laporan Penawaran
GET /api/laporan/penawaran?tanggal_mulai=2025-01-01&tanggal_akhir=2025-12-31
Headers: Authorization: Bearer {admin_or_petugas_token}

# Laporan User
GET /api/laporan/user
Headers: Authorization: Bearer {admin_or_petugas_token}
```

## Skenario Testing

### 1. Test Login Multi-Role
- [ ] Login sebagai admin → berhasil, dapat token dan role "administrator"
- [ ] Login sebagai petugas → berhasil, dapat token dan role "petugas"
- [ ] Login sebagai masyarakat → berhasil, dapat token dan role "masyarakat"
- [ ] Login dengan kredensial salah → gagal dengan error 401

### 2. Test Privilege Registrasi
- [ ] Admin register admin baru → berhasil
- [ ] Admin register petugas baru → berhasil
- [ ] Petugas register admin → gagal 403 (forbidden)
- [ ] Masyarakat register → berhasil (public endpoint)

### 3. Test Privilege Pendataan Barang
- [ ] Admin akses /api/lelang → berhasil
- [ ] Petugas akses /api/lelang → berhasil
- [ ] Masyarakat akses /api/lelang → gagal 403

### 4. Test Privilege Penawaran
- [ ] Masyarakat buat penawaran → berhasil
- [ ] Admin buat penawaran → gagal 403
- [ ] Petugas buat penawaran → gagal 403

### 5. Test Privilege Membuka/Menutup Lelang
- [ ] Petugas buka/tutup lelang → berhasil
- [ ] Admin buka/tutup lelang → gagal 403
- [ ] Masyarakat buka/tutup lelang → gagal 403

### 6. Test Privilege Generate Laporan
- [ ] Admin akses laporan → berhasil
- [ ] Petugas akses laporan → berhasil
- [ ] Masyarakat akses laporan → gagal 403

## Cara Testing

1. **Menggunakan Postman/Insomnia**:
   - Import collection dengan endpoints di atas
   - Test setiap endpoint dengan token yang sesuai
   - Verifikasi response code dan message

2. **Menggunakan curl**:
   ```bash
   # Login
   curl -X POST http://localhost:8000/api/login \
     -H "Content-Type: application/json" \
     -d '{"username":"admin","password":"admin123"}'
   
   # Test endpoint dengan token
   curl -X GET http://localhost:8000/api/lelang \
     -H "Authorization: Bearer YOUR_TOKEN_HERE"
   ```

3. **Akses halaman privilege**:
   - Buka http://localhost:8000/privilege untuk melihat tabel privilege

## Expected Results

- ✅ **200/201**: Request berhasil dengan privilege yang sesuai
- ❌ **401**: Unauthorized (belum login)
- ❌ **403**: Forbidden (tidak memiliki privilege)
- ❌ **422**: Validation error
- ❌ **404**: Resource not found
