import 'package:dio/dio.dart';
import 'package:flutter/material.dart';
import 'package:shared_preferences/shared_preferences.dart';

import '../../../core/constants/storage_keys.dart';
import '../data/models/user_model.dart';
import '../data/repositories/auth_repository.dart';

class AuthProvider extends ChangeNotifier {
  final AuthRepository _repo = AuthRepository();

  bool isLoading = false;
  String? errorMessage;
  UserModel? user;

  // ✅ helper loading
  void _setLoading(bool value) {
    isLoading = value;
    notifyListeners();
  }

  // ✅ helper ambil pesan error dari Laravel (message + errors)
  String _extractError(dynamic e) {
    if (e is DioException) {
      final data = e.response?.data;

      // Laravel umum: { message: "...", errors: {field:[...]}}
      if (data is Map) {
        if (data["message"] != null) return data["message"].toString();

        if (data["errors"] is Map) {
          final errors = data["errors"] as Map;
          for (final key in errors.keys) {
            final val = errors[key];
            if (val is List && val.isNotEmpty) {
              return val.first.toString();
            }
          }
        }
      }

      return e.message ?? "Terjadi kesalahan jaringan.";
    }

    return e.toString().replaceAll("Exception: ", "");
  }

  // ✅ cek token ada atau tidak (buat SplashPage)
  Future<bool> hasToken() async {
    final prefs = await SharedPreferences.getInstance();
    final token = prefs.getString(StorageKeys.token);
    return token != null && token.isNotEmpty;
  }

  // ✅ ambil user dari /me
  Future<void> loadUser() async {
    try {
      user = await _repo.me();
      notifyListeners();
    } catch (_) {}
  }

  // ✅ LOGIN
  Future<bool> login(String email, String password) async {
    try {
      _setLoading(true);
      errorMessage = null;

      final token = await _repo.login(email: email, password: password);

      final prefs = await SharedPreferences.getInstance();
      await prefs.setString(StorageKeys.token, token);

      // ambil user
      user = await _repo.me();

      // simpan role (optional)
      await prefs.setString(StorageKeys.role, user?.role ?? "");

      _setLoading(false);
      return true;
    } catch (e) {
      _setLoading(false);
      errorMessage = _extractError(e);
      return false;
    }
  }

  // ✅ REGISTER dengan role (default mahasiswa)
  Future<bool> register(
    String name,
    String email,
    String password, {
    String role = "mahasiswa",
  }) async {
    try {
      _setLoading(true);
      errorMessage = null;

      await _repo.register(
        name: name,
        email: email,
        password: password,
        role: role,
      );

      _setLoading(false);
      return true;
    } catch (e) {
      _setLoading(false);
      errorMessage = _extractError(e);
      return false;
    }
  }

  // ✅ LOGOUT
  Future<void> logout() async {
    try {
      await _repo.logout();
    } catch (_) {}

    final prefs = await SharedPreferences.getInstance();
    await prefs.remove(StorageKeys.token);
    await prefs.remove(StorageKeys.role);

    user = null;
    notifyListeners();
  }
}
