import 'package:flutter/material.dart';

class AppColors {
  // ✅ Brand Palette
  static const Color maroon = Color(0xFF7A0C1E);
  static const Color maroonDark = Color(0xFF5A0815);

  static const Color creme = Color(0xFFF8F2E8);
  static const Color cremeSoft = Color(0xFFFDF9F3);

  // ✅ Background & Card
  static const Color bg = cremeSoft;
  static const Color card = Colors.white;

  // ✅ Text
  static const Color textPrimary = Color(0xFF1F1F1F);
  static const Color textSecondary = Color(0xFF6B6B6B);

  // ✅ Border
  static const Color border = Color(0xFFE9DFD3);

  // ✅ Shadow helper
  static Color shadow = Colors.black.withOpacity(0.08);

  // ✅ Gradient
  static const LinearGradient primaryGradient = LinearGradient(
    colors: [maroon, maroonDark],
    begin: Alignment.topLeft,
    end: Alignment.bottomRight,
  );

  // ✅ Backward compatibility (biar file lama gak rusak)
  static const Color primary = maroon;
  static const Color secondary = creme;
  static const Color accent = Color(0xFFE0B1A5);

  static const Color text = textPrimary;
  static const Color muted = textSecondary;
}
