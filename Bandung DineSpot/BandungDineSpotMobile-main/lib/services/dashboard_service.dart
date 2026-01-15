import '../config/api_config.dart';
import 'api_service.dart';

// ============================================
// DASHBOARD SERVICE
// ============================================
// Service untuk mengelola dashboard dengan Laravel API
// Menerapkan model asynchronous dengan Future

class DashboardService {
  final ApiService _apiService = ApiService();

  // ========== USER DASHBOARD ==========
  /// Ambil data dashboard untuk user
  /// Endpoint: GET /api/v1/dashboard/user
  Future<DashboardResult> getUserDashboard() async {
    try {
      final response = await _apiService.get(
        ApiConfig.dashboardUser,
        withAuth: true,
      );

      if (response.success && response.data != null) {
        return DashboardResult(
          success: true,
          message: 'Success',
          data: response.data,
        );
      }

      return DashboardResult(
        success: false,
        message: response.message.isNotEmpty
            ? response.message
            : 'Gagal mengambil data dashboard',
      );
    } catch (e) {
      return DashboardResult(success: false, message: 'Terjadi kesalahan: $e');
    }
  }

  // ========== RESTORAN DASHBOARD ==========
  /// Ambil data dashboard untuk restoran
  /// Endpoint: GET /api/v1/dashboard/restoran
  Future<DashboardResult> getRestoranDashboard() async {
    try {
      final response = await _apiService.get(
        ApiConfig.dashboardRestoran,
        withAuth: true,
      );

      if (response.success && response.data != null) {
        return DashboardResult(
          success: true,
          message: 'Success',
          data: response.data,
        );
      }

      return DashboardResult(
        success: false,
        message: response.message.isNotEmpty
            ? response.message
            : 'Gagal mengambil data dashboard',
      );
    } catch (e) {
      return DashboardResult(success: false, message: 'Terjadi kesalahan: $e');
    }
  }

  // ========== ADMIN DASHBOARD ==========
  /// Ambil data dashboard untuk admin
  /// Endpoint: GET /api/v1/dashboard/admin
  Future<DashboardResult> getAdminDashboard() async {
    try {
      final response = await _apiService.get(
        ApiConfig.dashboardAdmin,
        withAuth: true,
      );

      if (response.success && response.data != null) {
        return DashboardResult(
          success: true,
          message: 'Success',
          data: response.data,
        );
      }

      return DashboardResult(
        success: false,
        message: response.message.isNotEmpty
            ? response.message
            : 'Gagal mengambil data dashboard',
      );
    } catch (e) {
      return DashboardResult(success: false, message: 'Terjadi kesalahan: $e');
    }
  }

  // ========== LAPORAN KEUANGAN (RESTORAN) ==========
  /// Ambil laporan keuangan restoran
  /// Endpoint: GET /api/v1/laporan-keuangan
  Future<DashboardResult> getLaporanKeuangan() async {
    try {
      final response = await _apiService.get(
        ApiConfig.laporanKeuangan,
        withAuth: true,
      );

      if (response.success && response.data != null) {
        return DashboardResult(
          success: true,
          message: 'Success',
          data: response.data,
        );
      }

      return DashboardResult(
        success: false,
        message: response.message.isNotEmpty
            ? response.message
            : 'Gagal mengambil laporan keuangan',
      );
    } catch (e) {
      return DashboardResult(success: false, message: 'Terjadi kesalahan: $e');
    }
  }
}

// ============================================
// RESULT CLASS
// ============================================

class DashboardResult {
  final bool success;
  final String message;
  final Map<String, dynamic>? data;

  DashboardResult({required this.success, required this.message, this.data});

  // Helper getters untuk user dashboard
  Map<String, dynamic>? get user => data?['user'];
  Map<String, dynamic>? get stats => data?['stats'];
  List<dynamic>? get reservasis => data?['reservasis'];

  // Helper getters untuk restoran dashboard
  Map<String, dynamic>? get restaurant => data?['restaurant'];
}
