import 'dart:convert';
import 'package:dio/dio.dart';

import '../../../../core/constants/api.dart';
import '../../../../core/network/dio_client.dart';
import '../models/forum_post_model.dart';

class ForumRepository {
  final Dio _dio = DioClient().dio;

  // ✅ helper safe decode JSON
  dynamic _safeJsonDecode(String raw) {
    raw = raw.trim();

    try {
      return jsonDecode(raw);
    } catch (_) {}

    final lastObj = raw.lastIndexOf('}');
    final lastArr = raw.lastIndexOf(']');
    final last = lastObj > lastArr ? lastObj : lastArr;

    if (last != -1) {
      return jsonDecode(raw.substring(0, last + 1));
    }

    throw FormatException("Response bukan JSON: $raw");
  }

  /// ✅ GET list posts
  Future<List<ForumPostModel>> fetchPosts({int page = 1}) async {
    final response = await _dio.get(
      ApiConstants.forumPosts, // ✅ pastikan endpoint ini ada
      queryParameters: {"page": page},
      options: Options(
        responseType: ResponseType.plain,
        validateStatus: (s) => true,
      ),
    );

    if ((response.statusCode ?? 500) >= 400) {
      throw Exception("FETCH posts gagal [${response.statusCode}]: ${response.data}");
    }

    final decoded = _safeJsonDecode(response.data.toString());

    List<dynamic> list = [];

    // ✅ CASE 1: langsung list
    if (decoded is List) {
      list = decoded;
    }

    // ✅ CASE 2: { data: [...] }
    else if (decoded is Map && decoded["data"] is List) {
      list = decoded["data"];
    }

    // ✅ CASE 3: pagination { data: { data: [...] } }
    else if (decoded is Map &&
        decoded["data"] is Map &&
        decoded["data"]["data"] is List) {
      list = decoded["data"]["data"];
    }

    return list.map((e) => ForumPostModel.fromJson(e)).toList();
  }

  /// ✅ POST create post
  Future<void> createPost({required String title, required String content}) async {
  final response = await _dio.post(
    ApiConstants.forumPosts,
    data: {
      "title": title,
      "body": content, // ✅ FIX: backend butuh body
    },
    options: Options(
      responseType: ResponseType.plain,
      validateStatus: (s) => true,
    ),
  );

  if ((response.statusCode ?? 500) >= 400) {
    throw Exception("CREATE post gagal [${response.statusCode}]: ${response.data}");
  }
}

}
