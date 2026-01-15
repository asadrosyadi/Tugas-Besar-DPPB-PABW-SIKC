import 'package:shared_preferences/shared_preferences.dart';

class ProfileController {
  
  Future<Map<String, String>> getUserData() async {
    final prefs = await SharedPreferences.getInstance();
    
    String nama = prefs.getString('user_name') ?? "Pengguna";
    String email = prefs.getString('user_email') ?? "email@tidak.ada"; 
    
    return {
      'name': nama,
      'email': email,
    };
  }

  Future<void> logout() async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.clear(); 
  }
}