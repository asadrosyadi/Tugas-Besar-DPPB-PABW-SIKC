# 🔧 SETUP LARAVEL API - Panduan Lengkap

Panduan membuat API Laravel yang kompatibel dengan aplikasi Flutter BandungDinespot.

---

## 📁 STRUKTUR YANG DIBUTUHKAN

```
laravel-project/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── Api/
│   │           └── RestaurantController.php
│   └── Models/
│       └── Restaurant.php
├── database/
│   ├── migrations/
│   │   └── xxxx_create_restaurants_table.php
│   └── seeders/
│       └── RestaurantSeeder.php
├── routes/
│   └── api.php
└── config/
    └── cors.php
```

---

## STEP 1: Buat Migration

```bash
php artisan make:migration create_restaurants_table
```

### File: `database/migrations/xxxx_create_restaurants_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('restaurants', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->string('image')->nullable();
            $table->string('city');
            $table->decimal('rating', 2, 1)->default(0.0);
            $table->string('category')->nullable();
            $table->boolean('is_verified')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('restaurants');
    }
};
```

**Jalankan migration:**
```bash
php artisan migrate
```

---

## STEP 2: Buat Model

```bash
php artisan make:model Restaurant
```

### File: `app/Models/Restaurant.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Restaurant extends Model
{
    use HasFactory;

    /**
     * Kolom yang bisa diisi mass assignment
     */
    protected $fillable = [
        'name',
        'description',
        'image',
        'city',
        'rating',
        'category',
        'is_verified',
    ];

    /**
     * Casting tipe data
     */
    protected $casts = [
        'rating' => 'float',
        'is_verified' => 'boolean',
    ];
}
```

---

## STEP 3: Buat Controller

```bash
php artisan make:controller Api/RestaurantController
```

### File: `app/Http/Controllers/Api/RestaurantController.php`

```php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use Illuminate\Http\Request;

class RestaurantController extends Controller
{
    /**
     * GET: Ambil semua data restoran
     * URL: /api/restaurants
     */
    public function index()
    {
        try {
            // Ambil semua data restoran
            $restaurants = Restaurant::all();

            // Return JSON response
            return response()->json([
                'status' => 'success',
                'message' => 'Data restoran berhasil diambil',
                'data' => $restaurants
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal mengambil data: ' . $e->getMessage(),
                'data' => []
            ], 500);
        }
    }

    /**
     * GET: Ambil 1 restoran berdasarkan ID
     * URL: /api/restaurants/{id}
     */
    public function show($id)
    {
        try {
            $restaurant = Restaurant::find($id);

            if (!$restaurant) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Restoran tidak ditemukan',
                    'data' => null
                ], 404);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Data restoran berhasil diambil',
                'data' => $restaurant
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal mengambil data: ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
    }
}
```

---

## STEP 4: Setup Routes API

### File: `routes/api.php`

```php
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RestaurantController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Route untuk testing
Route::get('/', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'API BandungDinespot aktif!',
        'version' => '1.0'
    ]);
});

// Route Restaurants
Route::get('/restaurants', [RestaurantController::class, 'index']);
Route::get('/restaurants/{id}', [RestaurantController::class, 'show']);

// Route lainnya (optional, untuk fitur selanjutnya)
// Route::post('/login', [AuthController::class, 'login']);
// Route::post('/register', [AuthController::class, 'register']);
```

---

## STEP 5: Konfigurasi CORS

### File: `config/cors.php`

```php
<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    'allowed_origins' => ['*'],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,
];
```

---

## STEP 6: Isi Data Sample (Seeder)

```bash
php artisan make:seeder RestaurantSeeder
```

### File: `database/seeders/RestaurantSeeder.php`

```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Restaurant;

