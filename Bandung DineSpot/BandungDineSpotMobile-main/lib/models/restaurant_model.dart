import '../config/api_config.dart';

// ============================================
// MODEL RESTAURANT
// ============================================
// Model untuk data restoran yang diambil dari Laravel API
// Disesuaikan dengan response dari RestaurantController Laravel

class Restaurant {
  // Properties/Atribut Restoran (sesuai Laravel)
  final int id; // ID unik restoran (int dari Laravel)
  final int? userId; // ID user pemilik restoran
  final String name; // Nama restoran
  final String? address; // Alamat restoran
  final String? deskripsi; // Deskripsi restoran
  final String? gambar; // Path gambar dari Laravel storage
  final String? phone; // Nomor telepon
  final bool isVerified; // Status verifikasi
  final DateTime? createdAt;
  final DateTime? updatedAt;

  // Computed properties untuk kompatibilitas
  String get description => deskripsi ?? '';
  String get city => address ?? '';
  String get category => ''; // Bisa ditambah jika ada di Laravel

  // Constructor
  Restaurant({
    required this.id,
    this.userId,
    required this.name,
    this.address,
    this.deskripsi,
    this.gambar,
    this.phone,
    this.isVerified = false,
    this.createdAt,
    this.updatedAt,
  });

  /// Factory untuk parsing JSON dari API Laravel
  /// Mendukung format dari:
  /// - GET /restaurants (list)
  /// - GET /restaurants/{id} (detail)
  factory Restaurant.fromJson(Map<String, dynamic> json) {
    return Restaurant(
      id: json['id'] ?? 0,
      userId: json['user_id'],
      name: json['name'] ?? '',
      address: json['address'],
      deskripsi: json['deskripsi'],
      gambar: json['gambar'],
      phone: json['phone'],
      isVerified: json['is_verified'] == true || json['is_verified'] == 1,
      createdAt: json['created_at'] != null
          ? DateTime.parse(json['created_at'])
          : null,
      updatedAt: json['updated_at'] != null
          ? DateTime.parse(json['updated_at'])
          : null,
    );
  }

  /// Convert to JSON
  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'user_id': userId,
      'name': name,
      'address': address,
      'deskripsi': deskripsi,
      'gambar': gambar,
      'phone': phone,
      'is_verified': isVerified,
    };
  }

  /// URL gambar restoran dari Laravel storage
  /// Menggunakan helper dari ApiConfig
  String get imageUrl => ApiConfig.getImageUrl(gambar);
  String get smallImageUrl => imageUrl;
  String get mediumImageUrl => imageUrl;
  String get largeImageUrl => imageUrl;

  /// Untuk kompatibilitas dengan kode lama
  String get pictureId => gambar ?? '';
  double get rating => 0.0; // Rating dihitung dari ulasan

  @override
  String toString() {
    return 'Restaurant(id: $id, name: $name, isVerified: $isVerified)';
  }
}

// ============================================
// MODEL ULASAN
// ============================================
class Ulasan {
  final int id;
  final int userId;
  final int restaurantId;
  final int rating;
  final String komentar;
  final DateTime createdAt;
  final UlasanUser? user;
  final UlasanBalasan? balasan;

  Ulasan({
    required this.id,
    required this.userId,
    required this.restaurantId,
    required this.rating,
    required this.komentar,
    required this.createdAt,
    this.user,
    this.balasan,
  });

  factory Ulasan.fromJson(Map<String, dynamic> json) {
    return Ulasan(
      id: json['id'] ?? 0,
      userId: json['user_id'] ?? 0,
      restaurantId: json['restaurant_id'] ?? 0,
      rating: json['rating'] ?? 0,
      komentar: json['komentar'] ?? '',
      createdAt: json['created_at'] != null
          ? DateTime.parse(json['created_at'])
          : DateTime.now(),
      user: json['user'] != null ? UlasanUser.fromJson(json['user']) : null,
      balasan: json['balasan'] != null
          ? UlasanBalasan.fromJson(json['balasan'])
          : null,
    );
  }
}

// ============================================
// MODEL ULASAN USER (untuk relasi)
// ============================================
class UlasanUser {
  final int id;
  final String name;
  final String email;

  UlasanUser({required this.id, required this.name, required this.email});

  factory UlasanUser.fromJson(Map<String, dynamic> json) {
    return UlasanUser(
      id: json['id'] ?? 0,
      name: json['name'] ?? '',
      email: json['email'] ?? '',
    );
  }
}

// ============================================
// MODEL ULASAN BALASAN
// ============================================
class UlasanBalasan {
  final int id;
  final int ulasanId;
  final int restaurantId;
  final String balasan;
  final DateTime createdAt;

  UlasanBalasan({
    required this.id,
    required this.ulasanId,
    required this.restaurantId,
    required this.balasan,
    required this.createdAt,
  });

  factory UlasanBalasan.fromJson(Map<String, dynamic> json) {
    return UlasanBalasan(
      id: json['id'] ?? 0,
      ulasanId: json['ulasan_id'] ?? 0,
      restaurantId: json['restaurant_id'] ?? 0,
      balasan: json['balasan'] ?? '',
      createdAt: json['created_at'] != null
          ? DateTime.parse(json['created_at'])
          : DateTime.now(),
    );
  }
}
