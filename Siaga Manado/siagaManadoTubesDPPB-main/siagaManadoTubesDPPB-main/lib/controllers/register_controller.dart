import 'package:flutter/material.dart';
import '../services/authService.dart'; 

class RegisterController {
  final AuthService _authService = AuthService();

  Future<Map<String, dynamic>> register({
    required String name,
    required String email,
    required String password,
    required String confirmPassword,
  }) async {

    if (name.isEmpty || email.isEmpty || password.isEmpty || confirmPassword.isEmpty) {
      return {'success': false, 'message': 'Semua kolom wajib diisi!'};
    }

    if (password != confirmPassword) {
      return {'success': false, 'message': 'Password konfirmasi tidak cocok!'};
    }

    if (password.length < 8) {
      return {'success': false, 'message': 'Password minimal 8 karakter.'};
    }

    bool success = await _authService.register(name, email, password);

    if (success) {
      return {'success': true, 'message': 'Akun berhasil dibuat! Silahkan Login.'};
    } else {
      return {'success': false, 'message': 'Gagal Daftar. Email mungkin sudah dipakai.'};
    }
  }
}