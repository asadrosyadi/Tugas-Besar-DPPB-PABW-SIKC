import 'package:flutter/material.dart';

class NewsItem {
  final String title;
  final String desc;      
  final String date;
  final String category;
  final String img;       
  final Color cardColor;

  NewsItem({
    required this.title,
    required this.desc,
    required this.date,
    required this.category,
    required this.img,  
    required this.cardColor,
  });

  factory NewsItem.fromJson(Map<String, dynamic> json) {
    return NewsItem(
      title: json['judul'] ?? 'Tanpa Judul',         
      desc: json['deskripsi'] ?? 'Tidak ada deskripsi', 
      date: json['tanggal'] ?? '-',                   
      category: json['jenis'] ?? 'Umum',             

      img: json['gambar'] ?? 'assets/banjirNews.jpeg', 
      
      cardColor: _getColorByCategory(json['jenis']),
    );
  }

  static Color _getColorByCategory(String? category) {
    switch (category?.toLowerCase()) {
      case 'bencana': return Color(0xFFEF5350);   
      case 'listrik': return Color(0xFF29B6F6);   
      case 'lalu lintas': return Color(0xFF66BB6A); 
      case 'kesehatan': return Color(0xFFFFA726);  
      default: return Colors.blueGrey;
    }
  }
}