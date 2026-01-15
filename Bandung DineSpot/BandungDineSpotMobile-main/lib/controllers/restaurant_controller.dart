import 'package:flutter/material.dart';
import '../models/restaurant_model.dart';
import '../config/api_config.dart';
import '../services/api_service.dart';

// ============================================
// CONTROLLER RESTAURANT
// ============================================
// Controller untuk mengelola data restoran dari Laravel RESTful API
// Menerapkan model asynchronous dengan Future & async/await

class RestaurantController extends ChangeNotifier {
  // ========== SERVICES ==========
  final ApiService _apiService = ApiService();

  // ========== STATE / DATA ==========
  List<Restaurant> _allRestaurants = []; // Semua data restoran dari API
  List<Restaurant> _displayRestaurants =
      []; // Data yang ditampilkan (setelah filter)
  Restaurant? _selectedRestaurant; // Detail restoran yang dipilih
  List<Ulasan> _ulasans = []; // Ulasan restoran
  double _ratingRataRata = 0.0; // Rating rata-rata
  bool _isLoading = false; // Status loading
  String _errorMessage = ''; // Pesan error
  String _currentFilter = 'Semua'; // Filter kategori saat ini
  String _searchQuery = ''; // Query pencarian

  // Pagination dari Laravel
  int _currentPage = 1;
  int _lastPage = 1;
  int _total = 0;

  // ========== GETTERS ==========
  List<Restaurant> get restaurants => _displayRestaurants;
  Restaurant? get selectedRestaurant => _selectedRestaurant;
  List<Ulasan> get ulasans => _ulasans;
  double get ratingRataRata => _ratingRataRata;
  bool get isLoading => _isLoading;
  String get errorMessage => _errorMessage;
  String get currentFilter => _currentFilter;
  int get currentPage => _currentPage;
  int get lastPage => _lastPage;
  int get total => _total;

  // Constructor
  RestaurantController() {
    print('📱 RestaurantController dibuat');
    fetchRestaurants();
  }

  // ========== METHOD FETCH DATA DARI LARAVEL ==========
  /// Method untuk mengambil data restoran dari Laravel API
  /// Endpoint: GET /api/v1/restaurants
  Future<void> fetchRestaurants({String? search, int? page}) async {
    _isLoading = true;
    _errorMessage = '';
    notifyListeners();

    try {
      // Build query params
      Map<String, String> queryParams = {'per_page': '10'};

      if (search != null && search.isNotEmpty) {
        queryParams['q'] = search;
      }

      if (page != null) {
        queryParams['page'] = page.toString();
      }

      // HTTP GET Request ke Laravel
      final response = await _apiService.get(
        ApiConfig.restaurants,
        queryParams: queryParams,
      );

      if (response.success && response.data != null) {
        // Parse pagination data dari Laravel
        final data = response.data;

        // Laravel pagination response structure
        List<dynamic> list;
        if (data is Map && data.containsKey('data')) {
          // Format: { data: [], current_page: 1, last_page: 1, total: 10 }
          list = data['data'] ?? [];
          _currentPage = data['current_page'] ?? 1;
          _lastPage = data['last_page'] ?? 1;
          _total = data['total'] ?? 0;
        } else if (data is List) {
          // Format langsung array
          list = data;
        } else {
          list = [];
        }

        _allRestaurants = list.map((e) => Restaurant.fromJson(e)).toList();
        _displayRestaurants = _allRestaurants;

        print('✅ Berhasil load ${_allRestaurants.length} restoran dari API');
      } else {
        _errorMessage = response.message.isNotEmpty
            ? response.message
            : 'Gagal memuat data restoran';
        print('❌ Error: ${response.message}');
      }
    } catch (e) {
      _errorMessage =
          'Tidak dapat terhubung ke server Laravel.\n'
          'Pastikan:\n'
          '1. Laravel running (php artisan serve)\n'
          '2. URL di api_config.dart sudah benar\n'
          '3. HP dan Laptop 1 WiFi (jika Real Device)\n\n'
          'Error: $e';
      print('❌ Exception: $e');
    } finally {
      _isLoading = false;
      notifyListeners();
    }
  }

