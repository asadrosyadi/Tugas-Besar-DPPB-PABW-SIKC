import 'dart:io';
// import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';
import '../config.dart';

class LaporanController {
  
  Future<bool> kirimLaporan({
    required String lokasi,
    required String deskripsi,
    required String jenisSampah,
    File? foto,
  }) async {
    try {
      print("Mulai proses upload...");
      await Future.delayed(const Duration(seconds: 2)); 

      print("--- DATA DITERIMA ---");
      print("Lokasi: $lokasi");
      print("Jenis: $jenisSampah");
      print("Foto: ${foto?.path}");
      print("---------------------------");

      return true;

    } catch (e) {
      print("Error Lapor: $e");
      return false;
    }
  }
}