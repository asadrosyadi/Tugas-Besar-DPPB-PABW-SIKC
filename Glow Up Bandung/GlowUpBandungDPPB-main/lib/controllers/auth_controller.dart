import 'dart:convert';
import 'package:shared_preferences/shared_preferences.dart';
// import 'package:http/http.dart' as http; 
import '../config.dart';

class AuthController {

  Future<bool> login(String email, String password) async {
    try {
      await Future.delayed(const Duration(seconds: 2));

      if (email.isNotEmpty && password.isNotEmpty) {
        final prefs = await SharedPreferences.getInstance();

        await prefs.setString('token', 'token_dummy_buat_presentasi'); 
        await prefs.setString('user_name', 'Nafsul Izzaty'); 
        await prefs.setString('user_email', email); 

        return true; 
      } else {
        return false;
      }
    } catch (e) {
      print("Error Login: $e");
      return false;
    }
  }

  Future<String?> register(String name, String email, String password) async {
    try {
      await Future.delayed(const Duration(seconds: 2));
      return null; 
    } catch (e) {
      return "Error Dummy: $e";
    }
  }

  Future<void> logout() async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.clear();
  }
}