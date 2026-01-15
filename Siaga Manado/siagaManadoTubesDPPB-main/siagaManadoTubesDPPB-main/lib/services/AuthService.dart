import 'dart:convert';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';
import '../config.dart';

class AuthService {
  final String baseUrl = Config.baseUrl;

  Future<bool> login(String email, String password) async {
    try {
      final response = await http.post(
        Uri.parse('$baseUrl/login'),
        body: {'email': email, 'password': password},
        headers: {'Accept': 'application/json'},
      );

      if (response.statusCode == 200) {
        final data = json.decode(response.body);

        String token = data['token'] ?? data['access_token'];

        String namaUser = "Sobat Siaga";
        String emailUser = "email@tidak.ada"; 

        if (data.containsKey('user')) {
          namaUser = data['user']['name'];
          emailUser = data['user']['email']; 
        }

        final prefs = await SharedPreferences.getInstance();
        await prefs.setString('auth_token', token);
        await prefs.setString('user_name', namaUser);
        await prefs.setString('user_email', emailUser); 

        return true;
      } else {
        return false;
      }
    } catch (e) {
      print("Error Login: $e");
      return false;
    }
  }

  Future<bool> register(String name, String email, String password) async {
    try {
      final response = await http.post(
        Uri.parse('$baseUrl/register'),
        body: {
          'name': name,
          'email': email,
          'password': password,
          'password_confirmation': password, 
        },
        headers: {'Accept': 'application/json'},
      );

      print("Status Register: ${response.statusCode}");
      print("Response Register: ${response.body}");

      if (response.statusCode == 200 || response.statusCode == 201) {
        return true;
      } else {
        return false;
      }
    } catch (e) {
      print("Error Register: $e");
      return false;
    }
  }

  Future<bool> logout() async {
    try {
      String? token = await getToken();
      await http.post(
        Uri.parse('$baseUrl/logout'),
        headers: {
          'Authorization': 'Bearer $token',
          'Accept': 'application/json'
        },
      );

      final prefs = await SharedPreferences.getInstance();
      await prefs.remove('auth_token');
      return true;
    } catch (e) {
      return false;
    }
  }

  Future<void> _saveToken(String token) async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString('auth_token', token);
  }

  Future<String?> getToken() async {
    final prefs = await SharedPreferences.getInstance();
    return prefs.getString('auth_token');
  }
}