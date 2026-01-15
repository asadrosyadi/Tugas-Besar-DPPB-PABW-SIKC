import 'package:dio/dio.dart';
import '../constants/api.dart';
import 'interceptors.dart';

class DioClient {
  late final Dio dio;

  DioClient() {
    dio = Dio(
      BaseOptions(
        baseUrl: ApiConstants.baseUrl,
        connectTimeout: const Duration(seconds: 30),
        receiveTimeout: const Duration(seconds: 30),
        sendTimeout: const Duration(seconds: 30),
        headers: {
          "Accept": "application/json",
        },
      ),
    );

    // ✅ interceptor token dll tetap kepake
    dio.interceptors.add(AuthInterceptor());
  }
}
