import 'package:dio/dio.dart';
import 'package:shared_preferences/shared_preferences.dart';

import '../constants/storage_keys.dart';

class AuthInterceptor extends Interceptor {
  @override
  void onRequest(RequestOptions options, RequestInterceptorHandler handler) async {
    try {
      final prefs = await SharedPreferences.getInstance();

      // ✅ ambil token sesuai StorageKeys.token
      final token = prefs.getString(StorageKeys.token);

      if (token != null && token.isNotEmpty) {
        options.headers["Authorization"] = "Bearer $token";
      }

      handler.next(options);
    } catch (_) {
      handler.next(options);
    }
  }
}
