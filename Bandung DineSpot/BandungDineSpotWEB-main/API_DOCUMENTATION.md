# BandungDineSpot RESTful API Documentation

## Base URL

```
http://localhost:8000/api/v1
```

Untuk Flutter, sesuaikan dengan IP lokal komputer Anda:

-   Android Emulator: `http://10.0.2.2:8000/api/v1`
-   iOS Simulator: `http://localhost:8000/api/v1`
-   Real Device: `http://[IP_KOMPUTER]:8000/api/v1`

---

## Authentication

### Login

```
POST /login
```

**Body:**

```json
{
    "email": "user@example.com",
    "password": "password"
}
```

**Response:**

```json
{
    "success": true,
    "message": "Login berhasil",
    "data": {
        "user": { ... },
        "token": "1|abc123...",
        "token_type": "Bearer"
    }
}
```

### Register User

```
POST /register/user
```

**Body:**

```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password",
    "password_confirmation": "password"
}
```

### Register Restoran

```
POST /register/restoran
```

**Body:**

```json
{
    "name": "Nama Restoran",
    "address": "Alamat",
    "phone": "08123456789",
    "email": "resto@example.com",
    "password": "password",
    "password_confirmation": "password"
}
```

### Logout (Requires Auth)

```
POST /logout
Authorization: Bearer {token}
```

### Get Current User (Requires Auth)

```
GET /me
Authorization: Bearer {token}
```

---

## Restaurants (Public)

### List Restaurants

```
GET /restaurants?q={search}&per_page={10}
```

### Get Restaurant Detail

```
GET /restaurants/{id}
```

### Get Restaurant Ulasans

```
GET /restaurants/{id}/ulasans
```

---

## Dashboard (Requires Auth)

### User Dashboard

```
GET /dashboard/user
Authorization: Bearer {token}
```

### Restoran Dashboard

```
GET /dashboard/restoran
Authorization: Bearer {token}
```

### Admin Dashboard

```
GET /dashboard/admin
Authorization: Bearer {token}
```

---

## Reservasi (Requires Auth)

### List Reservasi

```
GET /reservasis
Authorization: Bearer {token}
```

### Create Reservasi (User)

```
POST /reservasis
Authorization: Bearer {token}
```

**Body:**

```json
{
    "restaurant_id": 1,
    "waktu_reservasi": "2026-01-15 19:00:00",
    "jumlah_tamu": 4,
    "catatan": "Dekat jendela"
}
```

### Get Reservasi Detail

```
GET /reservasis/{id}
Authorization: Bearer {token}
```

### Approve Reservasi (Restoran)

```
POST /reservasis/{id}/approve
Authorization: Bearer {token}
```

### Reject Reservasi (Restoran)

```
POST /reservasis/{id}/reject
Authorization: Bearer {token}
```

### Mark Datang (Restoran)

```
POST /reservasis/{id}/datang
Authorization: Bearer {token}
```

### Mark Tidak Datang (Restoran)

```
POST /reservasis/{id}/tidak-datang
Authorization: Bearer {token}
```

---

## Pembayaran (Requires Auth)

### Create Pembayaran (User)

```
POST /reservasis/{reservasi_id}/pembayaran
Authorization: Bearer {token}
Content-Type: multipart/form-data
```

**Body:**

```
nama_pengirim: John Doe
bank_pengirim: BCA
jumlah: 100000
bukti: [file]
```

### Refund Pembayaran (Restoran)

```
POST /pembayarans/{id}/refund
Authorization: Bearer {token}
```

---

## Ulasan (Requires Auth for create)

### Create Ulasan (User)

```
POST /ulasans
Authorization: Bearer {token}
```

**Body:**

```json
{
    "restaurant_id": 1,
    "rating": 5,
    "komentar": "Makanan enak!"
}
```

### My Restaurant Ulasans (Restoran)

```
GET /my-restaurant/ulasans
Authorization: Bearer {token}
```

### Balas Ulasan (Restoran)

```
POST /ulasans/{id}/balas
Authorization: Bearer {token}
```

**Body:**

```json
{
    "balasan": "Terima kasih atas ulasannya!"
}
```

### Delete Ulasan (Admin)

```
DELETE /ulasans/{id}
Authorization: Bearer {token}
```

---

## Reschedule (Requires Auth)

### List Reschedule Requests (Restoran)

```
GET /reschedules
Authorization: Bearer {token}
```

### Request Reschedule (User)

```
POST /reservasis/{reservasi_id}/reschedule
Authorization: Bearer {token}
```

**Body:**

```json
{
    "jadwal_baru": "2026-01-20 19:00:00",
    "alasan": "Ada keperluan mendadak"
}
```

### Approve Reschedule (Restoran)

```
POST /reschedules/{id}/approve
Authorization: Bearer {token}
```

### Reject Reschedule (Restoran)

```
POST /reschedules/{id}/reject
Authorization: Bearer {token}
```

---

## Admin (Requires Auth + Admin Role)

### List All Restaurants

```
GET /admin/restaurants
Authorization: Bearer {token}
```

### Verify Restaurant

```
POST /admin/restaurants/{id}/verify
Authorization: Bearer {token}
```

### Delete Restaurant

```
DELETE /admin/restaurants/{id}
Authorization: Bearer {token}
```

---

## My Restaurant (Restoran)

### Get My Restaurant

```
GET /my-restaurant
Authorization: Bearer {token}
```

### Update My Restaurant

```
PUT /my-restaurant
Authorization: Bearer {token}
Content-Type: multipart/form-data
```

### Laporan Keuangan

```
GET /laporan-keuangan
Authorization: Bearer {token}
```
