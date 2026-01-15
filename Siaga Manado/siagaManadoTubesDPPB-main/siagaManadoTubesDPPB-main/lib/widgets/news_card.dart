import 'package:flutter/material.dart';

class NewsCard extends StatelessWidget {
  final String title;
  final String subtitle;
  final String? imageAsset; 
  final Color? backgroundColor;

  const NewsCard({
    required this.title, 
    required this.subtitle, 
    this.imageAsset,
    this.backgroundColor,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      width: 280,
      margin: EdgeInsets.only(right: 16),
      padding: EdgeInsets.all(12), 
      decoration: BoxDecoration(
        color: backgroundColor ?? Colors.white,
        borderRadius: BorderRadius.circular(14),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withOpacity(0.05), // Shadow lebih soft
            blurRadius: 10,
            offset: Offset(0, 4),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          // --- BAGIAN GAMBAR ---
          ClipRRect(
            borderRadius: BorderRadius.circular(10), 
            child: Container(
              height: 140, 
              width: double.infinity, 
              color: Color(0xFFE8F3FF),
              child: imageAsset != null
                  ? Image.asset(
                      imageAsset!,
                      fit: BoxFit.cover, // Gambar di-crop rapi memenuhi kotak
                    )
                  : Center(
                      // Placeholder kalau gambar belum ada
                      child: Icon(Icons.newspaper, size: 40, color: Color(0xFF0B62A8)),
                    ),
            ),
          ),
          
          SizedBox(height: 12),
          
          // --- BAGIAN TEKS ---
          Text(
            title,
            style: TextStyle(
              fontWeight: FontWeight.bold, 
              fontSize: 16, // Font size naik dikit
              color: Colors.black87
            ),
            maxLines: 1,
            overflow: TextOverflow.ellipsis,
          ),
          SizedBox(height: 4),
          Text(
            subtitle,
            style: TextStyle(color: Colors.grey[600], fontSize: 13),
            maxLines: 2,
            overflow: TextOverflow.ellipsis,
          ),
        ],
      ),
    );
  }
}