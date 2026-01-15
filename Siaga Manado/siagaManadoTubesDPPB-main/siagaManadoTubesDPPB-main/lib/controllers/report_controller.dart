import 'dart:io';
import 'package:image_picker/image_picker.dart';
import '../services/report_service.dart';

class ReportController {
  final ReportService _reportService = ReportService();
  final ImagePicker _picker = ImagePicker();

  Future<File?> pickImage(ImageSource source) async {
    try {
      final XFile? pickedFile = await _picker.pickImage(
        source: source,
        imageQuality: 50, 
      );
      if (pickedFile != null) {
        return File(pickedFile.path);
      }
    } catch (e) {
      print("Error ambil gambar: $e");
    }
    return null;
  }

  Future<Map<String, dynamic>> submitReport({
    required String nama,
    required String noTelp,
    required String lokasi,
    required String deskripsi,
    required String? jenisBencana,
    required DateTime tanggal,
    required File? foto,
  }) async {
    
    if (nama.isEmpty || noTelp.isEmpty || lokasi.isEmpty || deskripsi.isEmpty || jenisBencana == null) {
      return {'success': false, 'message': 'Mohon lengkapi semua data!'};
    }

    String formattedDate = "${tanggal.year}-${tanggal.month.toString().padLeft(2, '0')}-${tanggal.day.toString().padLeft(2, '0')}";

    bool sukses = await _reportService.kirimLaporan(
      nama: nama,
      noTelp: noTelp,
      lokasi: lokasi,
      jenis: jenisBencana,
      tanggal: formattedDate,
      deskripsi: deskripsi,
      foto: foto,
    );

    if (sukses) {
      return {'success': true, 'message': 'Laporan Berhasil Dikirim!'};
    } else {
      return {'success': false, 'message': 'Gagal mengirim. Cek koneksi/server.'};
    }
  }
}