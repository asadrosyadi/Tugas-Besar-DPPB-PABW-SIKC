import 'package:flutter/material.dart';
import 'package:shared_preferences/shared_preferences.dart';

Future<dynamic> navigateToBookingIfLoggedIn(BuildContext context) async {
  final prefs = await SharedPreferences.getInstance();
  final current = prefs.getString('auth_token');
  if (current == null) {
    final choice = await showDialog<String>(
      context: context,
      builder: (c) => AlertDialog(
        title: const Text('Perlu login'),
        content: const Text(
          'Untuk melakukan booking, Anda harus login terlebih dahulu.',
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.of(c).pop('cancel'),
            child: const Text('Batal'),
          ),
          TextButton(
            onPressed: () => Navigator.of(c).pop('register'),
            child: const Text('Daftar'),
          ),
          TextButton(
            onPressed: () => Navigator.of(c).pop('login'),
            child: const Text('Login'),
          ),
        ],
      ),
    );
    if (choice == 'login') {
      await Navigator.pushNamed(context, '/login');
    } else if (choice == 'register') {
      await Navigator.pushNamed(context, '/register');
    }
    return null;
  }
  final res = await Navigator.pushNamed(context, '/booking');
  return res;
}
