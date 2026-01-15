import 'package:flutter/material.dart';
import '../models/user_model.dart';
import '../services/auth_service.dart';

// ============================================
// CONTROLLER USER
// ============================================
// Controller mengelola logika bisnis dan state management
// Terintegrasi dengan Laravel RESTful API melalui AuthService
// Menerapkan model asynchronous dengan Future & async/await

class UserController extends ChangeNotifier {
  // ========== SERVICES ==========
  final AuthService _authService = AuthService();

  // ========== STATE / DATA ==========
  User? _currentUser; // Data user yang sedang login
  bool _isLoading = false; // Status loading
  String _errorMessage = ''; // Pesan error
  bool _isLoggedIn = false; // Status login

  // ========== GETTERS ==========
  User? get currentUser => _currentUser;
  bool get isLoading => _isLoading;
  String get errorMessage => _errorMessage;
  bool get isLoggedIn => _isLoggedIn;

  // Constructor - Cek status login saat init
  UserController() {
    _checkLoginStatus();
  }

  // ========== CHECK LOGIN STATUS ==========
  /// Cek apakah user sudah login (dari local storage)
  Future<void> _checkLoginStatus() async {
    _isLoggedIn = await _authService.isLoggedIn();
    if (_isLoggedIn) {
      _currentUser = await _authService.getSavedUser();
      notifyListeners();
    }
  }

  // ========== METHOD LOGIN ==========
  /// Login menggunakan Laravel API
  /// Return: true jika sukses, false jika gagal
  Future<bool> login(String email, String password) async {
    _isLoading = true;
    _errorMessage = '';
    notifyListeners();

    try {
      // Validasi input
      if (email.isEmpty || password.isEmpty) {
        _errorMessage = 'Email dan password harus diisi';
        _isLoading = false;
        notifyListeners();
        return false;
      }

      // Call API login
      final result = await _authService.login(email, password);

      if (result.success && result.user != null) {
        _currentUser = result.user;
        _isLoggedIn = true;
        _isLoading = false;
        notifyListeners();
        return true;
      } else {
        _errorMessage = result.message;
        _isLoading = false;
        notifyListeners();
        return false;
      }
    } catch (e) {
      _errorMessage = 'Terjadi kesalahan: $e';
      _isLoading = false;
      notifyListeners();
      return false;
    }
  }

  // ========== METHOD REGISTER ==========
  /// Register user baru menggunakan Laravel API
  Future<bool> register(
    String name,
    String email,
    String password, {
    String? passwordConfirmation,
  }) async {
    _isLoading = true;
    _errorMessage = '';
    notifyListeners();

    try {
      // Validasi input
      if (name.isEmpty || email.isEmpty || password.isEmpty) {
        _errorMessage = 'Semua field harus diisi';
        _isLoading = false;
        notifyListeners();
        return false;
      }

      if (password.length < 8) {
        _errorMessage = 'Password minimal 8 karakter';
        _isLoading = false;
        notifyListeners();
        return false;
      }

      // Call API register
      final result = await _authService.registerUser(
        name: name,
        email: email,
        password: password,
        passwordConfirmation: passwordConfirmation ?? password,
      );

      if (result.success && result.user != null) {
        _currentUser = result.user;
        _isLoggedIn = true;
        _isLoading = false;
        notifyListeners();
        return true;
      } else {
        _errorMessage = result.message;
        _isLoading = false;
        notifyListeners();
        return false;
      }
    } catch (e) {
      _errorMessage = 'Terjadi kesalahan: $e';
      _isLoading = false;
      notifyListeners();
      return false;
    }
  }

  // ========== METHOD LOGOUT ==========
  /// Logout dan hapus session
  Future<void> logout() async {
    _isLoading = true;
    notifyListeners();

    await _authService.logout();

    _currentUser = null;
    _isLoggedIn = false;
    _errorMessage = '';
    _isLoading = false;
    notifyListeners();
  }

  // ========== METHOD REFRESH USER ==========
  /// Refresh data user dari API
  Future<void> refreshUser() async {
    if (!_isLoggedIn) return;

    try {
      final result = await _authService.getCurrentUser();
      if (result.success && result.user != null) {
        _currentUser = result.user;
        notifyListeners();
      }
    } catch (e) {
      print('Error refreshing user: $e');
    }
  }

  // ========== METHOD UPDATE PROFILE ==========
  /// Update profil user (untuk implementasi selanjutnya)
  Future<bool> updateProfile({
    required String name,
    required String email,
    String? phone,
    String? photoPath,
  }) async {
    _isLoading = true;
    _errorMessage = '';
    notifyListeners();

    try {
      // Validasi input
      if (name.isEmpty || email.isEmpty) {
        _errorMessage = 'Nama dan email harus diisi';
        _isLoading = false;
        notifyListeners();
        return false;
      }

      // TODO: Implementasi API update profile
      // Untuk sementara, update local saja
      _currentUser = User(
        id: _currentUser?.id,
        name: name,
        email: email,
        role: _currentUser?.role ?? 'user',
        phone: phone ?? _currentUser?.phone,
        photoPath: photoPath ?? _currentUser?.photoPath,
      );

      _isLoading = false;
      notifyListeners();
      return true;
    } catch (e) {
      _errorMessage = 'Terjadi kesalahan: $e';
      _isLoading = false;
      notifyListeners();
      return false;
    }
  }

  // ========== CLEAR ERROR ==========
  void clearError() {
    _errorMessage = '';
    notifyListeners();
  }
}
