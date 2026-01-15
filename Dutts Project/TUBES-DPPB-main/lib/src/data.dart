class Product {
  final String name;
  final String description;
  final String image;

  Product({required this.name, required this.description, required this.image});
}

final sampleImages = [
  'https://images.unsplash.com/photo-1521334884684-d80222895322?auto=format&fit=crop&w=800&q=60',
  'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?auto=format&fit=crop&w=800&q=60',
  'https://images.unsplash.com/photo-1519710164239-da123dc03ef4?auto=format&fit=crop&w=800&q=60',
  'https://images.unsplash.com/photo-1512436991641-6745cdb1723f?auto=format&fit=crop&w=800&q=60',
  'https://images.unsplash.com/photo-1503342452485-86f7b5c63a3d?auto=format&fit=crop&w=800&q=60',
];

final sampleProducts = List.generate(
  12,
  (i) => Product(
    name: 'Project ${i + 1}',
    description:
        'Deskripsi singkat project ${i + 1}. Kualitas profesional, produksi lokal.',
    image: sampleImages[i % sampleImages.length],
  ),
);

final services = ['Tshirt', 'Hoodie', 'Jacket', 'Kemeja', 'Jersey', 'Pants'];
