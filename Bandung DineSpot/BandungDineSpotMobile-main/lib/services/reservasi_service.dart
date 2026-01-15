import '../config/api_config.dart';
import '../models/reservasi_model.dart';
import 'api_service.dart';

// ============================================
// RESERVASI SERVICE
// ============================================
// Service untuk mengelola reservasi dengan Laravel API
// Menerapkan model asynchronous dengan Future

class ReservasiService {
  final ApiService _apiService = ApiService();

  // ========== GET LIST RESERVASI ==========
  /// Ambil daftar reservasi user/restoran
  Future<ReservasiListResult> getReservasis() async {
    try {
      final response = await _apiService.get(
        ApiConfig.reservasis,
        withAuth: true,
      );

      if (response.success && response.data != null) {
        final List<dynamic> list = response.data is List ? response.data : [];
        final reservasis = list.map((e) => Reservasi.fromJson(e)).toList();

        return ReservasiListResult(
          success: true,
          message: 'Success',
          reservasis: reservasis,
        );
      }

      return ReservasiListResult(
        success: false,
        message: response.message.isNotEmpty
            ? response.message
            : 'Gagal mengambil data reservasi',
        reservasis: [],
      );
    } catch (e) {
      return ReservasiListResult(
        success: false,
        message: 'Terjadi kesalahan: $e',
        reservasis: [],
      );
    }
  }

  // ========== GET DETAIL RESERVASI ==========
  /// Ambil detail reservasi berdasarkan ID
  Future<ReservasiResult> getReservasiDetail(String id) async {
    try {
      final response = await _apiService.get(
        ApiConfig.reservasiDetail(id),
        withAuth: true,
      );

      if (response.success && response.data != null) {
        final reservasi = Reservasi.fromJson(response.data);

        return ReservasiResult(
          success: true,
          message: 'Success',
          reservasi: reservasi,
        );
      }

      return ReservasiResult(
        success: false,
        message: response.message.isNotEmpty
            ? response.message
            : 'Reservasi tidak ditemukan',
      );
    } catch (e) {
      return ReservasiResult(success: false, message: 'Terjadi kesalahan: $e');
    }
  }

  // ========== CREATE RESERVASI ==========
  /// Buat reservasi baru
  Future<ReservasiResult> createReservasi({
    required int restaurantId,
    required DateTime waktuReservasi,
    required int jumlahTamu,
    String? catatan,
  }) async {
    try {
      final response = await _apiService.post(
        ApiConfig.reservasis,
        body: {
          'restaurant_id': restaurantId,
          'waktu_reservasi': waktuReservasi.toIso8601String(),
          'jumlah_tamu': jumlahTamu,
          'catatan': catatan,
        },
        withAuth: true,
      );

      if (response.success && response.data != null) {
        final reservasi = Reservasi.fromJson(response.data);

        return ReservasiResult(
          success: true,
          message: response.message.isNotEmpty
              ? response.message
              : 'Reservasi berhasil dibuat',
          reservasi: reservasi,
        );
      }

      return ReservasiResult(
        success: false,
        message: response.message.isNotEmpty
            ? response.message
            : 'Gagal membuat reservasi',
      );
    } catch (e) {
      return ReservasiResult(success: false, message: 'Terjadi kesalahan: $e');
    }
  }

  // ========== APPROVE RESERVASI (RESTORAN) ==========
  /// Terima reservasi (untuk role restoran)
  Future<ReservasiResult> approveReservasi(String id) async {
    try {
      final response = await _apiService.post(
        ApiConfig.reservasiApprove(id),
        withAuth: true,
      );

      if (response.success && response.data != null) {
        final reservasi = Reservasi.fromJson(response.data);

        return ReservasiResult(
          success: true,
          message: response.message.isNotEmpty
              ? response.message
              : 'Reservasi diterima',
          reservasi: reservasi,
        );
      }

      return ReservasiResult(
        success: false,
        message: response.message.isNotEmpty
            ? response.message
            : 'Gagal menerima reservasi',
      );
    } catch (e) {
      return ReservasiResult(success: false, message: 'Terjadi kesalahan: $e');
    }
  }

