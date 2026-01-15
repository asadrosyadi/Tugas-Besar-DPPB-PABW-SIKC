class Booking {
  final String nama;
  final String alamat;
  final String kontak;
  final String detail;
  final String waktu;
  final String? catatan;

  Booking({
    required this.nama,
    required this.alamat,
    required this.kontak,
    required this.detail,
    required this.waktu,
    this.catatan,
  });

  factory Booking.fromJson(Map<String, dynamic> json) {
    return Booking(
      nama: json['nama'],
      alamat: json['alamat'],
      kontak: json['kontak'],
      detail: json['detail'],
      waktu: json['waktu'],
      catatan: json['catatan'],
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'nama': nama,
      'alamat': alamat,
      'kontak': kontak,
      'detail': detail,
      'waktu': waktu,
      'catatan': catatan,
    };
  }
}
