import 'dart:convert';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';
import '../models/news_item.dart';
import '../config.dart';

class NewsService {
  final String baseUrl = Config.baseUrl;

  Future<List<NewsItem>> fetchNews() async {
    try {
      final prefs = await SharedPreferences.getInstance();
      String? token = prefs.getString('auth_token');

      final response = await http.get(
        Uri.parse('$baseUrl/berita'), 
        headers: {
          'Authorization': 'Bearer $token',
          'Accept': 'application/json',
        },
      );
      
      if (response.statusCode == 200) {
        final dynamic jsonResponse = json.decode(response.body);
        List data;

        if (jsonResponse is Map && jsonResponse.containsKey('data')) {
          data = jsonResponse['data']; 
        } else if (jsonResponse is List) {
          data = jsonResponse; 
        } else {
           return [];
        }

        return data.map((json) => NewsItem.fromJson(json)).toList();
      } else {
        return []; 
      }
    } catch (e) {
      print("Error fetching news: $e");
      return []; 
    }
  }
}