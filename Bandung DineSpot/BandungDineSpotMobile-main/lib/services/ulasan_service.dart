import '../config/api_config.dart';
import '../models/restaurant_model.dart';
import 'api_service.dart';

// ============================================
// ULASAN SERVICE
// ============================================
// Service untuk mengelola ulasan/review dengan Laravel API
// Menerapkan model asynchronous dengan Future

class UlasanService {
  final ApiService _apiService = ApiService();

  // ========== GET ULASAN RESTORAN (PUBLIC) ==========
  /// Ambil ulasan dari restoran tertentu
  /// Endpoint: GET /api/v1/restaurants/{id}/ulasans
  Future<UlasanListResult> getRestaurantUlasans(int restaurantId) async {
    try {
      final response = await _apiService.get(
        ApiConfig.restaurantUlasans(restaurantId.toString()),
      );

      if (response.success && response.data != null) {
        final List<dynamic> list = response.data is List ? response.data : [];
        final ulasans = list.map((e) => Ulasan.fromJson(e)).toList();

        return UlasanListResult(
          success: true,
          message: 'Success',
          ulasans: ulasans,
        );
      }

      return UlasanListResult(
        success: false,
        message: response.message.isNotEmpty
            ? response.message
            : 'Gagal mengambil ulasan',
        ulasans: [],
      );
    } catch (e) {
      return UlasanListResult(
        success: false,
        message: 'Terjadi kesalahan: $e',
        ulasans: [],
      );
    }
  }

  // ========== CREATE ULASAN (USER) ==========
  /// Buat ulasan baru untuk restoran
  /// Endpoint: POST /api/v1/ulasans
  Future<UlasanResult> createUlasan({
    required int restaurantId,
    required int rating,
    required String komentar,
  }) async {
    try {
      final response = await _apiService.post(
        ApiConfig.ulasans,
        body: {
          'restaurant_id': restaurantId,
          'rating': rating,
          'komentar': komentar,
        },
        withAuth: true,
      );

      if (response.success && response.data != null) {
        final ulasan = Ulasan.fromJson(response.data);

        return UlasanResult(
          success: true,
          message: response.message.isNotEmpty
              ? response.message
              : 'Ulasan berhasil dikirim',
          ulasan: ulasan,
        );
      }

      return UlasanResult(
        success: false,
        message: response.message.isNotEmpty
            ? response.message
            : 'Gagal mengirim ulasan',
      );
    } catch (e) {
      return UlasanResult(success: false, message: 'Terjadi kesalahan: $e');
    }
  }

  // ========== GET MY RESTAURANT ULASANS (RESTORAN) ==========
  /// Ambil ulasan restoran milik user (role restoran)
  /// Endpoint: GET /api/v1/my-restaurant/ulasans
  Future<UlasanListResult> getMyRestaurantUlasans() async {
    try {
      final response = await _apiService.get(
        ApiConfig.myRestaurantUlasans,
        withAuth: true,
      );

      if (response.success && response.data != null) {
        final List<dynamic> list = response.data is List ? response.data : [];
        final ulasans = list.map((e) => Ulasan.fromJson(e)).toList();

        return UlasanListResult(
          success: true,
          message: 'Success',
          ulasans: ulasans,
        );
      }

      return UlasanListResult(
        success: false,
        message: response.message.isNotEmpty
            ? response.message
            : 'Gagal mengambil ulasan',
        ulasans: [],
      );
    } catch (e) {
      return UlasanListResult(
        success: false,
        message: 'Terjadi kesalahan: $e',
        ulasans: [],
      );
    }
  }

  // ========== BALAS ULASAN (RESTORAN) ==========
  /// Balas ulasan dari pelanggan
  /// Endpoint: POST /api/v1/ulasans/{id}/balas
  Future<UlasanResult> balasUlasan({
    required int ulasanId,
    required String balasan,
  }) async {
    try {
      final response = await _apiService.post(
        ApiConfig.ulasanBalas(ulasanId.toString()),
        body: {'balasan': balasan},
        withAuth: true,
      );

      return UlasanResult(
        success: response.success,
        message: response.message.isNotEmpty
            ? response.message
            : (response.success
                  ? 'Balasan berhasil dikirim'
                  : 'Gagal mengirim balasan'),
      );
    } catch (e) {
      return UlasanResult(success: false, message: 'Terjadi kesalahan: $e');
    }
  }

  // ========== DELETE ULASAN (ADMIN) ==========
  /// Hapus ulasan (hanya admin)
  /// Endpoint: DELETE /api/v1/ulasans/{id}
  Future<UlasanResult> deleteUlasan(int ulasanId) async {
    try {
      final response = await _apiService.delete(
        ApiConfig.ulasanDelete(ulasanId.toString()),
        withAuth: true,
      );

      return UlasanResult(
        success: response.success,
        message: response.message.isNotEmpty
            ? response.message
            : (response.success
                  ? 'Ulasan berhasil dihapus'
                  : 'Gagal menghapus ulasan'),
      );
    } catch (e) {
      return UlasanResult(success: false, message: 'Terjadi kesalahan: $e');
    }
  }
}

// ============================================
// RESULT CLASSES
// ============================================

class UlasanResult {
  final bool success;
  final String message;
  final Ulasan? ulasan;

  UlasanResult({required this.success, required this.message, this.ulasan});
}

class UlasanListResult {
  final bool success;
  final String message;
  final List<Ulasan> ulasans;

  UlasanListResult({
    required this.success,
    required this.message,
    required this.ulasans,
  });
}
