// lib/services/api_service.dart
// Service untuk mengakses BandungDineSpot API

import 'dart:convert';
import 'dart:io';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';

class ApiService {
  // Sesuaikan base URL dengan environment
  // Android Emulator: 10.0.2.2
  // iOS Simulator: localhost
  // Real Device: IP komputer Anda (contoh: 192.168.1.100)
  static const String baseUrl = 'http://10.0.2.2:8000/api/v1';

  String? _token;

  // Singleton pattern
  static final ApiService _instance = ApiService._internal();
  factory ApiService() => _instance;
  ApiService._internal();

  // Headers dengan token
  Map<String, String> get _headers => {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
    if (_token != null) 'Authorization': 'Bearer $_token',
  };

  // Load token dari SharedPreferences
  Future<void> loadToken() async {
    final prefs = await SharedPreferences.getInstance();
    _token = prefs.getString('auth_token');
  }

  // Save token ke SharedPreferences
  Future<void> saveToken(String token) async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString('auth_token', token);
    _token = token;
  }

  // Clear token
  Future<void> clearToken() async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove('auth_token');
    _token = null;
  }

  // ==================== AUTH ====================

  Future<Map<String, dynamic>> login(String email, String password) async {
    final response = await http.post(
      Uri.parse('$baseUrl/login'),
      headers: _headers,
      body: jsonEncode({'email': email, 'password': password}),
    );

    final data = jsonDecode(response.body);

    if (data['success'] == true) {
      await saveToken(data['data']['token']);
    }

    return data;
  }

  Future<Map<String, dynamic>> registerUser({
    required String name,
    required String email,
    required String password,
    required String passwordConfirmation,
  }) async {
    final response = await http.post(
      Uri.parse('$baseUrl/register/user'),
      headers: _headers,
      body: jsonEncode({
        'name': name,
        'email': email,
        'password': password,
        'password_confirmation': passwordConfirmation,
      }),
    );

    final data = jsonDecode(response.body);

    if (data['success'] == true) {
      await saveToken(data['data']['token']);
    }

    return data;
  }

  Future<Map<String, dynamic>> registerRestoran({
    required String name,
    required String address,
    required String phone,
    required String email,
    required String password,
    required String passwordConfirmation,
  }) async {
    final response = await http.post(
      Uri.parse('$baseUrl/register/restoran'),
      headers: _headers,
      body: jsonEncode({
        'name': name,
        'address': address,
        'phone': phone,
        'email': email,
        'password': password,
        'password_confirmation': passwordConfirmation,
      }),
    );

    final data = jsonDecode(response.body);

    if (data['success'] == true) {
      await saveToken(data['data']['token']);
    }

    return data;
  }

  Future<Map<String, dynamic>> logout() async {
    final response = await http.post(
      Uri.parse('$baseUrl/logout'),
      headers: _headers,
    );

    await clearToken();
    return jsonDecode(response.body);
  }

  Future<Map<String, dynamic>> getMe() async {
    final response = await http.get(
      Uri.parse('$baseUrl/me'),
      headers: _headers,
    );
    return jsonDecode(response.body);
  }

  // ==================== RESTAURANTS ====================

  Future<Map<String, dynamic>> getRestaurants({
    String? search,
    int perPage = 10,
    int page = 1,
  }) async {
    String url = '$baseUrl/restaurants?per_page=$perPage&page=$page';
    if (search != null && search.isNotEmpty) {
      url += '&q=$search';
    }

    final response = await http.get(Uri.parse(url), headers: _headers);
    return jsonDecode(response.body);
  }

  Future<Map<String, dynamic>> getRestaurant(int id) async {
    final response = await http.get(
      Uri.parse('$baseUrl/restaurants/$id'),
      headers: _headers,
    );
    return jsonDecode(response.body);
  }

  Future<Map<String, dynamic>> getRestaurantUlasans(int restaurantId) async {
    final response = await http.get(
      Uri.parse('$baseUrl/restaurants/$restaurantId/ulasans'),
      headers: _headers,
    );
    return jsonDecode(response.body);
  }

  // ==================== DASHBOARD ====================

  Future<Map<String, dynamic>> getUserDashboard() async {
    final response = await http.get(
      Uri.parse('$baseUrl/dashboard/user'),
      headers: _headers,
    );
    return jsonDecode(response.body);
  }

  Future<Map<String, dynamic>> getRestoranDashboard() async {
    final response = await http.get(
      Uri.parse('$baseUrl/dashboard/restoran'),
      headers: _headers,
    );
    return jsonDecode(response.body);
  }

  Future<Map<String, dynamic>> getAdminDashboard() async {
    final response = await http.get(
      Uri.parse('$baseUrl/dashboard/admin'),
      headers: _headers,
    );
    return jsonDecode(response.body);
  }

  // ==================== RESERVASI ====================

  Future<Map<String, dynamic>> getReservasis() async {
    final response = await http.get(
      Uri.parse('$baseUrl/reservasis'),
      headers: _headers,
    );
    return jsonDecode(response.body);
  }

  Future<Map<String, dynamic>> createReservasi({
    required int restaurantId,
    required String waktuReservasi,
    required int jumlahTamu,
    String? catatan,
  }) async {
    final response = await http.post(
      Uri.parse('$baseUrl/reservasis'),
      headers: _headers,
      body: jsonEncode({
        'restaurant_id': restaurantId,
        'waktu_reservasi': waktuReservasi,
        'jumlah_tamu': jumlahTamu,
        'catatan': catatan,
      }),
    );
    return jsonDecode(response.body);
  }

  Future<Map<String, dynamic>> getReservasi(int id) async {
    final response = await http.get(
      Uri.parse('$baseUrl/reservasis/$id'),
      headers: _headers,
    );
    return jsonDecode(response.body);
  }

  Future<Map<String, dynamic>> approveReservasi(int id) async {
    final response = await http.post(
      Uri.parse('$baseUrl/reservasis/$id/approve'),
      headers: _headers,
    );
    return jsonDecode(response.body);
  }

  Future<Map<String, dynamic>> rejectReservasi(int id) async {
    final response = await http.post(
      Uri.parse('$baseUrl/reservasis/$id/reject'),
      headers: _headers,
    );
    return jsonDecode(response.body);
  }

  Future<Map<String, dynamic>> markDatang(int id) async {
    final response = await http.post(
      Uri.parse('$baseUrl/reservasis/$id/datang'),
      headers: _headers,
    );
    return jsonDecode(response.body);
  }

  Future<Map<String, dynamic>> markTidakDatang(int id) async {
    final response = await http.post(
      Uri.parse('$baseUrl/reservasis/$id/tidak-datang'),
      headers: _headers,
    );
    return jsonDecode(response.body);
  }

  // ==================== PEMBAYARAN ====================

  Future<Map<String, dynamic>> createPembayaran({
    required int reservasiId,
    required String namaPengirim,
    required String bankPengirim,
    required double jumlah,
    File? bukti,
  }) async {
    var request = http.MultipartRequest(
      'POST',
      Uri.parse('$baseUrl/reservasis/$reservasiId/pembayaran'),
    );

    request.headers.addAll({
      'Accept': 'application/json',
      if (_token != null) 'Authorization': 'Bearer $_token',
    });

    request.fields['nama_pengirim'] = namaPengirim;
    request.fields['bank_pengirim'] = bankPengirim;
    request.fields['jumlah'] = jumlah.toString();

    if (bukti != null) {
      request.files.add(await http.MultipartFile.fromPath('bukti', bukti.path));
    }

    final streamedResponse = await request.send();
    final response = await http.Response.fromStream(streamedResponse);
    return jsonDecode(response.body);
  }

  Future<Map<String, dynamic>> refundPembayaran(int pembayaranId) async {
    final response = await http.post(
      Uri.parse('$baseUrl/pembayarans/$pembayaranId/refund'),
      headers: _headers,
    );
    return jsonDecode(response.body);
  }

  // ==================== ULASAN ====================

  Future<Map<String, dynamic>> createUlasan({
    required int restaurantId,
    required int rating,
    required String komentar,
  }) async {
    final response = await http.post(
      Uri.parse('$baseUrl/ulasans'),
      headers: _headers,
      body: jsonEncode({
        'restaurant_id': restaurantId,
        'rating': rating,
        'komentar': komentar,
      }),
    );
    return jsonDecode(response.body);
  }

  Future<Map<String, dynamic>> getMyRestaurantUlasans() async {
    final response = await http.get(
      Uri.parse('$baseUrl/my-restaurant/ulasans'),
      headers: _headers,
    );
    return jsonDecode(response.body);
  }

  Future<Map<String, dynamic>> balasUlasan(int ulasanId, String balasan) async {
    final response = await http.post(
      Uri.parse('$baseUrl/ulasans/$ulasanId/balas'),
      headers: _headers,
      body: jsonEncode({'balasan': balasan}),
    );
    return jsonDecode(response.body);
  }

  Future<Map<String, dynamic>> deleteUlasan(int ulasanId) async {
    final response = await http.delete(
      Uri.parse('$baseUrl/ulasans/$ulasanId'),
      headers: _headers,
    );
    return jsonDecode(response.body);
  }

  // ==================== RESCHEDULE ====================

  Future<Map<String, dynamic>> getReschedules() async {
    final response = await http.get(
      Uri.parse('$baseUrl/reschedules'),
      headers: _headers,
    );
    return jsonDecode(response.body);
  }

  Future<Map<String, dynamic>> requestReschedule({
    required int reservasiId,
    required String jadwalBaru,
    required String alasan,
  }) async {
    final response = await http.post(
      Uri.parse('$baseUrl/reservasis/$reservasiId/reschedule'),
      headers: _headers,
      body: jsonEncode({'jadwal_baru': jadwalBaru, 'alasan': alasan}),
    );
    return jsonDecode(response.body);
  }

  Future<Map<String, dynamic>> approveReschedule(int rescheduleId) async {
    final response = await http.post(
      Uri.parse('$baseUrl/reschedules/$rescheduleId/approve'),
      headers: _headers,
    );
    return jsonDecode(response.body);
  }

  Future<Map<String, dynamic>> rejectReschedule(int rescheduleId) async {
    final response = await http.post(
      Uri.parse('$baseUrl/reschedules/$rescheduleId/reject'),
      headers: _headers,
    );
    return jsonDecode(response.body);
  }

  // ==================== MY RESTAURANT ====================

  Future<Map<String, dynamic>> getMyRestaurant() async {
    final response = await http.get(
      Uri.parse('$baseUrl/my-restaurant'),
      headers: _headers,
    );
    return jsonDecode(response.body);
  }

  Future<Map<String, dynamic>> updateMyRestaurant({
    required String name,
    required String address,
    required String phone,
    String? deskripsi,
    File? gambar,
  }) async {
    var request = http.MultipartRequest(
      'POST',
      Uri.parse('$baseUrl/my-restaurant'),
    );

    request.headers.addAll({
      'Accept': 'application/json',
      if (_token != null) 'Authorization': 'Bearer $_token',
    });

    request.fields['_method'] = 'PUT';
    request.fields['name'] = name;
    request.fields['address'] = address;
    request.fields['phone'] = phone;
    if (deskripsi != null) request.fields['deskripsi'] = deskripsi;

    if (gambar != null) {
      request.files.add(
        await http.MultipartFile.fromPath('gambar', gambar.path),
      );
    }

    final streamedResponse = await request.send();
    final response = await http.Response.fromStream(streamedResponse);
    return jsonDecode(response.body);
  }

  Future<Map<String, dynamic>> getLaporanKeuangan() async {
    final response = await http.get(
      Uri.parse('$baseUrl/laporan-keuangan'),
      headers: _headers,
    );
    return jsonDecode(response.body);
  }

  // ==================== ADMIN ====================

  Future<Map<String, dynamic>> getAdminRestaurants() async {
    final response = await http.get(
      Uri.parse('$baseUrl/admin/restaurants'),
      headers: _headers,
    );
    return jsonDecode(response.body);
  }

  Future<Map<String, dynamic>> verifyRestaurant(int restaurantId) async {
    final response = await http.post(
      Uri.parse('$baseUrl/admin/restaurants/$restaurantId/verify'),
      headers: _headers,
    );
    return jsonDecode(response.body);
  }

  Future<Map<String, dynamic>> deleteRestaurant(int restaurantId) async {
    final response = await http.delete(
      Uri.parse('$baseUrl/admin/restaurants/$restaurantId'),
      headers: _headers,
    );
    return jsonDecode(response.body);
  }
}
