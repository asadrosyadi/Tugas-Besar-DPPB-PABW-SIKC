import 'dart:convert';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';
import '../config.dart';

class FeedbackService {
  final String baseUrl = Config.baseUrl;

  Future<bool> kirimFeedback({
    required String nama,
    required String email,
    required String isiPesan,
  }) async {
    try {
      final prefs = await SharedPreferences.getInstance();
      final token = prefs.getString('auth_token');

      final url = Uri.parse('$baseUrl/feedback');

      final response = await http.post(
        url,
        headers: {
          'Content-Type': 'application/json',
          'Authorization': 'Bearer $token', 
        },
        body: jsonEncode({
          'fullName': nama,       
          'email': email,        
          'deskripsi': isiPesan, 
        }),
      );

      if (response.statusCode == 201 || response.statusCode == 200) {
        return true;
      } else {
        print("Gagal Kirim Feedback. Status: ${response.statusCode}");
        print("Body: ${response.body}");
        return false;
      }
    } catch (e) {
      print("Error FeedbackService: $e");
      return false;
    }
  }
}