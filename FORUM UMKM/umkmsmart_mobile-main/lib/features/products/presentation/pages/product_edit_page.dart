import 'dart:io';
import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import 'package:image_picker/image_picker.dart';
import 'package:provider/provider.dart';

import '../providers/product_provider.dart';
import '../../data/models/product_model.dart';

class ProductEditPage extends StatefulWidget {
  final ProductModel product;
  const ProductEditPage({super.key, required this.product});

  @override
  State<ProductEditPage> createState() => _ProductEditPageState();
}

class _ProductEditPageState extends State<ProductEditPage> {
  final nameC = TextEditingController();
  final descC = TextEditingController();
  final priceC = TextEditingController();

  String kategori = '';
  XFile? selectedImage;

  final picker = ImagePicker();

  final List<String> categories = [
    'makanan',
    'minuman',
    'fashion',
    'kerajinan',
    'jasa',
  ];

  @override
  void initState() {
    super.initState();
    nameC.text = widget.product.name;
    descC.text = widget.product.description;
    priceC.text = widget.product.price.toStringAsFixed(0);
    kategori = (widget.product.kategori ?? categories.first).toLowerCase();
    if (kategori.isEmpty) kategori = categories.first;
  }

  @override
  void dispose() {
    nameC.dispose();
    descC.dispose();
    priceC.dispose();
    super.dispose();
  }

  Future<void> pickImage() async {
    final img = await picker.pickImage(source: ImageSource.gallery);
    if (img != null) {
      setState(() => selectedImage = img);
    }
  }

  // ✅ helper full url kalau backend kadang kasih relative
  String? resolveImageUrl(String? url) {
    if (url == null || url.trim().isEmpty) return null;
    final u = url.trim();
    if (u.startsWith("http://") || u.startsWith("https://")) return u;
    if (u.startsWith("/")) return "http://127.0.0.1:8000$u";
    return "http://127.0.0.1:8000/$u";
  }

  // ✅ helper card soft
  Widget softCard({required Widget child, EdgeInsets padding = const EdgeInsets.all(16)}) {
    return Container(
      padding: padding,
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(18),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withOpacity(0.06),
            blurRadius: 18,
            offset: const Offset(0, 10),
          )
        ],
      ),
      child: child,
    );
  }

  Future<void> submit(ProductProvider prov) async {
    final name = nameC.text.trim();
    final desc = descC.text.trim();
    final price = double.tryParse(priceC.text.trim()) ?? 0;

    if (name.isEmpty || desc.isEmpty || price <= 0 || kategori.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text("❗ Semua field wajib diisi dengan benar")),
      );
      return;
    }

    final ok = await prov.updateProductWithImage(
      productId: widget.product.id,
      name: name,
      description: desc,
      price: price,
      kategori: kategori,
      imageFile: selectedImage,
    );

    if (!mounted) return;

    if (!ok) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text(prov.errorMessage ?? "Gagal update")),
      );
    } else {
      Navigator.pop(context, true);
    }
  }

  @override
  Widget build(BuildContext context) {
    final prov = context.watch<ProductProvider>();

    final oldImgUrl = resolveImageUrl(widget.product.imageUrl);

    return Scaffold(
      appBar: AppBar(title: const Text("Edit Produk")),
      body: SafeArea(
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(18),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(
                "Edit produk ✏️",
                style: Theme.of(context).textTheme.titleLarge,
              ),
              const SizedBox(height: 6),
              Text(
                "Perbarui data produk kamu dengan cepat",
                style: Theme.of(context).textTheme.bodySmall,
              ),
              const SizedBox(height: 18),

              // ✅ Preview gambar
              softCard(
                padding: const EdgeInsets.all(12),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      "Foto Produk 📷",
                      style: TextStyle(fontWeight: FontWeight.w800),
                    ),
                    const SizedBox(height: 10),
                    ClipRRect(
                      borderRadius: BorderRadius.circular(16),
                      child: Builder(
                        builder: (_) {
                          // ✅ kalau user pilih gambar baru
                          if (selectedImage != null) {
                            return kIsWeb
                                ? Image.network(
                                    selectedImage!.path,
                                    height: 200,
                                    width: double.infinity,
                                    fit: BoxFit.cover,
                                  )
                                : Image.file(
                                    File(selectedImage!.path),
                                    height: 200,
                                    width: double.infinity,
                                    fit: BoxFit.cover,
                                  );
                          }

                          // ✅ kalau belum pilih, tampilkan gambar lama
                          if (oldImgUrl != null) {
                            return Image.network(
                              oldImgUrl,
                              height: 200,
                              width: double.infinity,
                              fit: BoxFit.cover,
                              errorBuilder: (_, __, ___) {
                                return Container(
                                  height: 200,
                                  color: Colors.grey.shade100,
                                  child: const Center(child: Icon(Icons.broken_image, size: 42)),
                                );
                              },
                            );
                          }

                          // ✅ kalau tidak ada gambar
                          return Container(
                            height: 200,
                            width: double.infinity,
                            color: Colors.grey.shade100,
                            child: const Center(child: Text("Tidak ada gambar")),
                          );
                        },
                      ),
                    ),
                    const SizedBox(height: 12),

                    SizedBox(
                      width: double.infinity,
                      child: OutlinedButton.icon(
                        onPressed: prov.isLoading ? null : pickImage,
                        icon: const Icon(Icons.image_outlined),
                        label: Text(selectedImage == null ? "Pilih / Ganti Gambar" : "Ganti Gambar Lagi"),
                      ),
                    ),
                  ],
                ),
              ),

              const SizedBox(height: 16),

              // ✅ Form
              softCard(
                child: Column(
                  children: [
                    TextField(
                      controller: nameC,
                      enabled: !prov.isLoading,
                      decoration: const InputDecoration(
                        labelText: "Nama Produk",
                        prefixIcon: Icon(Icons.shopping_bag_outlined),
                      ),
                    ),
                    const SizedBox(height: 12),

                    TextField(
                      controller: priceC,
                      enabled: !prov.isLoading,
                      keyboardType: TextInputType.number,
                      decoration: const InputDecoration(
                        labelText: "Harga",
                        prefixIcon: Icon(Icons.payments_outlined),
                      ),
                    ),
                    const SizedBox(height: 12),

                    DropdownButtonFormField<String>(
                      value: kategori.isEmpty ? categories.first : kategori,
                      items: categories
                          .map((e) => DropdownMenuItem(
                                value: e,
                                child: Text(e.toUpperCase()),
                              ))
                          .toList(),
                      onChanged: prov.isLoading ? null : (v) => setState(() => kategori = v ?? ''),
                      decoration: const InputDecoration(
                        labelText: "Kategori",
                        prefixIcon: Icon(Icons.category_outlined),
                      ),
                    ),
                    const SizedBox(height: 12),

                    TextField(
                      controller: descC,
                      enabled: !prov.isLoading,
                      maxLines: 4,
                      decoration: const InputDecoration(
                        labelText: "Deskripsi",
                        prefixIcon: Icon(Icons.description_outlined),
                      ),
                    ),
                  ],
                ),
              ),

              const SizedBox(height: 18),

              // ✅ Submit
              SizedBox(
                width: double.infinity,
                height: 52,
                child: ElevatedButton.icon(
                  onPressed: prov.isLoading ? null : () => submit(prov),
                  icon: prov.isLoading
                      ? const SizedBox(
                          width: 20,
                          height: 20,
                          child: CircularProgressIndicator(strokeWidth: 2),
                        )
                      : const Icon(Icons.save_outlined),
                  label: Text(prov.isLoading ? "Menyimpan..." : "Simpan Perubahan"),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
