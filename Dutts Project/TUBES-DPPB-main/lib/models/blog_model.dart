class Blog {
  final int id;
  final String filename;
  final String filepath;
  final String createdAt;

  Blog({
    required this.id,
    required this.filename,
    required this.filepath,
    required this.createdAt,
  });

  factory Blog.fromJson(Map<String, dynamic> json) {
    return Blog(
      id: json['id'],
      filename: json['filename'],
      filepath: json['filepath'],
      createdAt: json['created_at'],
    );
  }

  // Helper to construct full image URL
  String getImageUrl(String baseUrl) {
    // Remove /api if present and append /storage/
    // Example: baseUrl = http://10.0.2.2:8000/api
    // root = http://10.0.2.2:8000
    // result = http://10.0.2.2:8000/storage/uploads/image.jpg
    
    final uri = Uri.parse(baseUrl);
    final root = '${uri.scheme}://${uri.host}:${uri.port}';
    
    // filepath is "uploads/image.jpg"
    // We need /storage/ prefix usually if not in filepath.
    // Prompt says: Base URL + `/storage/` + filepath
    // But Base URL is .../api. 
    // So distinct /api.
    
    return '$root/storage/$filepath';
  }
}
