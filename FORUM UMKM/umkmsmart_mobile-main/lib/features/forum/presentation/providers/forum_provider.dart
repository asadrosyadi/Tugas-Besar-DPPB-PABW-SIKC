import 'package:flutter/material.dart';
import '../../data/models/forum_post_model.dart';
import '../../data/repositories/forum_repository.dart';

class ForumProvider extends ChangeNotifier {
  final ForumRepository _repo = ForumRepository();

  bool isLoading = false;
  bool isSubmitting = false;
  String? errorMessage;

  List<ForumPostModel> posts = [];

  Future<void> fetchPosts() async {
    isLoading = true;
    errorMessage = null;
    notifyListeners();

    try {
      posts = await _repo.fetchPosts();
    } catch (e) {
      errorMessage = e.toString();
    } finally {
      isLoading = false;
      notifyListeners();
    }
  }

  Future<bool> createPost(String title, String content) async {
    isSubmitting = true;
    errorMessage = null;
    notifyListeners();

    try {
      await _repo.createPost(title: title, content: content);
      await fetchPosts();
      return true;
    } catch (e) {
      errorMessage = e.toString();
      return false;
    } finally {
      isSubmitting = false;
      notifyListeners();
    }
  }
}
