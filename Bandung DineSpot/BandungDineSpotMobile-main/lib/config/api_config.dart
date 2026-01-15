class ApiConfig {
  // ============================================
  // PILIH URL SESUAI PLATFORM ANDA
  // ============================================
  // PENTING: Aktifkan (uncomment) HANYA 1 baris baseUrl sesuai kebutuhan!

  // OPTION 1: Windows/Web Testing
  // static const String baseUrl = 'http://localhost:8000/api/v1';

  // OPTION 2: Android Emulator (AVD)
  // static const String baseUrl = 'http://10.0.2.2:8000/api/v1';

  // OPTION 3: Android Real Device (IP Laptop: 192.168.1.12)
  // static const String baseUrl = 'http://10.210.172.34:8000/api/v1';

  // OPTION 4: Production Server (saat sudah deploy)
  static const String baseUrl =
      'https://triptix.sisteminformasikotacerdas.id/api/v1';

  // ============================================
  // ENDPOINT API - ROUTE LARAVEL (sesuai routes/api.php)
  // ============================================
  // Semua endpoint sudah disesuaikan dengan Laravel RESTful API

  // ===== AUTHENTICATION ENDPOINTS =====
  /// POST: Login user
  /// Laravel Route: Route::post('/login', [AuthController::class, 'login']);
  static const String login = '/login';

  /// POST: Register user baru (role: user)
  /// Laravel Route: Route::post('/register/user', [AuthController::class, 'registerUser']);
  static const String registerUser = '/register/user';

  /// POST: Register restoran (role: restoran)
  /// Laravel Route: Route::post('/register/restoran', [AuthController::class, 'registerRestoran']);
  static const String registerRestoran = '/register/restoran';

  /// POST: Logout user (Requires Auth)
  /// Laravel Route: Route::post('/logout', [AuthController::class, 'logout']);
  static const String logout = '/logout';

  /// GET: Get current user data (Requires Auth)
  /// Laravel Route: Route::get('/me', [AuthController::class, 'me']);
  static const String me = '/me';

  // ===== RESTAURANT ENDPOINTS =====
  /// GET: Ambil semua data restoran (Public)
  /// Laravel Route: Route::get('/restaurants', [RestaurantController::class, 'index']);
  /// Query Params: ?q=search&per_page=10
  static const String restaurants = '/restaurants';

  /// GET: Ambil detail 1 restoran berdasarkan ID (Public)
  /// Laravel Route: Route::get('/restaurants/{id}', [RestaurantController::class, 'show']);
  static const String restaurantDetail = '/restaurants';

  /// GET: Ambil ulasan restoran (Public)
  /// Laravel Route: Route::get('/restaurants/{id}/ulasans', [UlasanController::class, 'index']);
  static String restaurantUlasans(String id) => '/restaurants/$id/ulasans';

  /// GET: Ambil restoran milik user restoran (Requires Auth)
  /// Laravel Route: Route::get('/my-restaurant', [RestaurantController::class, 'myRestaurant']);
  static const String myRestaurant = '/my-restaurant';

  // ===== DASHBOARD ENDPOINTS (Requires Auth) =====
  /// GET: Dashboard user
  static const String dashboardUser = '/dashboard/user';

  /// GET: Dashboard restoran
  static const String dashboardRestoran = '/dashboard/restoran';

  /// GET: Dashboard admin
  static const String dashboardAdmin = '/dashboard/admin';

  // ===== RESERVASI ENDPOINTS (Requires Auth) =====
  /// GET: List reservasi user/restoran
  /// POST: Buat reservasi baru
  static const String reservasis = '/reservasis';

  /// GET: Detail reservasi
  static String reservasiDetail(String id) => '/reservasis/$id';

  /// POST: Approve reservasi (Restoran)
  static String reservasiApprove(String id) => '/reservasis/$id/approve';

  /// POST: Reject reservasi (Restoran)
  static String reservasiReject(String id) => '/reservasis/$id/reject';

  /// POST: Mark datang (Restoran)
  static String reservasiDatang(String id) => '/reservasis/$id/datang';

  /// POST: Mark tidak datang (Restoran)
  static String reservasiTidakDatang(String id) =>
      '/reservasis/$id/tidak-datang';

  // ===== PEMBAYARAN ENDPOINTS (Requires Auth) =====
  /// POST: Buat pembayaran untuk reservasi
  static String pembayaranStore(String reservasiId) =>
      '/reservasis/$reservasiId/pembayaran';

  /// POST: Refund pembayaran
  static String pembayaranRefund(String id) => '/pembayarans/$id/refund';

  // ===== ULASAN ENDPOINTS =====
  /// POST: Buat ulasan baru (Requires Auth)
  static const String ulasans = '/ulasans';

  /// GET: Ulasan restoran milik user restoran (Requires Auth)
  static const String myRestaurantUlasans = '/my-restaurant/ulasans';

  /// POST: Balas ulasan (Restoran)
  static String ulasanBalas(String id) => '/ulasans/$id/balas';

  /// DELETE: Hapus ulasan (Admin)
  static String ulasanDelete(String id) => '/ulasans/$id';

  // ===== RESCHEDULE ENDPOINTS (Requires Auth) =====
  /// GET: List reschedule requests
  static const String reschedules = '/reschedules';

  /// POST: Request reschedule
  static String rescheduleStore(String reservasiId) =>
      '/reservasis/$reservasiId/reschedule';

  /// POST: Approve reschedule
  static String rescheduleApprove(String id) => '/reschedules/$id/approve';

  /// POST: Reject reschedule
  static String rescheduleReject(String id) => '/reschedules/$id/reject';

  // ===== ADMIN ENDPOINTS (Requires Auth) =====
  /// GET: List semua restoran (Admin)
  static const String adminRestaurants = '/admin/restaurants';

  /// POST: Verifikasi restoran (Admin)
  static String adminVerifyRestaurant(String id) =>
      '/admin/restaurants/$id/verify';

  /// DELETE: Hapus restoran (Admin)
  static String adminDeleteRestaurant(String id) => '/admin/restaurants/$id';

  /// GET: Laporan keuangan (Restoran)
  static const String laporanKeuangan = '/laporan-keuangan';

  // ============================================
  // HELPER METHODS (Method Pembantu)
  // ============================================

  /// Method untuk mendapatkan full URL dari endpoint
  /// Contoh: getUrl('/restaurants') → 'http://10.0.2.2:8000/api/v1/restaurants'
  ///
  /// Parameter:
  ///   endpoint = path API (contoh: '/restaurants', '/login')
  /// Return:
  ///   String = Full URL lengkap
  static String getUrl(String endpoint) {
    return '$baseUrl$endpoint';
  }

  /// Method untuk mendapatkan base URL tanpa /api/v1 (untuk storage)
  static String get storageBaseUrl {
    return baseUrl.replaceAll('/api/v1', '');
  }

  /// Method untuk mendapatkan URL gambar restoran dari Laravel storage
  /// Laravel menyimpan gambar di: storage/app/public/restaurants/
  ///
  /// Parameter:
  ///   imagePath = path gambar (contoh: 'restaurants/restaurant1.jpg')
  /// Return:
  ///   String = Full URL gambar
  ///
  /// CATATAN: Pastikan sudah run command ini di Laravel:
  /// php artisan storage:link
  static String getImageUrl(String? imagePath) {
    if (imagePath == null || imagePath.isEmpty) {
      return '$storageBaseUrl/images/default-restaurant.jpg';
    }
    // Jika sudah full URL, return langsung
    if (imagePath.startsWith('http')) {
      return imagePath;
    }
    return '$storageBaseUrl/storage/$imagePath';
  }

  // ============================================
  // CARA TESTING API
  // ============================================
  ///
  /// TEST 1: Cek Laravel berjalan
  /// ────────────────────────────
  /// Buka browser, akses: http://localhost:8000
  /// Jika muncul halaman Laravel, berarti server running
  ///
  /// TEST 2: Cek API Endpoint
  /// ────────────────────────
  /// Buka browser/Postman, akses: http://localhost:8000/api/v1/restaurants
  /// Harus return JSON data restoran
  ///
  /// TEST 3: Test dari Flutter
  /// ─────────────────────────
  /// Di RestaurantController, uncomment fetchRestaurants()
  /// Run app → data restoran akan muncul di HomeScreen
  ///
  /// TROUBLESHOOTING:
  /// • "Failed host lookup" → Laravel belum running atau URL salah
  /// • "Connection refused" → Firewall blocking atau port salah
  /// • "404 Not Found" → Route Laravel belum dibuat
  /// • "500 Internal Server Error" → Error di Laravel (cek log)
}
