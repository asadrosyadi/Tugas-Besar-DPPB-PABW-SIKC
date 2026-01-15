import 'dart:convert';

import 'package:dio/dio.dart';
import 'package:flutter/foundation.dart';
import 'package:image_picker/image_picker.dart';

import '../../../../core/constants/api.dart';
import '../../../../core/network/dio_client.dart';
import '../models/product_model.dart';

/// ✅ helper untuk pagination
class PaginatedProducts {
  final List<ProductModel> items;
  final int currentPage;
  final int lastPage;

  PaginatedProducts({
    required this.items,
    required this.currentPage,
    required this.lastPage,
  });

  bool get hasMore => currentPage < lastPage;
}

class ProductRepository {
  final Dio _dio = DioClient().dio;

  // ✅ helper: ambil JSON valid dari response yang "kotor"
  dynamic _safeJsonDecode(String raw) {
    raw = raw.trim();

    // kalau sudah valid JSON normal
    try {
      return jsonDecode(raw);
    } catch (_) {}

    // ✅ kalau ada trailing karakter setelah JSON
    int lastObj = raw.lastIndexOf('}');
    int lastArr = raw.lastIndexOf(']');

    int last = lastObj > lastArr ? lastObj : lastArr;
    if (last != -1) {
      final sliced = raw.substring(0, last + 1);
      return jsonDecode(sliced);
    }

    throw FormatException("Response bukan JSON: $raw");
  }

  /// ✅ GET products + search + filter kategori + pagination support (return LIST ONLY)
  /// (biar backward compatible)
  Future<List<ProductModel>> fetchProducts({
    String? search,
    String? kategori,
    int page = 1,
  }) async {
    final response = await _dio.get(
      ApiConstants.products,
      queryParameters: {
        "page": page,
        if (search != null && search.trim().isNotEmpty) "search": search.trim(),
        if (kategori != null && kategori.trim().isNotEmpty) "kategori": kategori.trim(),
      },
      options: Options(
        responseType: ResponseType.plain,
        validateStatus: (s) => true,
      ),
    );

    if ((response.statusCode ?? 500) >= 400) {
      throw Exception("FETCH gagal [${response.statusCode}]: ${response.data}");
    }

    final decoded = _safeJsonDecode(response.data.toString());

    List<dynamic> list = [];

    // ✅ CASE 1: backend langsung list
    if (decoded is List) {
      list = decoded;
    }

    // ✅ CASE 2: backend return {message, data:[...]}
    else if (decoded is Map && decoded["data"] is List) {
      list = decoded["data"];
    }

    // ✅ CASE 3: backend pagination {message, data:{data:[...]}}
    else if (decoded is Map &&
        decoded["data"] is Map &&
        (decoded["data"]["data"] is List)) {
      list = decoded["data"]["data"];
    }

    return list.map((e) => ProductModel.fromJson(e)).toList();
  }

  /// ✅ GET products PAGINATED (return items + currentPage + lastPage)
  /// ✅ khusus untuk infinite scroll
  Future<PaginatedProducts> fetchProductsPaginated({
    String? search,
    String? kategori,
    int page = 1,
  }) async {
    final response = await _dio.get(
      ApiConstants.products,
      queryParameters: {
        "page": page,
        if (search != null && search.trim().isNotEmpty) "search": search.trim(),
        if (kategori != null && kategori.trim().isNotEmpty) "kategori": kategori.trim(),
      },
      options: Options(
        responseType: ResponseType.plain,
        validateStatus: (s) => true,
      ),
    );

    if ((response.statusCode ?? 500) >= 400) {
      throw Exception("FETCH gagal [${response.statusCode}]: ${response.data}");
    }

    final decoded = _safeJsonDecode(response.data.toString());

    // ✅ sesuai output API kamu: { message, data: { current_page, last_page, data: [...] } }
    if (decoded is! Map || decoded["data"] is! Map) {
      throw Exception("Format response pagination tidak sesuai: ${response.data}");
    }

    final dataObj = decoded["data"] as Map<String, dynamic>;
    final List<dynamic> rawList = (dataObj["data"] is List) ? dataObj["data"] : [];

    final items = rawList.map((e) => ProductModel.fromJson(e)).toList();

    final currentPage = int.tryParse(dataObj["current_page"].toString()) ?? 1;
    final lastPage = int.tryParse(dataObj["last_page"].toString()) ?? 1;

    return PaginatedProducts(
      items: items,
      currentPage: currentPage,
      lastPage: lastPage,
    );
  }

  /// ✅ CREATE product (return productId)
  Future<int> createProduct({
    required String name,
    required String description,
    required double price,
    required String kategori,
  }) async {
    final response = await _dio.post(
      ApiConstants.products,
      data: {
        "nama": name,
        "deskripsi": description,
        "harga": price,
        "kategori": kategori,
      },
      options: Options(
        responseType: ResponseType.plain,
        validateStatus: (s) => true,
      ),
    );

    if ((response.statusCode ?? 500) >= 400) {
      throw Exception("CREATE gagal [${response.statusCode}]: ${response.data}");
    }

    final decoded = _safeJsonDecode(response.data.toString());

    if (decoded is Map) {
      if (decoded["id"] != null) return int.parse(decoded["id"].toString());

      if (decoded["data"] is Map && decoded["data"]["id"] != null) {
        return int.parse(decoded["data"]["id"].toString());
      }

      if (decoded["data"] is Map &&
          decoded["data"]["product"] is Map &&
          decoded["data"]["product"]["id"] != null) {
        return int.parse(decoded["data"]["product"]["id"].toString());
      }
    }

    throw Exception("Create sukses tapi gagal ambil ID. Response: ${response.data}");
  }
  /// ✅ UPDATE product
Future<void> updateProduct({
  required int productId,
  required String name,
  required String description,
  required double price,
  required String kategori,
}) async {
  final response = await _dio.put(
    "${ApiConstants.products}/$productId",
    data: {
      "nama": name,
      "deskripsi": description,
      "harga": price,
      "kategori": kategori,
    },
    options: Options(
      responseType: ResponseType.plain,
      validateStatus: (s) => true,
    ),
  );

  if ((response.statusCode ?? 500) >= 400) {
    throw Exception("UPDATE gagal [${response.statusCode}]: ${response.data}");
  }
}

/// ✅ DELETE product
Future<void> deleteProduct(int productId) async {
  final response = await _dio.delete(
    "${ApiConstants.products}/$productId",
    options: Options(
      responseType: ResponseType.plain,
      validateStatus: (s) => true,
    ),
  );

  if ((response.statusCode ?? 500) >= 400) {
    throw Exception("DELETE gagal [${response.statusCode}]: ${response.data}");
  }
}


  /// ✅ UPLOAD image produk (multipart WEB + MOBILE)
  Future<void> uploadProductImage({
    required int productId,
    required XFile imageFile,
  }) async {
    MultipartFile multipart;

    if (kIsWeb) {
      final bytes = await imageFile.readAsBytes();
      multipart = MultipartFile.fromBytes(bytes, filename: imageFile.name);
    } else {
      multipart = await MultipartFile.fromFile(imageFile.path, filename: imageFile.name);
    }

    final formData = FormData.fromMap({
      "gambar": multipart,
    });

    final response = await _dio.post(
      "${ApiConstants.products}/$productId/gambar",
      data: formData,
      options: Options(
        contentType: "multipart/form-data",
        responseType: ResponseType.plain,
        validateStatus: (s) => true,
      ),
    );

    if ((response.statusCode ?? 500) >= 400) {
      throw Exception("UPLOAD gagal [${response.statusCode}]: ${response.data}");
    }
  }
}
