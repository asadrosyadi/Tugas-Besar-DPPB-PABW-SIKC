import 'dart:async';
import 'package:flutter/material.dart';
import 'package:image_picker/image_picker.dart';

import '../../data/models/product_model.dart';
import '../../data/repositories/product_repository.dart';

class ProductProvider extends ChangeNotifier {
  final ProductRepository _repo = ProductRepository();

  bool isLoading = false;
  bool isLoadingMore = false;
  String? errorMessage;

  List<ProductModel> products = [];

  // ✅ state search & kategori
  String searchQuery = '';
  String selectedKategori = '';

  // ✅ state pagination
  int _page = 1;
  bool hasMore = true;

  Timer? _debounce;

  /// ✅ Load page 1 (reset list)
  Future<void> refreshProducts() async {
    isLoading = true;
    errorMessage = null;
    notifyListeners();

    try {
      _page = 1;

      final res = await _repo.fetchProductsPaginated(
        search: searchQuery,
        kategori: selectedKategori,
        page: _page,
      );

      products = res.items;
      hasMore = res.hasMore;
    } catch (e) {
      errorMessage = e.toString();
    } finally {
      isLoading = false;
      notifyListeners();
    }
  }

  /// ✅ Load next page (append list)
  Future<void> loadMore() async {
    if (!hasMore || isLoading || isLoadingMore) return;

    isLoadingMore = true;
    notifyListeners();

    try {
      final nextPage = _page + 1;

      final res = await _repo.fetchProductsPaginated(
        search: searchQuery,
        kategori: selectedKategori,
        page: nextPage,
      );

      _page = nextPage;
      products.addAll(res.items);
      hasMore = res.hasMore;
    } catch (e) {
      errorMessage = e.toString();
    } finally {
      isLoadingMore = false;
      notifyListeners();
    }
  }

  /// ✅ realtime search (debounce)
  void setSearch(String value) {
    searchQuery = value;

    _debounce?.cancel();
    _debounce = Timer(const Duration(milliseconds: 500), () {
      refreshProducts();
    });
  }

  /// ✅ filter kategori
  void setKategori(String value) {
    selectedKategori = value;
    refreshProducts();
  }

  /// ✅ reset filter
  void resetFilters() {
    searchQuery = '';
    selectedKategori = '';
    refreshProducts();
  }

  /// ✅ Create product + optional upload image + refresh list (page 1)
  Future<bool> createProductWithImage({
    required String name,
    required String description,
    required double price,
    required String kategori,
    XFile? imageFile,
  }) async {
    isLoading = true;
    errorMessage = null;
    notifyListeners();

    try {
      final productId = await _repo.createProduct(
        name: name,
        description: description,
        price: price,
        kategori: kategori,
      );

      if (imageFile != null) {
        await _repo.uploadProductImage(
          productId: productId,
          imageFile: imageFile,
        );
      }

      await refreshProducts();
      return true;
    } catch (e) {
      errorMessage = e.toString();
      return false;
    } finally {
      isLoading = false;
      notifyListeners();
    }
  }

  /// ✅ Update product + optional upload image + refresh list
  Future<bool> updateProductWithImage({
    required int productId,
    required String name,
    required String description,
    required double price,
    required String kategori,
    XFile? imageFile,
  }) async {
    isLoading = true;
    errorMessage = null;
    notifyListeners();

    try {
      await _repo.updateProduct(
        productId: productId,
        name: name,
        description: description,
        price: price,
        kategori: kategori,
      );

      if (imageFile != null) {
        await _repo.uploadProductImage(
          productId: productId,
          imageFile: imageFile,
        );
      }

      await refreshProducts();
      return true;
    } catch (e) {
      errorMessage = e.toString();
      return false;
    } finally {
      isLoading = false;
      notifyListeners();
    }
  }

  /// ✅ Delete product + refresh
  Future<bool> deleteProduct(int productId) async {
    isLoading = true;
    errorMessage = null;
    notifyListeners();

    try {
      await _repo.deleteProduct(productId);
      await refreshProducts();
      return true;
    } catch (e) {
      errorMessage = e.toString();
      return false;
    } finally {
      isLoading = false;
      notifyListeners();
    }
  }

  @override
  void dispose() {
    _debounce?.cancel();
    super.dispose();
  }
}
