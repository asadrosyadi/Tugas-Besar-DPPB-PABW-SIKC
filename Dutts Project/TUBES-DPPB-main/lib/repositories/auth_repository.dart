import 'package:dio/dio.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../models/user_model.dart';
import '../services/network_service.dart';

class AuthRepository {
  final NetworkService _networkService = NetworkService();

  Future<User?> register({
    required String name,
    required String email,
    required String password,
    required String passwordConfirmation,
  }) async {
    try {
      final response = await _networkService.dio.post('/register', data: {
        'name': name,
        'email': email,
        'password': password,
        'password_confirmation': passwordConfirmation,
      });

      if (response.statusCode == 201 && response.data['status'] == true) {
        // Save token
        String token = response.data['token'];
        SharedPreferences prefs = await SharedPreferences.getInstance();
        await prefs.setString('auth_token', token);
        
        return User.fromJson(response.data['user']);
      }
    } catch (e) {
      if (e is DioException) {
         print("Register error: ${e.response?.data}");
      }
      rethrow;
    }
    return null;
  }

  Future<User?> login(String email, String password) async {
    try {
      final response = await _networkService.dio.post('/login', data: {
        'email': email,
        'password': password,
      });

      if (response.statusCode == 200 && response.data['status'] == true) {
        // Save token
        String token = response.data['token'];
        SharedPreferences prefs = await SharedPreferences.getInstance();
        await prefs.setString('auth_token', token);

        return User.fromJson(response.data['user']);
      }
    } catch (e) {
       if (e is DioException) {
         print("Login error: ${e.response?.data}");
      }
      rethrow;
    }
    return null;
  }

  Future<bool> logout() async {
    try {
      final response = await _networkService.dio.post('/logout');

      if (response.statusCode == 200 && response.data['status'] == true) {
        SharedPreferences prefs = await SharedPreferences.getInstance();
        await prefs.remove('auth_token');
        return true;
      }
    } catch (e) {
      rethrow;
    }
    return false;
  }
}