  // ========== METHOD GET DETAIL RESTORAN ==========
  /// Ambil detail restoran beserta ulasan
  /// Endpoint: GET /api/v1/restaurants/{id}
  Future<void> fetchRestaurantDetail(int id) async {
    _isLoading = true;
    _errorMessage = '';
    notifyListeners();

    try {
      final response = await _apiService.get(
        '${ApiConfig.restaurantDetail}/$id',
      );

      if (response.success && response.data != null) {
        final data = response.data;

        // Parse restaurant
        if (data['restaurant'] != null) {
          _selectedRestaurant = Restaurant.fromJson(data['restaurant']);
        } else {
          _selectedRestaurant = Restaurant.fromJson(data);
        }

        // Parse rating rata-rata
        _ratingRataRata = (data['rating_rata_rata'] as num?)?.toDouble() ?? 0.0;

        // Parse ulasans jika ada
        if (data['restaurant'] != null &&
            data['restaurant']['ulasans'] != null) {
          final ulasanList = data['restaurant']['ulasans'] as List;
          _ulasans = ulasanList.map((e) => Ulasan.fromJson(e)).toList();
        }

        print('✅ Detail restoran loaded: ${_selectedRestaurant?.name}');
      } else {
        _errorMessage = response.message.isNotEmpty
            ? response.message
            : 'Restoran tidak ditemukan';
      }
    } catch (e) {
      _errorMessage = 'Terjadi kesalahan: $e';
      print('❌ Exception: $e');
    } finally {
      _isLoading = false;
      notifyListeners();
    }
  }

  // ========== METHOD GET ULASAN RESTORAN ==========
  /// Ambil ulasan restoran
  /// Endpoint: GET /api/v1/restaurants/{id}/ulasans
  Future<void> fetchRestaurantUlasans(int restaurantId) async {
    try {
      final response = await _apiService.get(
        ApiConfig.restaurantUlasans(restaurantId.toString()),
      );

      if (response.success && response.data != null) {
        final list = response.data as List;
        _ulasans = list.map((e) => Ulasan.fromJson(e)).toList();
        notifyListeners();
      }
    } catch (e) {
      print('❌ Error fetching ulasans: $e');
    }
  }

  /// Mencari restoran berdasarkan nama atau alamat
  void search(String query) {
    _searchQuery = query;
    if (query.isEmpty) {
      _displayRestaurants = _allRestaurants;
    } else {
      fetchRestaurants(search: query);
    }
    notifyListeners();
  }

  /// Filter restoran berdasarkan kategori
  void filterByCategory(String category) {
    _currentFilter = category;
    _applyFilters();
  }

  /// Menerapkan filter dan pencarian
  void _applyFilters() {
    List<Restaurant> filtered = _allRestaurants;

    // Filter berdasarkan kategori
    if (_currentFilter != 'Semua') {
      switch (_currentFilter) {
        case 'Terverifikasi':
          filtered = filtered.where((r) => r.isVerified).toList();
          break;
        case 'Cafe':
          filtered = filtered
              .where(
                (r) =>
                    r.name.toLowerCase().contains('cafe') ||
                    r.name.toLowerCase().contains('kafe') ||
                    r.name.toLowerCase().contains('coffee'),
              )
              .toList();
          break;
        case 'Kuliner Lokal':
          filtered = filtered
              .where(
                (r) =>
                    r.name.toLowerCase().contains('warung') ||
                    r.name.toLowerCase().contains('rumah makan') ||
                    r.name.toLowerCase().contains('sunda'),
              )
              .toList();
          break;
      }
    }

    // Filter berdasarkan pencarian
    if (_searchQuery.isNotEmpty) {
      final searchLower = _searchQuery.toLowerCase();
      filtered = filtered.where((restaurant) {
        return restaurant.name.toLowerCase().contains(searchLower) ||
            (restaurant.address?.toLowerCase().contains(searchLower) ??
                false) ||
            (restaurant.deskripsi?.toLowerCase().contains(searchLower) ??
                false);
      }).toList();
    }

    _displayRestaurants = filtered;
    notifyListeners();
  }

  /// Reset semua filter
  void resetFilters() {
    _currentFilter = 'Semua';
    _searchQuery = '';
    _displayRestaurants = _allRestaurants;
    notifyListeners();
  }

  /// Clear selected restaurant
  void clearSelectedRestaurant() {
    _selectedRestaurant = null;
    _ulasans = [];
    _ratingRataRata = 0.0;
    notifyListeners();
  }

  /// Clear error message
  void clearError() {
    _errorMessage = '';
    notifyListeners();
  }
}