class RestaurantSeeder extends Seeder
{
    public function run(): void
    {
        $restaurants = [
            [
                'name' => 'Warung Nasi Ampera',
                'description' => 'Restoran Sunda dengan cita rasa autentik Bandung. Menyajikan berbagai menu khas Sunda dengan bumbu tradisional.',
                'image' => 'restaurant1.jpg',
                'city' => 'Bandung',
                'rating' => 4.5,
                'category' => 'kuliner_lokal',
                'is_verified' => true,
            ],
            [
                'name' => 'Kopi Kenangan',
                'description' => 'Coffee shop modern dengan berbagai varian kopi dan minuman kekinian. Tempat nyaman untuk nongkrong.',
                'image' => 'restaurant2.jpg',
                'city' => 'Bandung',
                'rating' => 4.3,
                'category' => 'cafe',
                'is_verified' => true,
            ],
            [
                'name' => 'Baso Tahu Bandung',
                'description' => 'Bakso dan tahu legendaris dengan kuah yang gurih. Menu favorit warga Bandung sejak puluhan tahun.',
                'image' => 'restaurant3.jpg',
                'city' => 'Bandung',
                'rating' => 4.7,
                'category' => 'kuliner_lokal',
                'is_verified' => true,
            ],
            [
                'name' => 'Starbucks Dago',
                'description' => 'Coffee shop internasional dengan suasana nyaman. Cocok untuk meeting atau sekedar bersantai.',
                'image' => 'restaurant4.jpg',
                'city' => 'Bandung',
                'rating' => 4.2,
                'category' => 'cafe',
                'is_verified' => true,
            ],
            [
                'name' => 'Sate Hadori',
                'description' => 'Sate khas Bandung dengan bumbu kacang yang khas. Daging empuk dan bumbu meresap sempurna.',
                'image' => 'restaurant5.jpg',
                'city' => 'Bandung',
                'rating' => 4.6,
                'category' => 'kuliner_lokal',
                'is_verified' => false,
            ],
        ];

        foreach ($restaurants as $restaurant) {
            Restaurant::create($restaurant);
        }
    }
}
```

**Jalankan seeder:**
```bash
php artisan db:seed --class=RestaurantSeeder
```

---

## STEP 7: Test API

### 1. Jalankan Laravel
```bash
php artisan serve
```

### 2. Test di Browser/Postman

**Test API Root:**
```
GET http://localhost:8000/api
```

**Response:**
```json
{
  "status": "success",
  "message": "API BandungDinespot aktif!",
  "version": "1.0"
}
```

**Test Get All Restaurants:**
```
GET http://localhost:8000/api/restaurants
```

**Response:**
```json
{
  "status": "success",
  "message": "Data restoran berhasil diambil",
  "data": [
    {
      "id": 1,
      "name": "Warung Nasi Ampera",
      "description": "Restoran Sunda...",
      "image": "restaurant1.jpg",
      "city": "Bandung",
      "rating": 4.5,
      "category": "kuliner_lokal",
      "is_verified": true,
      "created_at": "2026-01-10T...",
      "updated_at": "2026-01-10T..."
    },
    ...
  ]
}
```

**Test Get Single Restaurant:**
```
GET http://localhost:8000/api/restaurants/1
```

---

## ✅ CHECKLIST LENGKAP

- [ ] Migration dibuat dan dijalankan
- [ ] Model Restaurant dibuat dengan fillable
- [ ] Controller dibuat dengan method index & show
- [ ] Routes API sudah didaftarkan
- [ ] CORS sudah dikonfigurasi
- [ ] Seeder dibuat dan dijalankan
- [ ] Data sample ada di database
- [ ] Test API di browser berhasil
- [ ] Response JSON sesuai format yang diharapkan

---

## 🐛 TROUBLESHOOTING

### Error: "Target class [RestaurantController] does not exist"
**Solusi:** Pastikan namespace di routes/api.php benar:
```php
use App\Http\Controllers\Api\RestaurantController;
```

### Error: "SQLSTATE[42S02]: Base table or view not found"
**Solusi:** Jalankan migration:
```bash
php artisan migrate
```

### Data kosong di API
**Solusi:** Jalankan seeder:
```bash
php artisan db:seed --class=RestaurantSeeder
```

### CORS Error dari Flutter
**Solusi:**
1. Pastikan config/cors.php sudah diupdate
2. Clear cache: `php artisan config:clear`
3. Restart Laravel: Ctrl+C, lalu `php artisan serve` lagi

---

## 📞 TESTING DENGAN FLUTTER

Setelah Laravel API siap:

1. **Update Flutter api_config.dart:**
   - Windows: `http://localhost:8000/api`
   - Android Emulator: `http://10.0.2.2:8000/api`
   - Android Real Device: `http://[IP-KOMPUTER]:8000/api`

2. **Run Flutter:**
   ```bash
   flutter run
   ```

3. **Lihat Log:**
   ```
   📱 RestaurantController dibuat
   🔄 Memuat data restoran dari Laravel...
   ✅ Berhasil load 5 restoran dari API
   ```

4. **Hasil:** Data restoran dari database Laravel muncul di aplikasi Flutter!

---

**Selamat! API Laravel sudah siap dan terhubung dengan Flutter! 🎉**
