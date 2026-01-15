# 🔗 PANDUAN KONEKSI FLUTTER KE LARAVEL API

Panduan lengkap untuk menghubungkan aplikasi Flutter BandungDinespot dengan Laravel Backend.

---

## 📋 PERSIAPAN

### Yang Harus Sudah Ada:
- ✅ Project Laravel BandungDinespot sudah jadi
- ✅ Database MySQL sudah terisi data restoran
- ✅ Laravel bisa dijalankan dengan `php artisan serve`
- ✅ Flutter project sudah dibuka di VS Code

---

## 🚀 LANGKAH-LANGKAH SETUP

### STEP 1: Jalankan Laravel Backend

```bash
# Buka folder Laravel di terminal/cmd
cd path/ke/folder/laravel

# Jalankan server Laravel
php artisan serve
```

**Output yang benar:**
```
Laravel development server started: http://127.0.0.1:8000
```

**Tips:**
- Jangan tutup terminal ini!
- Laravel harus tetap running selama testing
- Buka tab terminal baru untuk command lain

---

### STEP 2: Test API Laravel di Browser

Buka browser, akses URL ini:
```
http://localhost:8000/api/restaurants
```

**Harusnya muncul JSON seperti ini:**
```json
{
  "status": "success",
  "data": [
    {
      "id": 1,
      "name": "Warung Nasi Ampera",
      "description": "Restoran Sunda dengan cita rasa autentik",
      "image": "restaurant1.jpg",
      "city": "Bandung",
      "rating": 4.5,
      "category": "kuliner_lokal",
      "is_verified": true
    },
    ...
  ]
}
```

**Jika error 404:** Route API belum dibuat di Laravel

---

### STEP 3: Cek Routes Laravel

Buka file: `routes/api.php` di project Laravel

Pastikan ada route ini:
```php
<?php

use App\Http\Controllers\RestaurantController;

Route::get('/restaurants', [RestaurantController::class, 'index']);
Route::get('/restaurants/{id}', [RestaurantController::class, 'show']);
```

**Jika belum ada, tambahkan!**

---

### STEP 4: Cek RestaurantController Laravel

File: `app/Http/Controllers/RestaurantController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use Illuminate\Http\Request;

class RestaurantController extends Controller
{
    // GET: Ambil semua data restoran
    public function index()
    {
        $restaurants = Restaurant::all();

        return response()->json([
            'status' => 'success',
            'data' => $restaurants
        ]);
    }

    // GET: Ambil 1 restoran berdasarkan ID
    public function show($id)
    {
        $restaurant = Restaurant::find($id);

        if (!$restaurant) {
            return response()->json([
                'status' => 'error',
                'message' => 'Restaurant not found'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $restaurant
        ]);
    }
}
```

---

### STEP 5: Setup CORS di Laravel

**Kenapa perlu CORS?**
- Flutter perlu akses API dari domain berbeda
- Tanpa CORS, request akan ditolak browser

**Cara setup:**

1. Buka: `config/cors.php`

2. Update menjadi:
```php
<?php

return [
    'paths' => ['api/*'],
    'allowed_methods' => ['*'],
    'allowed_origins' => ['*'],
    'allowed_origins_patterns' => [],
    'allowed_headers' => ['*'],
    'exposed_headers' => [],
    'max_age' => 0,
    'supports_credentials' => false,
];
```

3. Restart Laravel server (Ctrl+C, lalu `php artisan serve` lagi)

---

### STEP 6: Konfigurasi Flutter

#### 6.1 Buka file: `lib/config/api_config.dart`

#### 6.2 Pilih URL sesuai platform testing:

**A. Testing di Windows/Web:**
```dart
static const String baseUrl = 'http://localhost:8000/api';
```

**B. Testing di Android Emulator:**
```dart
static const String baseUrl = 'http://10.0.2.2:8000/api';
```

**C. Testing di Android Real Device:**
```dart
// Ganti dengan IP komputer Anda
static const String baseUrl = 'http://192.168.1.5:8000/api';
```

