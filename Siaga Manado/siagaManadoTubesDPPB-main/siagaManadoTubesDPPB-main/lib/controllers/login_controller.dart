import 'package:flutter/material.dart';
import '../services/authService.dart'; 

class LoginController {
  final AuthService _authService = AuthService();

  Future<bool> login(String email, String password) async {
    if (email.isEmpty || password.isEmpty) {
      return false; 
    }

    return await _authService.login(email, password);
  }
}