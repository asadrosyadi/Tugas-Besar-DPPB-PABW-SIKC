import 'dart:io' show Platform;
import 'package:flutter/foundation.dart' show kIsWeb, kDebugMode;

class ApiConstants {
  // =============================================
  // BASE URL - Sesuaikan dengan environment
  // =============================================
  // 
  // Untuk Flutter Web: http://localhost:8000/api
  // Untuk Android Emulator: http://10.0.2.2:8000/api
  // Untuk iOS Simulator: http://localhost:8000/api
  // Untuk Device Fisik (HP): http://192.168.137.1:8000/api
  //
  
  // ⚠️ GANTI IP INI SESUAI HOTSPOT LAPTOP KAMU
  static const String _hotspotIP = "192.168.137.1";
  
  static String get baseUrl {
    if (kIsWeb) {
      return "http://localhost:8000/api";
    }
    
    // Untuk device fisik (HP) via hotspot, gunakan IP laptop
    // Jika kamu pakai emulator, ini akan tetap bekerja
    if (Platform.isAndroid || Platform.isIOS) {
      // Gunakan IP hotspot untuk device fisik
      return "http://$_hotspotIP:8000/api";
    }
    
    return "http://localhost:8000/api";
  }

  // Auth
  static const String register = "/register";
  static const String login = "/login";
  static const String me = "/me";
  static const String logout = "/logout";

  // Products
  static const String products = "/products";
  static const String myProducts = "/my-products";

  // Forum
  static const String forumPosts = "/forum/posts";
  static const String forumMyPosts = "/forum/my-posts";
  static const String forumSaved = "/forum/saved";

  // Profile
  static const String profile = "/profile";

  // ✅ Dynamic endpoints
  static String productComments(int id) => "/products/$id/comments";
  static String productDetail(int id) => "/products/$id";
  static String productImage(int id) => "/products/$id/gambar";

  static String forumPostDetail(int id) => "/forum/posts/$id";
  static String forumPostComments(int id) => "/forum/posts/$id/comments";
  static String forumPostLike(int id) => "/forum/posts/$id/like";
  static String forumPostSave(int id) => "/forum/posts/$id/save";
}
