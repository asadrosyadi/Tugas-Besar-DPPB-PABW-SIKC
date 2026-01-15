import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'controllers/restaurant_controller.dart';
import 'controllers/user_controller.dart';
import 'views/welcome_screen.dart';
import 'views/login_screen.dart';
import 'views/register_screen.dart';
import 'views/home_screen.dart';
import 'views/detail_screen.dart';
import 'views/profile_screen.dart';
import 'views/edit_profile_screen.dart';
import 'views/reservasi_screen.dart';
import 'views/riwayat_reservasi_screen.dart';
import 'views/forgot_password_screen.dart';
import 'views/ulasan_screen.dart';
import 'views/reschedule_screen.dart';
import 'views/pembayaran_screen.dart';

void main() {
  runApp(const MyApp());
}

// ============================================
// ARSITEKTUR APLIKASI: MVC (Model-View-Controller)
// ============================================
// Model     : restaurant_model.dart, user_model.dart
// View      : login_screen.dart, register_screen.dart, home_screen.dart, dll
// Controller: restaurant_controller.dart, user_controller.dart
// ============================================

// ============================================
// UML USE CASE DIAGRAM (Deskripsi Teks)
// ============================================
// Aktor: Pengguna (User)
//
// Use Cases:
// 1. Register - Pengguna mendaftar akun baru
// 2. Login - Pengguna masuk ke aplikasi
// 3. Melihat Daftar Restoran - Pengguna melihat list restoran
// 4. Mencari Restoran - Pengguna mencari restoran berdasarkan nama/kota
// 5. Melihat Detail Restoran - Pengguna melihat info lengkap restoran
// 6. Melihat Profil - Pengguna melihat data profil
// 7. Logout - Pengguna keluar dari aplikasi
// ============================================

class MyApp extends StatelessWidget {
  const MyApp({super.key});

  // Warna tema utama (hijau sesuai desain website)
  static const Color primaryGreen = Color(0xFF22C55E);
  static const Color darkBackground = Color(0xFF1A1A1A);

  @override
  Widget build(BuildContext context) {
    return MultiProvider(
      providers: [
        ChangeNotifierProvider(create: (_) => RestaurantController()),
        ChangeNotifierProvider(create: (_) => UserController()),
      ],
      child: MaterialApp(
        title: 'BandungDinespot',
        theme: ThemeData(
          primaryColor: primaryGreen,
          colorScheme: ColorScheme.fromSeed(
            seedColor: primaryGreen,
            primary: primaryGreen,
          ),
          useMaterial3: true,
          fontFamily: 'Roboto',
          // Style untuk ElevatedButton
          elevatedButtonTheme: ElevatedButtonThemeData(
            style: ElevatedButton.styleFrom(
              backgroundColor: primaryGreen,
              foregroundColor: Colors.white,
              shape: RoundedRectangleBorder(
                borderRadius: BorderRadius.circular(8),
              ),
            ),
          ),
          // Style untuk InputDecoration
          inputDecorationTheme: InputDecorationTheme(
            border: OutlineInputBorder(
              borderRadius: BorderRadius.circular(8),
              borderSide: BorderSide(color: Colors.grey.shade300),
            ),
            enabledBorder: OutlineInputBorder(
              borderRadius: BorderRadius.circular(8),
              borderSide: BorderSide(color: Colors.grey.shade300),
            ),
            focusedBorder: OutlineInputBorder(
              borderRadius: BorderRadius.circular(8),
              borderSide: const BorderSide(color: primaryGreen),
            ),
            contentPadding: const EdgeInsets.symmetric(
              horizontal: 16,
              vertical: 14,
            ),
          ),
        ),
        debugShowCheckedModeBanner: false,
        initialRoute: WelcomeScreen.routeName,
        routes: {
          WelcomeScreen.routeName: (context) => const WelcomeScreen(),
          LoginScreen.routeName: (context) => const LoginScreen(),
          RegisterScreen.routeName: (context) => const RegisterScreen(),
          HomeScreen.routeName: (context) => const HomeScreen(),
          DetailScreen.routeName: (context) => const DetailScreen(),
          ProfileScreen.routeName: (context) => const ProfileScreen(),
          EditProfileScreen.routeName: (context) => const EditProfileScreen(),
          ReservasiScreen.routeName: (context) => const ReservasiScreen(),
          RiwayatReservasiScreen.routeName: (context) =>
              const RiwayatReservasiScreen(),
          ForgotPasswordScreen.routeName: (context) =>
              const ForgotPasswordScreen(),
          UlasanScreen.routeName: (context) => const UlasanScreen(),
          RescheduleScreen.routeName: (context) => const RescheduleScreen(),
          PembayaranScreen.routeName: (context) => const PembayaranScreen(),
        },
      ),
    );
  }
}