  // ========== REJECT RESERVASI (RESTORAN) ==========
  /// Tolak reservasi (untuk role restoran)
  Future<ReservasiResult> rejectReservasi(String id) async {
    try {
      final response = await _apiService.post(
        ApiConfig.reservasiReject(id),
        withAuth: true,
      );

      if (response.success && response.data != null) {
        final reservasi = Reservasi.fromJson(response.data);

        return ReservasiResult(
          success: true,
          message: response.message.isNotEmpty
              ? response.message
              : 'Reservasi ditolak',
          reservasi: reservasi,
        );
      }

      return ReservasiResult(
        success: false,
        message: response.message.isNotEmpty
            ? response.message
            : 'Gagal menolak reservasi',
      );
    } catch (e) {
      return ReservasiResult(success: false, message: 'Terjadi kesalahan: $e');
    }
  }

  // ========== MARK DATANG (RESTORAN) ==========
  /// Tandai tamu sudah datang
  Future<ReservasiResult> markDatang(String id) async {
    try {
      final response = await _apiService.post(
        ApiConfig.reservasiDatang(id),
        withAuth: true,
      );

      if (response.success && response.data != null) {
        final reservasi = Reservasi.fromJson(response.data);

        return ReservasiResult(
          success: true,
          message: response.message.isNotEmpty
              ? response.message
              : 'Status kedatangan diperbarui',
          reservasi: reservasi,
        );
      }

      return ReservasiResult(
        success: false,
        message: response.message.isNotEmpty
            ? response.message
            : 'Gagal update status',
      );
    } catch (e) {
      return ReservasiResult(success: false, message: 'Terjadi kesalahan: $e');
    }
  }

  // ========== MARK TIDAK DATANG (RESTORAN) ==========
  /// Tandai tamu tidak datang
  Future<ReservasiResult> markTidakDatang(String id) async {
    try {
      final response = await _apiService.post(
        ApiConfig.reservasiTidakDatang(id),
        withAuth: true,
      );

      if (response.success && response.data != null) {
        final reservasi = Reservasi.fromJson(response.data);

        return ReservasiResult(
          success: true,
          message: response.message.isNotEmpty
              ? response.message
              : 'Tamu ditandai tidak datang',
          reservasi: reservasi,
        );
      }

      return ReservasiResult(
        success: false,
        message: response.message.isNotEmpty
            ? response.message
            : 'Gagal update status',
      );
    } catch (e) {
      return ReservasiResult(success: false, message: 'Terjadi kesalahan: $e');
    }
  }

  // ========== REQUEST RESCHEDULE ==========
  /// Request reschedule reservasi
  Future<ReservasiResult> requestReschedule({
    required String reservasiId,
    required DateTime waktuBaru,
    String? alasan,
  }) async {
    try {
      final response = await _apiService.post(
        ApiConfig.rescheduleStore(reservasiId),
        body: {'waktu_baru': waktuBaru.toIso8601String(), 'alasan': alasan},
        withAuth: true,
      );

      return ReservasiResult(
        success: response.success,
        message: response.message.isNotEmpty
            ? response.message
            : (response.success
                  ? 'Request reschedule berhasil'
                  : 'Gagal request reschedule'),
      );
    } catch (e) {
      return ReservasiResult(success: false, message: 'Terjadi kesalahan: $e');
    }
  }
}

// ============================================
// RESULT CLASSES
// ============================================

class ReservasiResult {
  final bool success;
  final String message;
  final Reservasi? reservasi;

  ReservasiResult({
    required this.success,
    required this.message,
    this.reservasi,
  });
}

class ReservasiListResult {
  final bool success;
  final String message;
  final List<Reservasi> reservasis;

  ReservasiListResult({
    required this.success,
    required this.message,
    required this.reservasis,
  });
}
