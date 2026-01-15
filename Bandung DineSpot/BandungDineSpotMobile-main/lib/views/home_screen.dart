import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../controllers/restaurant_controller.dart';
import '../controllers/user_controller.dart';
import '../models/restaurant_model.dart';

/// HomeScreen - Halaman utama menampilkan daftar restoran
/// Desain sesuai dengan website Laravel BandungDinespot
class HomeScreen extends StatefulWidget {
  static const routeName = '/home';

  const HomeScreen({super.key});

  @override
  State<HomeScreen> createState() => _HomeScreenState();
}

class _HomeScreenState extends State<HomeScreen> {
  final _searchController = TextEditingController();
  String _selectedFilter = 'Semua';

  // Warna tema
  static const Color primaryGreen = Color(0xFF22C55E);
  static const Color lightGreenBg = Color(0xFFE8F5E9);
  static const Color darkBg = Color(0xFF1A1A1A);

  final List<String> _filters = [
    'Semua',
    'Terverifikasi',
    'Cafe',
    'Kuliner Lokal',
  ];

  @override
  void dispose() {
    _searchController.dispose();
    super.dispose();
  }

  @override
  void initState() {
    super.initState();
    // ========== AUTO-LOAD DATA RESTORAN DARI LARAVEL ==========
    // Method ini dipanggil saat HomeScreen pertama kali dibuka
    // WidgetsBinding.instance.addPostFrameCallback digunakan agar
    // tidak memanggil Provider di dalam initState langsung
    WidgetsBinding.instance.addPostFrameCallback((_) {
      // Ambil RestaurantController
      final restaurantController = Provider.of<RestaurantController>(
        context,
        listen: false, // listen: false karena hanya butuh sekali panggil
      );

      // Panggil fetchRestaurants() untuk load data dari Laravel API
      print('🔄 Memuat data restoran dari Laravel...');
      restaurantController.fetchRestaurants();
    });
  }

