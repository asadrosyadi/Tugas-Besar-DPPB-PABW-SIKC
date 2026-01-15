import 'dart:convert';
import 'package:http/http.dart' as http;

class WeatherService {
  final String apiKey = "4300a70f777727a6f2c532aee0b5e879"; 

  final String city = "Manado";

  Future<Map<String, dynamic>?> getCurrentWeather() async {
    try {
      final url = Uri.parse(
          "https://api.openweathermap.org/data/2.5/weather?q=$city&appid=$apiKey&units=metric&lang=id");

      final response = await http.get(url);

      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        
        return {
          "temp": data['main']['temp'].toStringAsFixed(1), 
          "desc": data['weather'][0]['description'],      
          "icon": data['weather'][0]['icon'],              
        };
      } else {
        print("Gagal ambil cuaca: ${response.statusCode}");
        return null;
      }
    } catch (e) {
      print("Error Weather Service: $e");
      return null;
    }
  }
}