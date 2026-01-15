import 'package:dio/dio.dart';
import '../../../../core/constants/api.dart';
import '../../../../core/network/dio_client.dart';
import '../models/user_model.dart';

class AuthRepository {
  final Dio _dio = DioClient().dio;

  /// ✅ LOGIN: ambil token dengan aman (hindari null)
  Future<String> login({
    required String email,
    required String password,
  }) async {
    final response = await _dio.post(
      ApiConstants.login,
      data: {
        "email": email,
        "password": password,
      },
    );

    final data = response.data;

    String? token;

    if (data is Map) {
      // format umum JWT
      token = data["access_token"] ?? data["token"];

      // format jika dibungkus dalam data:{...}
      if (token == null && data["data"] is Map) {
        final d = data["data"];
        token = d["access_token"] ?? d["token"];
      }
    }

    if (token == null || token.isEmpty) {
      throw Exception("Token tidak ditemukan di response login.");
    }

    return token;
  }

  /// ✅ Register + role
  Future<void> register({
    required String name,
    required String email,
    required String password,
    required String role,
  }) async {
    await _dio.post(
      ApiConstants.register,
      data: {
        "name": name,
        "email": email,
        "password": password,
        "password_confirmation": password,
        "role": role,
      },
    );
  }

  /// ✅ /me untuk ambil user login
  Future<UserModel> me() async {
    final response = await _dio.get(ApiConstants.me);
    return UserModel.fromJson(response.data);
  }

  /// ✅ logout
  Future<void> logout() async {
    await _dio.post(ApiConstants.logout);
  }
}
