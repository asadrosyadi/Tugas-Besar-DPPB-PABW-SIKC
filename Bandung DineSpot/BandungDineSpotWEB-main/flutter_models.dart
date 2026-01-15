// lib/models/user.dart
class User {
  final int id;
  final String name;
  final String email;
  final String role;
  final Restaurant? restaurant;

  User({
    required this.id,
    required this.name,
    required this.email,
    required this.role,
    this.restaurant,
  });

  factory User.fromJson(Map<String, dynamic> json) {
    return User(
      id: json['id'],
      name: json['name'],
      email: json['email'],
      role: json['role'],
      restaurant: json['restaurant'] != null
          ? Restaurant.fromJson(json['restaurant'])
          : null,
    );
  }
}

// lib/models/restaurant.dart
class Restaurant {
  final int id;
  final int userId;
  final String name;
  final String address;
  final String? deskripsi;
  final String? gambar;
  final String phone;
  final bool isVerified;

  Restaurant({
    required this.id,
    required this.userId,
    required this.name,
    required this.address,
    this.deskripsi,
    this.gambar,
    required this.phone,
    required this.isVerified,
  });

  factory Restaurant.fromJson(Map<String, dynamic> json) {
    return Restaurant(
      id: json['id'],
      userId: json['user_id'],
      name: json['name'],
      address: json['address'],
      deskripsi: json['deskripsi'],
      gambar: json['gambar'],
      phone: json['phone'],
      isVerified: json['is_verified'] == true || json['is_verified'] == 1,
    );
  }

  String get gambarUrl {
    if (gambar == null) return '';
    return 'http://10.0.2.2:8000/storage/$gambar';
  }
}

// lib/models/reservasi.dart
class Reservasi {
  final int id;
  final int userId;
  final int restaurantId;
  final String waktuReservasi;
  final int jumlahTamu;
  final String? catatan;
  final String status;
  final String? statusKedatangan;
  final Restaurant? restaurant;
  final User? user;
  final Pembayaran? pembayaran;

  Reservasi({
    required this.id,
    required this.userId,
    required this.restaurantId,
    required this.waktuReservasi,
    required this.jumlahTamu,
    this.catatan,
    required this.status,
    this.statusKedatangan,
    this.restaurant,
    this.user,
    this.pembayaran,
  });

  factory Reservasi.fromJson(Map<String, dynamic> json) {
    return Reservasi(
      id: json['id'],
      userId: json['user_id'],
      restaurantId: json['restaurant_id'],
      waktuReservasi: json['waktu_reservasi'],
      jumlahTamu: json['jumlah_tamu'],
      catatan: json['catatan'],
      status: json['status'],
      statusKedatangan: json['status_kedatangan'],
      restaurant: json['restaurant'] != null
          ? Restaurant.fromJson(json['restaurant'])
          : null,
      user: json['user'] != null ? User.fromJson(json['user']) : null,
      pembayaran: json['pembayaran'] != null
          ? Pembayaran.fromJson(json['pembayaran'])
          : null,
    );
  }
}

// lib/models/pembayaran.dart
class Pembayaran {
  final int id;
  final int reservasiId;
  final String namaPengirim;
  final String bankPengirim;
  final double jumlah;
  final String? buktiPembayaran;
  final String status;
  final String? paidAt;

  Pembayaran({
    required this.id,
    required this.reservasiId,
    required this.namaPengirim,
    required this.bankPengirim,
    required this.jumlah,
    this.buktiPembayaran,
    required this.status,
    this.paidAt,
  });

  factory Pembayaran.fromJson(Map<String, dynamic> json) {
    return Pembayaran(
      id: json['id'],
      reservasiId: json['reservasi_id'],
      namaPengirim: json['nama_pengirim'],
      bankPengirim: json['bank_pengirim'],
      jumlah: double.parse(json['jumlah'].toString()),
      buktiPembayaran: json['bukti_pembayaran'],
      status: json['status'],
      paidAt: json['paid_at'],
    );
  }

  String get buktiUrl {
    if (buktiPembayaran == null) return '';
    return 'http://10.0.2.2:8000/storage/$buktiPembayaran';
  }
}

// lib/models/ulasan.dart
class Ulasan {
  final int id;
  final int userId;
  final int restaurantId;
  final int rating;
  final String komentar;
  final User? user;
  final UlasanBalasan? balasan;

  Ulasan({
    required this.id,
    required this.userId,
    required this.restaurantId,
    required this.rating,
    required this.komentar,
    this.user,
    this.balasan,
  });

  factory Ulasan.fromJson(Map<String, dynamic> json) {
    return Ulasan(
      id: json['id'],
      userId: json['user_id'],
      restaurantId: json['restaurant_id'],
      rating: json['rating'],
      komentar: json['komentar'],
      user: json['user'] != null ? User.fromJson(json['user']) : null,
      balasan: json['balasan'] != null
          ? UlasanBalasan.fromJson(json['balasan'])
          : null,
    );
  }
}

// lib/models/ulasan_balasan.dart
class UlasanBalasan {
  final int id;
  final int ulasanId;
  final int restaurantId;
  final String balasan;

  UlasanBalasan({
    required this.id,
    required this.ulasanId,
    required this.restaurantId,
    required this.balasan,
  });

  factory UlasanBalasan.fromJson(Map<String, dynamic> json) {
    return UlasanBalasan(
      id: json['id'],
      ulasanId: json['ulasan_id'],
      restaurantId: json['restaurant_id'],
      balasan: json['balasan'],
    );
  }
}

// lib/models/reschedule_request.dart
class RescheduleRequest {
  final int id;
  final int reservasiId;
  final String jadwalLama;
  final String jadwalBaru;
  final String alasan;
  final String status;
  final String? ditanggapiPada;
  final Reservasi? reservasi;

  RescheduleRequest({
    required this.id,
    required this.reservasiId,
    required this.jadwalLama,
    required this.jadwalBaru,
    required this.alasan,
    required this.status,
    this.ditanggapiPada,
    this.reservasi,
  });

  factory RescheduleRequest.fromJson(Map<String, dynamic> json) {
    return RescheduleRequest(
      id: json['id'],
      reservasiId: json['reservasi_id'],
      jadwalLama: json['jadwal_lama'],
      jadwalBaru: json['jadwal_baru'],
      alasan: json['alasan'],
      status: json['status'],
      ditanggapiPada: json['ditanggapi_pada'],
      reservasi: json['reservasi'] != null
          ? Reservasi.fromJson(json['reservasi'])
          : null,
    );
  }
}
