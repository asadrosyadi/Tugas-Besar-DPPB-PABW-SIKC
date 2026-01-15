import 'dart:io';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';
import '../config.dart';

class ReportService {
  final String baseUrl = Config.baseUrl; 

  Future<bool> kirimLaporan({
    required String nama,      
    required String noTelp,     
    required String lokasi,     
    required String jenis,      
    required String tanggal,   
    required String deskripsi, 
    File? foto,                 
  }) async {
    try {
      final prefs = await SharedPreferences.getInstance();
      final token = prefs.getString('auth_token');

      var uri = Uri.parse('$baseUrl/lapor'); 

      var request = http.MultipartRequest('POST', uri);

      request.headers['Authorization'] = 'Bearer $token';
      request.headers['Accept'] = 'application/json';

      request.fields['nama'] = nama;
      request.fields['no_telp'] = noTelp; 
      request.fields['lokasi'] = lokasi;
      request.fields['jenis'] = jenis;
      request.fields['tanggal'] = tanggal;
      request.fields['deskripsi'] = deskripsi;

      if (foto != null) {
        var pic = await http.MultipartFile.fromPath("foto", foto.path);
        request.files.add(pic);
      }

      var response = await request.send();

      final respStr = await response.stream.bytesToString();
      print("Status Code: ${response.statusCode}");
      print("Respon Server: $respStr");

      if (response.statusCode == 201 || response.statusCode == 200) {
        return true;
      } else {
        return false;
      }
    } catch (e) {
      print("Error ReportService: $e");
      return false;
    }
  }
}