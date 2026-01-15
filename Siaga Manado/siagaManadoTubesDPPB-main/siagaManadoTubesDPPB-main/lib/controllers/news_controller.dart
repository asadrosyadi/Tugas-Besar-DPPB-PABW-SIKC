import '../models/news_item.dart';
import '../services/news_service.dart'; // 1. Panggil Service (Si Supplier)

class NewsController {
  final NewsService _newsService = NewsService();
  
  Future<List<NewsItem>> fetchAllNews() async {
    try {
      List<NewsItem> data = await _newsService.fetchNews();
      return data;
    } catch (e) {
      print("Error di Controller: $e");
      return []; 
    }
  }
}