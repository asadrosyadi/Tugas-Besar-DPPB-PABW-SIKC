import 'dart:convert';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';
import '../config/api_config.dart';

// ============================================
// API SERVICE - BASE CLASS
// ============================================
// Service dasar untuk komunikasi dengan Laravel RESTful API
// Menerapkan pola Asynchronous dengan Future & async/await

class ApiService {
  // ========== SINGLETON PATTERN ==========
  static final ApiService _instance = ApiService._internal();
  factory ApiService() => _instance;
  ApiService._internal();

  // ========== TOKEN MANAGEMENT ==========
  String? _authToken;

  /// Get auth token dari memory atau SharedPreferences
  Future<String?> getAuthToken() async {
    if (_authToken != null) return _authToken;

    final prefs = await SharedPreferences.getInstance();
    _authToken = prefs.getString('auth_token');
    return _authToken;
  }

  /// Set auth token ke memory dan SharedPreferences
  Future<void> setAuthToken(String? token) async {
    _authToken = token;
    final prefs = await SharedPreferences.getInstance();
    if (token != null) {
      await prefs.setString('auth_token', token);
    } else {
      await prefs.remove('auth_token');
    }
  }

  /// Clear auth token (logout)
  Future<void> clearAuthToken() async {
    _authToken = null;
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove('auth_token');
    await prefs.remove('user_data');
  }

  // ========== HTTP HEADERS ==========
  /// Generate headers untuk request
  Future<Map<String, String>> _getHeaders({bool withAuth = false}) async {
    Map<String, String> headers = {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
    };

    if (withAuth) {
      final token = await getAuthToken();
      if (token != null) {
        headers['Authorization'] = 'Bearer $token';
      }
    }

    return headers;
  }

  // ========== HTTP METHODS ==========

  /// GET Request
  /// [endpoint] - API endpoint (contoh: '/restaurants')
  /// [withAuth] - Apakah perlu authorization header
  /// [queryParams] - Query parameters (contoh: {'q': 'search', 'per_page': '10'})
  Future<ApiResponse> get(
    String endpoint, {
    bool withAuth = false,
    Map<String, String>? queryParams,
  }) async {
    try {
      Uri uri = Uri.parse(ApiConfig.getUrl(endpoint));
      if (queryParams != null) {
        uri = uri.replace(queryParameters: queryParams);
      }

      final headers = await _getHeaders(withAuth: withAuth);
      final response = await http.get(uri, headers: headers);

      return _handleResponse(response);
    } catch (e) {
      return ApiResponse(
        success: false,
        message: 'Network error: $e',
        statusCode: 0,
      );
    }
  }

  /// POST Request
  /// [endpoint] - API endpoint
  /// [body] - Request body (Map)
  /// [withAuth] - Apakah perlu authorization header
  Future<ApiResponse> post(
    String endpoint, {
    Map<String, dynamic>? body,
    bool withAuth = false,
  }) async {
    try {
      final uri = Uri.parse(ApiConfig.getUrl(endpoint));
      final headers = await _getHeaders(withAuth: withAuth);

      final response = await http.post(
        uri,
        headers: headers,
        body: body != null ? jsonEncode(body) : null,
      );

      return _handleResponse(response);
    } catch (e) {
      return ApiResponse(
        success: false,
        message: 'Network error: $e',
        statusCode: 0,
      );
    }
  }

  /// PUT Request
  Future<ApiResponse> put(
    String endpoint, {
    Map<String, dynamic>? body,
    bool withAuth = false,
  }) async {
    try {
      final uri = Uri.parse(ApiConfig.getUrl(endpoint));
      final headers = await _getHeaders(withAuth: withAuth);

      final response = await http.put(
        uri,
        headers: headers,
        body: body != null ? jsonEncode(body) : null,
      );

      return _handleResponse(response);
    } catch (e) {
      return ApiResponse(
        success: false,
        message: 'Network error: $e',
        statusCode: 0,
      );
    }
  }

  /// DELETE Request
  Future<ApiResponse> delete(String endpoint, {bool withAuth = false}) async {
    try {
      final uri = Uri.parse(ApiConfig.getUrl(endpoint));
      final headers = await _getHeaders(withAuth: withAuth);

      final response = await http.delete(uri, headers: headers);

      return _handleResponse(response);
    } catch (e) {
      return ApiResponse(
        success: false,
        message: 'Network error: $e',
        statusCode: 0,
      );
    }
  }

  /// POST Request dengan File (Multipart)
  Future<ApiResponse> postMultipart(
    String endpoint, {
    required Map<String, String> fields,
    Map<String, String>? files, // {'field_name': 'file_path'}
    bool withAuth = false,
  }) async {
    try {
      final uri = Uri.parse(ApiConfig.getUrl(endpoint));
      final request = http.MultipartRequest('POST', uri);

      // Add headers
      final token = await getAuthToken();
      if (withAuth && token != null) {
        request.headers['Authorization'] = 'Bearer $token';
      }
      request.headers['Accept'] = 'application/json';

      // Add fields
      request.fields.addAll(fields);

      // Add files
      if (files != null) {
        for (var entry in files.entries) {
          request.files.add(
            await http.MultipartFile.fromPath(entry.key, entry.value),
          );
        }
      }

      final streamedResponse = await request.send();
      final response = await http.Response.fromStream(streamedResponse);

      return _handleResponse(response);
    } catch (e) {
      return ApiResponse(
        success: false,
        message: 'Network error: $e',
        statusCode: 0,
      );
    }
  }

  // ========== RESPONSE HANDLER ==========
  ApiResponse _handleResponse(http.Response response) {
    try {
      final data = jsonDecode(response.body);

      return ApiResponse(
        success:
            data['success'] ??
            (response.statusCode >= 200 && response.statusCode < 300),
        message: data['message'] ?? '',
        data: data['data'],
        statusCode: response.statusCode,
      );
    } catch (e) {
      return ApiResponse(
        success: false,
        message: 'Failed to parse response: ${response.body}',
        statusCode: response.statusCode,
      );
    }
  }
}

// ============================================
// API RESPONSE CLASS
// ============================================
// Class untuk menampung response dari API

class ApiResponse {
  final bool success;
  final String message;
  final dynamic data;
  final int statusCode;

  ApiResponse({
    required this.success,
    required this.message,
    this.data,
    required this.statusCode,
  });

  @override
  String toString() {
    return 'ApiResponse(success: $success, message: $message, statusCode: $statusCode)';
  }
}
