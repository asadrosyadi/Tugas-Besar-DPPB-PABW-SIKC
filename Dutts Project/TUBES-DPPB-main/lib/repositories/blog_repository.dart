import 'package:dio/dio.dart';
import '../models/blog_model.dart';
import '../services/network_service.dart';

class BlogRepository {
  final NetworkService _networkService = NetworkService();

  Future<List<Blog>> getBlogs() async {
    try {
      final response = await _networkService.dio.get('/blog');

      if (response.statusCode == 200) {
        // Assume JSON list based on request: [ { "id": 1, ... }, ... ]
        List<dynamic> data = response.data;
        return data.map((json) => Blog.fromJson(json)).toList();
      }
    } catch (e) {
      if (e is DioException) {
         print("Blog error: ${e.response?.data}");
      }
      rethrow;
    }
    return [];
  }
}
