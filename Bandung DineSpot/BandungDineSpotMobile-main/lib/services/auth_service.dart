import 'dart:convert';
import 'package:shared_preferences/shared_preferences.dart';
import '../config/api_config.dart';
import '../models/user_model.dart';
import 'api_service.dart';

// ============================================
// AUTH SERVICE
// ============================================
// Service untuk autentikasi dengan Laravel API
// Menerapkan model asynchronous dengan Future

class AuthService {
  final ApiService _apiService = ApiService();

  // ========== LOGIN ==========
  /// Login user dengan email dan password
  /// Return: AuthResult dengan status dan data user
  Future<AuthResult> login(String email, String password) async {
    try {
      final response = await _apiService.post(
        ApiConfig.login,
        body: {'email': email, 'password': password},
      );

      if (response.success && response.data != null) {
        // Simpan token
        final token = response.data['token'];
        await _apiService.setAuthToken(token);

        // Parse user data
        final userData = response.data['user'];
        final user = User.fromJson(userData);

        // Simpan user data ke SharedPreferences
        await _saveUserData(userData);

        return AuthResult(
          success: true,
          message: response.message,
          user: user,
          token: token,
        );
      }

      return AuthResult(
        success: false,
        message: response.message.isNotEmpty
            ? response.message
            : 'Login gagal. Periksa email dan password.',
      );
    } catch (e) {
      return AuthResult(success: false, message: 'Terjadi kesalahan: $e');
    }
  }

  // ========== REGISTER USER ==========
  /// Register user baru dengan role 'user'
  Future<AuthResult> registerUser({
    required String name,
    required String email,
    required String password,
    required String passwordConfirmation,
  }) async {
    try {
      final response = await _apiService.post(
        ApiConfig.registerUser,
        body: {
          'name': name,
          'email': email,
          'password': password,
          'password_confirmation': passwordConfirmation,
        },
      );

      if (response.success && response.data != null) {
        // Simpan token
        final token = response.data['token'];
        await _apiService.setAuthToken(token);

        // Parse user data
        final userData = response.data['user'];
        final user = User.fromJson(userData);

        // Simpan user data
        await _saveUserData(userData);

        return AuthResult(
          success: true,
          message: response.message,
          user: user,
          token: token,
        );
      }

      return AuthResult(
        success: false,
        message: response.message.isNotEmpty
            ? response.message
            : 'Registrasi gagal. Silakan coba lagi.',
      );
    } catch (e) {
      return AuthResult(success: false, message: 'Terjadi kesalahan: $e');
    }
  }

  // ========== REGISTER RESTORAN ==========
  /// Register restoran baru dengan role 'restoran'
  Future<AuthResult> registerRestoran({
    required String name,
    required String address,
    required String phone,
    required String email,
    required String password,
    required String passwordConfirmation,
  }) async {
    try {
      final response = await _apiService.post(
        ApiConfig.registerRestoran,
        body: {
          'name': name,
          'address': address,
          'phone': phone,
          'email': email,
          'password': password,
          'password_confirmation': passwordConfirmation,
        },
      );

      if (response.success && response.data != null) {
        // Simpan token
        final token = response.data['token'];
        await _apiService.setAuthToken(token);

        // Parse user data
        final userData = response.data['user'];
        final user = User.fromJson(userData);

        // Simpan user data
        await _saveUserData(userData);

        return AuthResult(
          success: true,
          message: response.message,
          user: user,
          token: token,
        );
      }

      return AuthResult(
        success: false,
        message: response.message.isNotEmpty
            ? response.message
            : 'Registrasi restoran gagal.',
      );
    } catch (e) {
      return AuthResult(success: false, message: 'Terjadi kesalahan: $e');
    }
  }

  // ========== LOGOUT ==========
  /// Logout user dan hapus token
  Future<AuthResult> logout() async {
    try {
      final response = await _apiService.post(ApiConfig.logout, withAuth: true);

      // Hapus token dan data user
      await _apiService.clearAuthToken();
      await _clearUserData();

      return AuthResult(
        success: true,
        message: response.message.isNotEmpty
            ? response.message
            : 'Logout berhasil',
      );
    } catch (e) {
      // Tetap hapus data lokal meski API error
      await _apiService.clearAuthToken();
      await _clearUserData();

      return AuthResult(success: true, message: 'Logout berhasil');
    }
  }

  // ========== GET CURRENT USER ==========
  /// Ambil data user yang sedang login
  Future<AuthResult> getCurrentUser() async {
    try {
      final response = await _apiService.get(ApiConfig.me, withAuth: true);

      if (response.success && response.data != null) {
        final user = User.fromJson(response.data);
        await _saveUserData(response.data);

        return AuthResult(success: true, message: 'Success', user: user);
      }

      return AuthResult(
        success: false,
        message: response.message.isNotEmpty
            ? response.message
            : 'Gagal mengambil data user',
      );
    } catch (e) {
      return AuthResult(success: false, message: 'Terjadi kesalahan: $e');
    }
  }

  // ========== FORGOT PASSWORD ==========
  /// Kirim email reset password
  Future<AuthResult> forgotPassword(String email) async {
    try {
      final response = await _apiService.post(
        '/forgot-password',
        body: {'email': email},
      );

      return AuthResult(
        success: response.success,
        message: response.message.isNotEmpty
            ? response.message
            : (response.success
                  ? 'Link reset password telah dikirim ke email'
                  : 'Gagal mengirim email'),
      );
    } catch (e) {
      return AuthResult(success: false, message: 'Terjadi kesalahan: $e');
    }
  }

  // ========== CHECK AUTH STATUS ==========
  /// Cek apakah user sudah login
  Future<bool> isLoggedIn() async {
    final token = await _apiService.getAuthToken();
    return token != null && token.isNotEmpty;
  }

  // ========== GET SAVED USER ==========
  /// Ambil data user yang tersimpan di local storage
  Future<User?> getSavedUser() async {
    try {
      final prefs = await SharedPreferences.getInstance();
      final userJson = prefs.getString('user_data');

      if (userJson != null) {
        final userData = jsonDecode(userJson);
        return User.fromJson(userData);
      }
      return null;
    } catch (e) {
      return null;
    }
  }

  // ========== HELPER METHODS ==========
  Future<void> _saveUserData(Map<String, dynamic> userData) async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString('user_data', jsonEncode(userData));
  }

  Future<void> _clearUserData() async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove('user_data');
  }
}

// ============================================
// AUTH RESULT CLASS
// ============================================
class AuthResult {
  final bool success;
  final String message;
  final User? user;
  final String? token;

  AuthResult({
    required this.success,
    required this.message,
    this.user,
    this.token,
  });
}