  @override
  Widget build(BuildContext context) {
    final restaurantController = Provider.of<RestaurantController>(
      context,
      listen: false,
    );
    final userController = Provider.of<UserController>(context);
    final isLoggedIn = userController.currentUser != null;

    return Scaffold(
      backgroundColor: Colors.white,
      body: SafeArea(
        child: Column(
          children: [
            // Header Section
            _buildHeader(context, isLoggedIn),

            // Content
            Expanded(
              child: SingleChildScrollView(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    // Hero Section
                    _buildHeroSection(restaurantController),

                    // Filter Chips
                    _buildFilterChips(),

                    // Rekomendasi Restoran Title
                    const Padding(
                      padding: EdgeInsets.fromLTRB(20, 24, 20, 16),
                      child: Text(
                        'Rekomendasi Restoran',
                        style: TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.bold,
                        ),
                      ),
                    ),

                    // Restaurant List
                    _buildRestaurantList(),
                  ],
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  /// Header dengan logo dan menu
  Widget _buildHeader(BuildContext context, bool isLoggedIn) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 12),
      color: darkBg,
      child: Row(
        children: [
          // Logo
          Container(
            padding: const EdgeInsets.all(6),
            decoration: BoxDecoration(
              color: primaryGreen,
              borderRadius: BorderRadius.circular(6),
            ),
            child: const Icon(Icons.restaurant, color: Colors.white, size: 16),
          ),
          const SizedBox(width: 8),
          const Text(
            'BandungDinespot',
            style: TextStyle(
              color: Colors.white,
              fontSize: 16,
              fontWeight: FontWeight.bold,
            ),
          ),
          const Spacer(),
          // Menu buttons
          if (isLoggedIn)
            IconButton(
              icon: const Icon(Icons.person, color: Colors.white),
              onPressed: () => Navigator.pushNamed(context, '/profile'),
            )
          else ...[
            TextButton(
              onPressed: () => Navigator.pushNamed(context, '/login'),
              child: const Text(
                'Masuk',
                style: TextStyle(color: Colors.white, fontSize: 13),
              ),
            ),
            const SizedBox(width: 8),
            ElevatedButton(
              onPressed: () => Navigator.pushNamed(context, '/register'),
              style: ElevatedButton.styleFrom(
                backgroundColor: primaryGreen,
                foregroundColor: Colors.white,
                padding: const EdgeInsets.symmetric(
                  horizontal: 16,
                  vertical: 8,
                ),
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(6),
                ),
              ),
              child: const Text('Daftar', style: TextStyle(fontSize: 13)),
            ),
          ],
        ],
      ),
    );
  }

  /// Hero Section dengan judul dan search bar
  Widget _buildHeroSection(RestaurantController controller) {
    return Container(
      width: double.infinity,
      padding: const EdgeInsets.all(24),
      decoration: BoxDecoration(
        gradient: LinearGradient(
          begin: Alignment.topCenter,
          end: Alignment.bottomCenter,
          colors: [lightGreenBg, Colors.white],
        ),
      ),
      child: Column(
        children: [
          const Text(
            'Temukan Rasa Terbaik\ndi Sekitarmu',
            textAlign: TextAlign.center,
            style: TextStyle(
              fontSize: 24,
              fontWeight: FontWeight.bold,
              height: 1.3,
            ),
          ),
          const SizedBox(height: 8),
          Text(
            'Cari dan reservasi restoran favorit dengan mudah',
            textAlign: TextAlign.center,
            style: TextStyle(color: Colors.grey[600], fontSize: 13),
          ),
          const SizedBox(height: 20),

          // Search Bar
          Container(
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.circular(12),
              boxShadow: [
                BoxShadow(
                  color: Colors.black.withValues(alpha: 0.08),
                  blurRadius: 10,
                  offset: const Offset(0, 2),
                ),
              ],
            ),
            child: Row(
              children: [
                Expanded(
                  child: TextField(
                    controller: _searchController,
                    decoration: InputDecoration(
                      hintText: 'Cari restoran, lokasi, atau menu favorit',
                      hintStyle: TextStyle(
                        color: Colors.grey[400],
                        fontSize: 13,
                      ),
                      prefixIcon: Icon(Icons.search, color: Colors.grey[400]),
                      border: InputBorder.none,
                      contentPadding: const EdgeInsets.symmetric(
                        horizontal: 16,
                        vertical: 14,
                      ),
                    ),
                    onChanged: (value) => controller.search(value),
                  ),
                ),
                Container(
                  margin: const EdgeInsets.all(6),
                  child: ElevatedButton(
                    onPressed: () => controller.search(_searchController.text),
                    style: ElevatedButton.styleFrom(
                      backgroundColor: primaryGreen,
                      foregroundColor: Colors.white,
                      padding: const EdgeInsets.symmetric(
                        horizontal: 20,
                        vertical: 12,
                      ),
                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(8),
                      ),
                    ),
                    child: const Text('Cari', style: TextStyle(fontSize: 13)),
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  /// Filter Chips - Filter restoran berdasarkan kategori
  Widget _buildFilterChips() {
    return Consumer<RestaurantController>(
      builder: (context, controller, child) {
        return Padding(
          padding: const EdgeInsets.symmetric(horizontal: 20),
          child: Wrap(
            spacing: 8,
            children: _filters.map((filter) {
              final isSelected = _selectedFilter == filter;
              return FilterChip(
                label: Text(
                  filter,
                  style: TextStyle(
                    fontSize: 12,
                    color: isSelected ? Colors.white : Colors.black87,
                  ),
                ),
                selected: isSelected,
                onSelected: (selected) {
                  setState(() {
                    _selectedFilter = filter;
                  });
                  // Terapkan filter ke controller
                  controller.filterByCategory(filter);
                },
                backgroundColor: Colors.white,
                selectedColor: primaryGreen,
                side: BorderSide(
                  color: isSelected ? primaryGreen : Colors.grey.shade300,
                ),
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(20),
                ),
                showCheckmark: false,
              );
            }).toList(),
          ),
        );
      },
    );
  }

  /// Restaurant List
  Widget _buildRestaurantList() {
    return Consumer<RestaurantController>(
      builder: (context, controller, child) {
        // Loading state
        if (controller.isLoading) {
          return const Padding(
            padding: EdgeInsets.all(40),
            child: Center(
              child: CircularProgressIndicator(color: primaryGreen),
            ),
          );
        }

        // Error state
        if (controller.errorMessage.isNotEmpty) {
          return Padding(
            padding: const EdgeInsets.all(40),
            child: Center(
              child: Column(
                children: [
                  Icon(Icons.error_outline, size: 48, color: Colors.grey[400]),
                  const SizedBox(height: 16),
                  Text(
                    controller.errorMessage,
                    style: TextStyle(color: Colors.grey[600], fontSize: 13),
                    textAlign: TextAlign.center,
                  ),
                  const SizedBox(height: 16),
                  ElevatedButton(
                    onPressed: () => controller.fetchRestaurants(),
                    style: ElevatedButton.styleFrom(
                      backgroundColor: primaryGreen,
                      foregroundColor: Colors.white,
                    ),
                    child: const Text('Coba Lagi'),
                  ),
                ],
              ),
            ),
          );
        }

        // Empty state - Menunggu koneksi ke Laravel API
        if (controller.restaurants.isEmpty) {
          return Padding(
            padding: const EdgeInsets.all(40),
            child: Center(
              child: Column(
                children: [
                  Icon(
                    Icons.restaurant_menu,
                    size: 64,
                    color: Colors.grey[300],
                  ),
                  const SizedBox(height: 16),
                  Text(
                    'Belum ada data restoran',
                    style: TextStyle(
                      color: Colors.grey[600],
                      fontSize: 16,
                      fontWeight: FontWeight.w500,
                    ),
                  ),
                  const SizedBox(height: 8),
                  Text(
                    'Data akan tampil setelah terhubung\ndengan API Laravel',
                    style: TextStyle(color: Colors.grey[400], fontSize: 13),
                    textAlign: TextAlign.center,
                  ),
                ],
              ),
            ),
          );
        }

        // Restaurant Grid
        return Padding(
          padding: const EdgeInsets.symmetric(horizontal: 20),
          child: GridView.builder(
            shrinkWrap: true,
            physics: const NeverScrollableScrollPhysics(),
            gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
              crossAxisCount: 2,
              childAspectRatio: 0.75,
              crossAxisSpacing: 12,
              mainAxisSpacing: 12,
            ),
            itemCount: controller.restaurants.length,
            itemBuilder: (context, index) {
              return _buildRestaurantCard(controller.restaurants[index]);
            },
          ),
        );
      },
    );
  }

  /// Restaurant Card
  Widget _buildRestaurantCard(Restaurant restaurant) {
    return GestureDetector(
      onTap: () =>
          Navigator.pushNamed(context, '/detail', arguments: restaurant),
      child: Container(
        decoration: BoxDecoration(
          color: Colors.white,
          borderRadius: BorderRadius.circular(12),
          boxShadow: [
            BoxShadow(
              color: Colors.black.withValues(alpha: 0.06),
              blurRadius: 8,
              offset: const Offset(0, 2),
            ),
          ],
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Image
            ClipRRect(
              borderRadius: const BorderRadius.only(
                topLeft: Radius.circular(12),
                topRight: Radius.circular(12),
              ),
              child: Image.network(
                restaurant.smallImageUrl,
                height: 100,
                width: double.infinity,
                fit: BoxFit.cover,
                errorBuilder: (ctx, _, __) => Container(
                  height: 100,
                  color: Colors.grey[200],
                  child: Icon(
                    Icons.restaurant,
                    color: Colors.grey[400],
                    size: 32,
                  ),
                ),
              ),
            ),

            // Info
            Padding(
              padding: const EdgeInsets.all(10),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    restaurant.name,
                    style: const TextStyle(
                      fontWeight: FontWeight.bold,
                      fontSize: 13,
                    ),
                    maxLines: 1,
                    overflow: TextOverflow.ellipsis,
                  ),
                  const SizedBox(height: 4),
                  Row(
                    children: [
                      Icon(
                        Icons.location_on_outlined,
                        size: 12,
                        color: Colors.grey[500],
                      ),
                      const SizedBox(width: 2),
                      Expanded(
                        child: Text(
                          restaurant.city,
                          style: TextStyle(
                            color: Colors.grey[500],
                            fontSize: 11,
                          ),
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 6),
                  // Rating
                  Container(
                    padding: const EdgeInsets.symmetric(
                      horizontal: 6,
                      vertical: 3,
                    ),
                    decoration: BoxDecoration(
                      color: primaryGreen.withValues(alpha: 0.1),
                      borderRadius: BorderRadius.circular(4),
                    ),
                    child: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        const Icon(Icons.star, size: 12, color: primaryGreen),
                        const SizedBox(width: 2),
                        Text(
                          restaurant.rating.toString(),
                          style: const TextStyle(
                            color: primaryGreen,
                            fontSize: 11,
                            fontWeight: FontWeight.bold,
                          ),
                        ),
                      ],
                    ),
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }
}
