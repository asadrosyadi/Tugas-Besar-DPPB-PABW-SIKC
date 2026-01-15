// import 'dart:convert';
// import 'package:http/http.dart' as http; 
import 'package:shared_preferences/shared_preferences.dart';
import '../config.dart';

class RiwayatController {
  
  Future<List<dynamic>> getRiwayat() async {
    try {
      await Future.delayed(const Duration(seconds: 1)); 

      return [
        {
          "jenis_sampah": "Sampah Organik",
          "lokasi": "Jl. Merdeka No. 10",
          "status": "Selesai",
          "tgl_lapor": "2023-10-25",
        },
        {
          "jenis_sampah": "Limbah B3",
          "lokasi": "Depan Gedung Sate",
          "status": "Proses",
          "tgl_lapor": "2023-10-26",
        },
        {
          "jenis_sampah": "Botol Plastik",
          "lokasi": "Taman Lansia",
          "status": "Pending",
          "tgl_lapor": "2023-10-27",
        },
      ];

    } catch (e) {
      print("Error Riwayat: $e");
      return [];
    }
  }
}