**Cara cek IP komputer:**
- Windows: Buka CMD, ketik `ipconfig`
- Mac/Linux: Buka Terminal, ketik `ifconfig`
- Cari "IPv4 Address", contoh: 192.168.1.5

---

### STEP 7: Test Koneksi dari Flutter

#### 7.1 Buka: `lib/views/home_screen.dart`

#### 7.2 Tambahkan di initState:

```dart
@override
void initState() {
  super.initState();

  // Fetch data restoran dari Laravel
  WidgetsBinding.instance.addPostFrameCallback((_) {
    Provider.of<RestaurantController>(context, listen: false).fetchRestaurants();
  });
}
```

#### 7.3 Run aplikasi Flutter:

```bash
flutter run
```

#### 7.4 Lihat log di terminal:

**Jika berhasil:**
```
✅ Berhasil load 10 restoran dari API
```

**Jika gagal:**
```
❌ Exception: Failed host lookup
→ Laravel belum running!

❌ Error: 404
→ Route Laravel salah

❌ Exception: Connection refused
→ URL Flutter salah atau firewall blocking
```

---

## 🐛 TROUBLESHOOTING

### Error: "Failed host lookup"
**Penyebab:** Laravel belum running
**Solusi:**
1. Buka terminal Laravel
2. Jalankan `php artisan serve`
3. Restart aplikasi Flutter

### Error: "Connection refused"
**Penyebab:**
- URL Flutter salah
- Firewall blocking port 8000

**Solusi:**
1. Cek URL di `api_config.dart`
2. Matikan firewall sementara
3. Pastikan Laravel running di port 8000

### Error: "404 Not Found"
**Penyebab:** Route API belum dibuat

**Solusi:**
1. Buka `routes/api.php`
2. Tambahkan route restaurants
3. Restart Laravel

### Error: "500 Internal Server Error"
**Penyebab:** Error di Laravel

**Solusi:**
1. Cek log Laravel: `storage/logs/laravel.log`
2. Atau jalankan: `php artisan tail`
3. Fix error sesuai log

### Data tidak muncul di Flutter
**Cek:**
1. Laravel return JSON benar? (test di browser)
2. Flutter sudah panggil fetchRestaurants()?
3. Lihat log print() di terminal Flutter

---

## 📱 TESTING DI DEVICE

### Android Emulator (AVD)
```dart
// api_config.dart
static const String baseUrl = 'http://10.0.2.2:8000/api';
```

### Android Real Device (HP Fisik)
**Syarat:** HP dan Laptop harus 1 WiFi!

1. Cek IP laptop:
```bash
ipconfig
# Contoh hasil: 192.168.1.5
```

2. Update Flutter:
```dart
// api_config.dart
static const String baseUrl = 'http://192.168.1.5:8000/api';
```

3. Izinkan firewall:
   - Windows: Allow port 8000
   - Mac: System Preferences → Security → Firewall

### iOS Simulator
```dart
static const String baseUrl = 'http://localhost:8000/api';
```

---

## ✅ CHECKLIST KONEKSI SUKSES

- [ ] Laravel running (`php artisan serve`)
- [ ] API test di browser berhasil
- [ ] CORS sudah dikonfigurasi
- [ ] baseUrl Flutter sudah benar
- [ ] fetchRestaurants() sudah dipanggil
- [ ] Data restoran muncul di aplikasi

---

## 📞 BANTUAN TAMBAHAN

**Jika masih error:**
1. Screenshot error di terminal Flutter
2. Screenshot API response di browser
3. Screenshot routes Laravel
4. Tanyakan ke dosen/teman

**Dokumentasi:**
- Flutter HTTP: https://pub.dev/packages/http
- Laravel API: https://laravel.com/docs/routing
- CORS: https://laravel.com/docs/cors

---

**Selamat mencoba! 🎉**

Jika koneksi sukses, data restoran dari database Laravel akan muncul di aplikasi Flutter!
