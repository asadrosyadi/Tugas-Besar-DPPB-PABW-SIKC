import 'package:flutter/material.dart';
import '../../data/models/comment_model.dart';
import '../../data/repositories/comment_repository.dart';

class CommentProvider extends ChangeNotifier {
  final CommentRepository _repo = CommentRepository();

  bool isLoading = false;
  String? errorMessage;
  List<CommentModel> comments = [];

  Future<void> fetchComments(int productId) async {
    try {
      isLoading = true;
      errorMessage = null;
      notifyListeners();

      comments = await _repo.fetchComments(productId);

      isLoading = false;
      notifyListeners();
    } catch (e) {
      isLoading = false;
      errorMessage = e.toString();
      notifyListeners();
    }
  }

  Future<void> postComment(int productId, String content, {int? parentId}) async {
  try {
    errorMessage = null;
    notifyListeners();

    await _repo.postComment(productId, content, parentId: parentId);
    await fetchComments(productId);
  } catch (e) {
    errorMessage = e.toString();
    notifyListeners();
  }
}
}