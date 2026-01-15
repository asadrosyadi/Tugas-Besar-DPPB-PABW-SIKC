import 'package:flutter/material.dart';
import 'package:provider/provider.dart';

import 'core/theme/app_theme.dart';

import 'features/auth/providers/auth_provider.dart';
import 'features/products/presentation/providers/product_provider.dart';
import 'features/comments/presentation/providers/comment_provider.dart';

// ✅ FIX: forum provider path yang benar
import 'features/forum/presentation/providers/forum_provider.dart';

import 'features/auth/presentation/pages/splash_page.dart';
import 'features/auth/presentation/pages/login_page.dart';
import 'features/auth/presentation/pages/register_page.dart';
import 'features/home/home_page.dart';
import 'features/products/presentation/pages/create_product_page.dart';

void main() {
  runApp(const MyApp());
}

class MyApp extends StatelessWidget {
  const MyApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MultiProvider(
      providers: [
        ChangeNotifierProvider(create: (_) => AuthProvider()),
        ChangeNotifierProvider(create: (_) => ProductProvider()),
        ChangeNotifierProvider(create: (_) => CommentProvider()),
        ChangeNotifierProvider(create: (_) => ForumProvider()), // ✅ Forum OK
      ],
      child: MaterialApp(
        debugShowCheckedModeBanner: false,
        title: 'DPPB UMKM Forum',
        theme: AppTheme.light(),
        initialRoute: "/splash",
        routes: {
          "/splash": (context) => const SplashPage(),
          "/login": (context) => const LoginPage(),
          "/register": (context) => const RegisterPage(),
          "/home": (context) => const HomePage(),
          "/products/create": (context) => const CreateProductPage(),
        },
      ),
    );
  }
}
