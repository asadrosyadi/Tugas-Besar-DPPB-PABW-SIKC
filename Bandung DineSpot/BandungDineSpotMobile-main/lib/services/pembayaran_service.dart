import '../config/api_config.dart';
import '../models/reservasi_model.dart';
import 'api_service.dart';

// ============================================
// PEMBAYARAN SERVICE
// ============================================
// Service untuk mengelola pembayaran dengan Laravel API
// Menerapkan model asynchronous dengan Future

class PembayaranService {
  final ApiService _apiService = ApiService();

  // ========== CREATE PEMBAYARAN ==========
  /// Buat pembayaran baru untuk reservasi
  /// Endpoint: POST /api/v1/reservasis/{reservasi_id}/pembayaran
  /// Content-Type: multipart/form-data (karena ada file upload)
  Future<PembayaranResult> createPembayaran({
    required String reservasiId,
    required String namaPengirim,
    required String bankPengirim,
    required double jumlah,
    String? buktiFilePath, // Path file bukti transfer
  }) async {
    try {
      Map<String, String> fields = {
        'nama_pengirim': namaPengirim,
        'bank_pengirim': bankPengirim,
        'jumlah': jumlah.toString(),
      };

      Map<String, String>? files;
      if (buktiFilePath != null) {
        files = {'bukti': buktiFilePath};
      }

      final response = await _apiService.postMultipart(
        ApiConfig.pembayaranStore(reservasiId),
        fields: fields,
        files: files,
        withAuth: true,
      );

      if (response.success && response.data != null) {
        final pembayaran = Pembayaran.fromJson(response.data);

        return PembayaranResult(
          success: true,
          message: response.message.isNotEmpty
              ? response.message
              : 'Pembayaran berhasil dikirim',
          pembayaran: pembayaran,
        );
      }

      return PembayaranResult(
        success: false,
        message: response.message.isNotEmpty
            ? response.message
            : 'Gagal mengirim pembayaran',
      );
    } catch (e) {
      return PembayaranResult(success: false, message: 'Terjadi kesalahan: $e');
    }
  }

  // ========== REFUND PEMBAYARAN ==========
  /// Refund pembayaran (untuk role restoran)
  /// Endpoint: POST /api/v1/pembayarans/{id}/refund
  Future<PembayaranResult> refundPembayaran(String pembayaranId) async {
    try {
      final response = await _apiService.post(
        ApiConfig.pembayaranRefund(pembayaranId),
        withAuth: true,
      );

      if (response.success && response.data != null) {
        final pembayaran = Pembayaran.fromJson(response.data);

        return PembayaranResult(
          success: true,
          message: response.message.isNotEmpty
              ? response.message
              : 'Refund berhasil',
          pembayaran: pembayaran,
        );
      }

      return PembayaranResult(
        success: false,
        message: response.message.isNotEmpty
            ? response.message
            : 'Gagal melakukan refund',
      );
    } catch (e) {
      return PembayaranResult(success: false, message: 'Terjadi kesalahan: $e');
    }
  }
}

// ============================================
// RESULT CLASS
// ============================================

class PembayaranResult {
  final bool success;
  final String message;
  final Pembayaran? pembayaran;

  PembayaranResult({
    required this.success,
    required this.message,
    this.pembayaran,
  });
}
