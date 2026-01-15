import 'restaurant_model.dart';

// ============================================
// MODEL RESERVASI
// ============================================
// Model untuk data reservasi yang diambil dari Laravel API

class Reservasi {
  final int id;
  final int userId;
  final int restaurantId;
  final DateTime waktuReservasi;
  final int jumlahTamu;
  final String? catatan;
  final String status; // pending, diterima, ditolak
  final String? statusKedatangan; // null, datang, tidak_datang
  final DateTime createdAt;
  final DateTime updatedAt;

  // Relasi
  final Restaurant? restaurant;
  final Pembayaran? pembayaran;
  final List<RescheduleRequest>? rescheduleRequests;

  Reservasi({
    required this.id,
    required this.userId,
    required this.restaurantId,
    required this.waktuReservasi,
    required this.jumlahTamu,
    this.catatan,
    required this.status,
    this.statusKedatangan,
    required this.createdAt,
    required this.updatedAt,
    this.restaurant,
    this.pembayaran,
    this.rescheduleRequests,
  });

  /// Factory untuk parsing JSON dari API Laravel
  factory Reservasi.fromJson(Map<String, dynamic> json) {
    return Reservasi(
      id: json['id'] ?? 0,
      userId: json['user_id'] ?? 0,
      restaurantId: json['restaurant_id'] ?? 0,
      waktuReservasi: json['waktu_reservasi'] != null
          ? DateTime.parse(json['waktu_reservasi'])
          : DateTime.now(),
      jumlahTamu: json['jumlah_tamu'] ?? 0,
      catatan: json['catatan'],
      status: json['status'] ?? 'pending',
      statusKedatangan: json['status_kedatangan'],
      createdAt: json['created_at'] != null
          ? DateTime.parse(json['created_at'])
          : DateTime.now(),
      updatedAt: json['updated_at'] != null
          ? DateTime.parse(json['updated_at'])
          : DateTime.now(),
      restaurant: json['restaurant'] != null
          ? Restaurant.fromJson(json['restaurant'])
          : null,
      pembayaran: json['pembayaran'] != null
          ? Pembayaran.fromJson(json['pembayaran'])
          : null,
      rescheduleRequests: json['reschedule_requests'] != null
          ? (json['reschedule_requests'] as List)
                .map((e) => RescheduleRequest.fromJson(e))
                .toList()
          : null,
    );
  }

  /// Convert to JSON
  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'user_id': userId,
      'restaurant_id': restaurantId,
      'waktu_reservasi': waktuReservasi.toIso8601String(),
      'jumlah_tamu': jumlahTamu,
      'catatan': catatan,
      'status': status,
      'status_kedatangan': statusKedatangan,
    };
  }

  /// Status display text
  String get statusText {
    switch (status) {
      case 'pending':
        return 'Menunggu Konfirmasi';
      case 'diterima':
        return 'Diterima';
      case 'ditolak':
        return 'Ditolak';
      default:
        return status;
    }
  }

  /// Status kedatangan display text
  String get kedatanganText {
    switch (statusKedatangan) {
      case 'datang':
        return 'Sudah Datang';
      case 'tidak_datang':
        return 'Tidak Datang';
      default:
        return 'Belum Dikonfirmasi';
    }
  }

  /// Check if reservasi is approved
  bool get isApproved => status == 'diterima';

  /// Check if reservasi is pending
  bool get isPending => status == 'pending';

  /// Check if reservasi is rejected
  bool get isRejected => status == 'ditolak';
}

// ============================================
// MODEL PEMBAYARAN
// ============================================
class Pembayaran {
  final int id;
  final int reservasiId;
  final String namaPengirim;
  final String bankPengirim;
  final double jumlah;
  final String? bukti;
  final String status; // pending, paid, refunded
  final DateTime createdAt;

  Pembayaran({
    required this.id,
    required this.reservasiId,
    required this.namaPengirim,
    required this.bankPengirim,
    required this.jumlah,
    this.bukti,
    required this.status,
    required this.createdAt,
  });

  factory Pembayaran.fromJson(Map<String, dynamic> json) {
    // Parse jumlah - bisa string atau num dari Laravel
    double parseJumlah(dynamic value) {
      if (value == null) return 0.0;
      if (value is num) return value.toDouble();
      if (value is String) return double.tryParse(value) ?? 0.0;
      return 0.0;
    }

    return Pembayaran(
      id: json['id'] ?? 0,
      reservasiId: json['reservasi_id'] ?? 0,
      namaPengirim: json['nama_pengirim'] ?? '',
      bankPengirim: json['bank_pengirim'] ?? '',
      jumlah: parseJumlah(json['jumlah']),
      bukti: json['bukti'],
      status: json['status'] ?? 'pending',
      createdAt: json['created_at'] != null
          ? DateTime.parse(json['created_at'])
          : DateTime.now(),
    );
  }

  String get statusText {
    switch (status) {
      case 'pending':
        return 'Menunggu Verifikasi';
      case 'paid':
        return 'Lunas';
      case 'refunded':
        return 'Refund';
      default:
        return status;
    }
  }
}

// ============================================
// MODEL RESCHEDULE REQUEST
// ============================================
class RescheduleRequest {
  final int id;
  final int reservasiId;
  final DateTime waktuBaru;
  final String? alasan;
  final String status; // pending, approved, rejected
  final DateTime createdAt;

  RescheduleRequest({
    required this.id,
    required this.reservasiId,
    required this.waktuBaru,
    this.alasan,
    required this.status,
    required this.createdAt,
  });

  factory RescheduleRequest.fromJson(Map<String, dynamic> json) {
    return RescheduleRequest(
      id: json['id'] ?? 0,
      reservasiId: json['reservasi_id'] ?? 0,
      waktuBaru: json['waktu_baru'] != null
          ? DateTime.parse(json['waktu_baru'])
          : DateTime.now(),
      alasan: json['alasan'],
      status: json['status'] ?? 'pending',
      createdAt: json['created_at'] != null
          ? DateTime.parse(json['created_at'])
          : DateTime.now(),
    );
  }

  String get statusText {
    switch (status) {
      case 'pending':
        return 'Menunggu';
      case 'approved':
        return 'Disetujui';
      case 'rejected':
        return 'Ditolak';
      default:
        return status;
    }
  }
}
