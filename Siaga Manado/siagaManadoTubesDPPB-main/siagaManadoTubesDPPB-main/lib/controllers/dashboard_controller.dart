import 'package:shared_preferences/shared_preferences.dart';
import '../services/weather_service.dart';
import '../services/feedback_service.dart';

class DashboardController {
  final WeatherService _weatherService = WeatherService();
  final FeedbackService _feedbackService = FeedbackService();

  Future<String> getUserName() async {
    final prefs = await SharedPreferences.getInstance();
    return prefs.getString('user_name') ?? "Sobat Siaga";
  }

  Future<Map<String, String>> getCurrentWeather() async {
    final data = await _weatherService.getCurrentWeather();
    if (data != null) {
      String mentah = data['desc'];
      String desc = mentah[0].toUpperCase() + mentah.substring(1);
      return {
        'temp': data['temp'],
        'desc': desc
      };
    }
    return {'temp': '--', 'desc': 'Gagal memuat cuaca'};
  }

  Future<bool> submitFeedback({
    required String nama,
    required String email,
    required String pesan,
  }) async {
    return await _feedbackService.kirimFeedback(
      nama: nama,
      email: email,
      isiPesan: pesan,
    );
  }
}