import 'restaurant_model.dart';

// ============================================
// MODEL USER
// ============================================
// Model adalah class yang merepresentasikan data/objek
// Disesuaikan dengan response Laravel API

class User {
  // Properties/Atribut dari User (sesuai Laravel)
  final int? id; // ID dari database
  final String name; // Nama pengguna
  final String email; // Email pengguna
  final String role; // Role: user, restoran, admin
  final String? phone; // Nomor telepon (opsional)
  final String? photoPath; // Path foto profil (opsional)
  final DateTime? emailVerifiedAt; // Tanggal verifikasi email
  final DateTime? createdAt; // Tanggal dibuat
  final DateTime? updatedAt; // Tanggal diupdate
  final Restaurant? restaurant; // Data restoran (jika role = restoran)

  // Constructor
  User({
    this.id,
    required this.name,
    required this.email,
    required this.role,
    this.phone,
    this.photoPath,
    this.emailVerifiedAt,
    this.createdAt,
    this.updatedAt,
    this.restaurant,
  });

  /// Factory untuk parsing JSON dari Laravel API
  factory User.fromJson(Map<String, dynamic> json) {
    return User(
      id: json['id'],
      name: json['name'] ?? '',
      email: json['email'] ?? '',
      role: json['role'] ?? 'user',
      phone: json['phone'],
      photoPath: json['photo_path'] ?? json['photoPath'],
      emailVerifiedAt: json['email_verified_at'] != null
          ? DateTime.parse(json['email_verified_at'])
          : null,
      createdAt: json['created_at'] != null
          ? DateTime.parse(json['created_at'])
          : null,
      updatedAt: json['updated_at'] != null
          ? DateTime.parse(json['updated_at'])
          : null,
      restaurant: json['restaurant'] != null
          ? Restaurant.fromJson(json['restaurant'])
          : null,
    );
  }

  /// Convert to JSON
  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'name': name,
      'email': email,
      'role': role,
      'phone': phone,
      'photo_path': photoPath,
    };
  }

  /// Check if user is admin
  bool get isAdmin => role == 'admin';

  /// Check if user is restoran owner
  bool get isRestoran => role == 'restoran';

  /// Check if user is regular user
  bool get isUser => role == 'user';

  /// Get role display text
  String get roleText {
    switch (role) {
      case 'admin':
        return 'Administrator';
      case 'restoran':
        return 'Pemilik Restoran';
      case 'user':
        return 'Food Lover';
      default:
        return role;
    }
  }
}
