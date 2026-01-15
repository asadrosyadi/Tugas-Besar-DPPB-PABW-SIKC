# Panduan Koneksi Flutter ke Laravel RESTful API

## Struktur Folder

```
lib/
├── config/
│   └── api_config.dart       # Konfigurasi URL API dan endpoint
├── controllers/
│   ├── restaurant_controller.dart  # Controller untuk restoran
│   └── user_controller.dart        # Controller untuk user/auth
├── models/
│   ├── models.dart           # Export semua model
│   ├── reservasi_model.dart  # Model reservasi, pembayaran, reschedule
│   ├── restaurant_model.dart # Model restoran, ulasan
│   └── user_model.dart       # Model user
├── services/
│   ├── services.dart         # Export semua service
│   ├── api_service.dart      # Service dasar HTTP client
│   ├── auth_service.dart     # Service autentikasi
│   ├── dashboard_service.dart # Service dashboard
│   ├── pembayaran_service.dart # Service pembayaran
│   ├── reservasi_service.dart  # Service reservasi
│   └── ulasan_service.dart     # Service ulasan
├── views/
│   └── ... (tampilan UI)
└── main.dart
```

## Langkah Koneksi

### 1. Jalankan Laravel Server

```bash
cd d:\Semester 3\Tubes PABW\bandungdinespot
php artisan serve --host=0.0.0.0 --port=8000
```

> **PENTING:** Gunakan `--host=0.0.0.0` agar bisa diakses dari Android Emulator

### 2. Konfigurasi URL di Flutter

Edit file `lib/config/api_config.dart`:

```dart
class ApiConfig {
  // Pilih salah satu sesuai platform:

  // Windows/Web Testing
  // static const String baseUrl = 'http://localhost:8000/api/v1';

  // Android Emulator (AVD)
  static const String baseUrl = 'http://10.0.2.2:8000/api/v1';

  // Android Real Device (ganti IP komputer)
  // static const String baseUrl = 'http://192.168.x.x:8000/api/v1';
}
```

### 3. Install Dependencies Flutter

```bash
cd d:\bandungdinespot
flutter pub get
```

### 4. Jalankan Flutter App

```bash
flutter run
```

## Endpoint API yang Tersedia

### Public (Tanpa Login)

| Method | Endpoint                    | Deskripsi         |
| ------ | --------------------------- | ----------------- |
| POST   | `/login`                    | Login user        |
| POST   | `/register/user`            | Register user     |
| POST   | `/register/restoran`        | Register restoran |
| GET    | `/restaurants`              | List restoran     |
| GET    | `/restaurants/{id}`         | Detail restoran   |
| GET    | `/restaurants/{id}/ulasans` | Ulasan restoran   |

### Authenticated (Perlu Login)

| Method | Endpoint                   | Deskripsi          |
| ------ | -------------------------- | ------------------ |
| POST   | `/logout`                  | Logout             |
| GET    | `/me`                      | Data user login    |
| GET    | `/dashboard/user`          | Dashboard user     |
| GET    | `/dashboard/restoran`      | Dashboard restoran |
| GET    | `/dashboard/admin`         | Dashboard admin    |
| GET    | `/reservasis`              | List reservasi     |
| POST   | `/reservasis`              | Buat reservasi     |
| POST   | `/reservasis/{id}/approve` | Terima reservasi   |
| POST   | `/reservasis/{id}/reject`  | Tolak reservasi    |
| POST   | `/ulasans`                 | Buat ulasan        |
| POST   | `/ulasans/{id}/balas`      | Balas ulasan       |

## Contoh Penggunaan Service

### Login

```dart
import 'package:bandungdinespot/services/services.dart';

final authService = AuthService();
final result = await authService.login('email@example.com', 'password');

if (result.success) {
  print('Login berhasil: ${result.user?.name}');
  print('Token: ${result.token}');
} else {
  print('Error: ${result.message}');
}
```

### Fetch Restoran

```dart
import 'package:bandungdinespot/controllers/restaurant_controller.dart';

// Menggunakan Provider
final controller = Provider.of<RestaurantController>(context, listen: false);
await controller.fetchRestaurants();

// Akses data
for (var restaurant in controller.restaurants) {
  print(restaurant.name);
}
```

### Buat Reservasi

```dart
import 'package:bandungdinespot/services/services.dart';

final reservasiService = ReservasiService();
final result = await reservasiService.createReservasi(
  restaurantId: 1,
  waktuReservasi: DateTime.now().add(Duration(days: 1)),
  jumlahTamu: 4,
  catatan: 'Meja dekat jendela',
);

if (result.success) {
  print('Reservasi berhasil: ${result.reservasi?.id}');
}
```

## Troubleshooting

### Error: Connection refused

- Pastikan Laravel server running
- Cek firewall tidak memblokir port 8000
- Untuk Android emulator, gunakan `10.0.2.2` bukan `localhost`

### Error: 401 Unauthorized

- Token expired atau tidak valid
- Lakukan login ulang

### Error: 404 Not Found

- Cek endpoint URL sudah benar
- Pastikan route Laravel sudah ada

### Error: 500 Internal Server Error

- Cek Laravel log di `storage/logs/laravel.log`
- Kemungkinan error di backend

## CORS Configuration

Laravel sudah dikonfigurasi untuk menerima request dari Flutter:

```php
// config/cors.php
return [
    'paths' => ['api/*', 'sanctum/csrf-cookie'],
    'allowed_methods' => ['*'],
    'allowed_origins' => ['*'],
    'allowed_headers' => ['*'],
    'supports_credentials' => true,
];
```

## Multi-Authentication & Role

Aplikasi mendukung 3 role:

1. **user** - Pengguna biasa (dapat reservasi, ulasan)
2. **restoran** - Pemilik restoran (kelola reservasi, balas ulasan)
3. **admin** - Administrator (verifikasi restoran, hapus ulasan)

Token authentication menggunakan Laravel Sanctum.
