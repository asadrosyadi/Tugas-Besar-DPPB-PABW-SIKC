import 'package:dio/dio.dart';
import '../../../../core/network/dio_client.dart';
import '../../../comments/data/models/comment_model.dart';

class CommentRepository {
  final Dio _dio = DioClient().dio;

  // ✅ GET comments by product
Future<List<CommentModel>> fetchComments(int productId) async {
  final response = await _dio.get("/products/$productId/comments");

  final data = response.data;

  if (data is List) {
    return data.map((e) => CommentModel.fromJson(e)).toList();
  }

  if (data is Map && data["data"] is List) {
    return (data["data"] as List)
        .map((e) => CommentModel.fromJson(e))
        .toList();
  }

  return [];
}

Future<void> postComment(int productId, String content, {int? parentId}) async {
  final response = await _dio.post(
    "/products/$productId/comments",
    data: {
      "isi": content,
      if (parentId != null) "parent_id": parentId,
    },
  );

  if ((response.statusCode ?? 500) >= 400) {
    throw Exception(response.data.toString());
  }
}
}