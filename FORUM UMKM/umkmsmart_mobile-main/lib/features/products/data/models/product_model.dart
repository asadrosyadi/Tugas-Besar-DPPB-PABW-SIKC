import 'umkm_profile_model.dart';

class ProductModel {
  final int id;
  final String name;
  final String description;
  final double price;
  final String? imageUrl;
  final String? kategori;

  final UmkmProfileModel? umkmProfile;

  ProductModel({
    required this.id,
    required this.name,
    required this.description,
    required this.price,
    this.imageUrl,
    this.kategori, // ✅ tambahin ini
    this.umkmProfile,
  });

  factory ProductModel.fromJson(Map<String, dynamic> json) {
    dynamic rawProfile = json["umkm_profile"];

    UmkmProfileModel? profile;
    if (rawProfile is Map<String, dynamic>) {
      profile = UmkmProfileModel.fromJson(rawProfile);
    } else if (rawProfile is List &&
        rawProfile.isNotEmpty &&
        rawProfile.first is Map<String, dynamic>) {
      profile = UmkmProfileModel.fromJson(rawProfile.first);
    }

    return ProductModel(
      id: json["id"] ?? 0,
      name: json["name"] ?? json["nama"] ?? json["nama_produk"] ?? "",
      description: json["description"] ?? json["deskripsi"] ?? "",
      price: double.tryParse((json["price"] ?? json["harga"] ?? "0").toString()) ?? 0.0,
      imageUrl: json["gambar_url"] ??
          json["image_url"] ??
          json["gambar"] ??
          json["foto"] ??
          json["image"],

      kategori: json["kategori"]?.toString(), // ✅ tambahin ini

      umkmProfile: profile,
    );
  }
}
