import 'dart:io';

import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import 'package:image_picker/image_picker.dart';
import 'package:provider/provider.dart';

import '../providers/product_provider.dart';

class CreateProductPage extends StatefulWidget {
  const CreateProductPage({super.key});

  @override
  State<CreateProductPage> createState() => _CreateProductPageState();
}

class _CreateProductPageState extends State<CreateProductPage> {
  final _formKey = GlobalKey<FormState>();

  final nameC = TextEditingController();
  final descC = TextEditingController();
  final priceC = TextEditingController();

  String selectedCategory = "makanan";
  final categories = const ["makanan", "minuman", "snack", "lainnya"];

  XFile? selectedImage;
  final picker = ImagePicker();

  @override
  void dispose() {
    nameC.dispose();
    descC.dispose();
    priceC.dispose();
    super.dispose();
  }

  Future<void> pickImage() async {
    final XFile? image = await picker.pickImage(source: ImageSource.gallery);
    if (image != null) {
      setState(() => selectedImage = image);
    }
  }

  Future<void> submit() async {
    final prov = context.read<ProductProvider>();
    if (!_formKey.currentState!.validate()) return;

    final name = nameC.text.trim();
    final desc = descC.text.trim();
    final price = double.tryParse(priceC.text.trim()) ?? 0;

    final success = await prov.createProductWithImage(
      name: name,
      description: desc,
      price: price,
      imageFile: selectedImage,
      kategori: selectedCategory,
    );

    if (!mounted) return;

    if (success) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text("✅ Produk berhasil dibuat")),
      );
      Navigator.pop(context, true);
    } else {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text("❌ Gagal: ${prov.errorMessage ?? 'Unknown error'}")),
      );
    }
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

  @override
  Widget build(BuildContext context) {
    final prov = context.watch<ProductProvider>();

    return Scaffold(
      appBar: AppBar(title: const Text("Tambah Produk")),
      body: SafeArea(
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(18),
          child: Form(
            key: _formKey,
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  "Produk baru ✨",
                  style: Theme.of(context).textTheme.titleLarge,
                ),
                const SizedBox(height: 6),
                Text(
                  "Isi form sederhana ini untuk menambahkan produk UMKM kamu",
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
                        child: selectedImage != null
                            ? (kIsWeb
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
                                  ))
                            : Container(
                                height: 200,
                                width: double.infinity,
                                color: Colors.grey.shade100,
                                child: const Center(
                                  child: Text("Belum pilih gambar"),
                                ),
                              ),
                      ),
                      const SizedBox(height: 12),

                      SizedBox(
                        width: double.infinity,
                        child: OutlinedButton.icon(
                          onPressed: prov.isLoading ? null : pickImage,
                          icon: const Icon(Icons.image_outlined),
                          label: const Text("Pilih Gambar"),
                        ),
                      ),
                    ],
                  ),
                ),

                const SizedBox(height: 16),

                // ✅ Form input
                softCard(
                  child: Column(
                    children: [
                      TextFormField(
                        controller: nameC,
                        enabled: !prov.isLoading,
                        decoration: const InputDecoration(
                          labelText: "Nama Produk",
                          prefixIcon: Icon(Icons.shopping_bag_outlined),
                        ),
                        validator: (v) {
                          if (v == null || v.trim().isEmpty) return "Nama wajib diisi";
                          return null;
                        },
                      ),
                      const SizedBox(height: 12),

                      TextFormField(
                        controller: descC,
                        enabled: !prov.isLoading,
                        maxLines: 3,
                        decoration: const InputDecoration(
                          labelText: "Deskripsi",
                          prefixIcon: Icon(Icons.description_outlined),
                        ),
                        validator: (v) {
                          if (v == null || v.trim().isEmpty) return "Deskripsi wajib diisi";
                          return null;
                        },
                      ),
                      const SizedBox(height: 12),

                      TextFormField(
                        controller: priceC,
                        enabled: !prov.isLoading,
                        keyboardType: TextInputType.number,
                        decoration: const InputDecoration(
                          labelText: "Harga",
                          prefixIcon: Icon(Icons.payments_outlined),
                        ),
                        validator: (v) {
                          if (v == null || v.trim().isEmpty) return "Harga wajib diisi";
                          final parsed = double.tryParse(v.trim());
                          if (parsed == null) return "Harga harus angka";
                          if (parsed <= 0) return "Harga harus > 0";
                          return null;
                        },
                      ),
                      const SizedBox(height: 12),

                      DropdownButtonFormField<String>(
                        value: selectedCategory,
                        decoration: const InputDecoration(
                          labelText: "Kategori",
                          prefixIcon: Icon(Icons.category_outlined),
                        ),
                        items: categories
                            .map((e) => DropdownMenuItem(value: e, child: Text(e.toUpperCase())))
                            .toList(),
                        onChanged: prov.isLoading
                            ? null
                            : (val) {
                                if (val != null) setState(() => selectedCategory = val);
                              },
                      ),
                    ],
                  ),
                ),

                const SizedBox(height: 18),

                // ✅ submit button
                SizedBox(
                  width: double.infinity,
                  height: 52,
                  child: ElevatedButton.icon(
                    onPressed: prov.isLoading ? null : submit,
                    icon: prov.isLoading
                        ? const SizedBox(
                            height: 20,
                            width: 20,
                            child: CircularProgressIndicator(strokeWidth: 2),
                          )
                        : const Icon(Icons.save_outlined),
                    label: Text(prov.isLoading ? "Menyimpan..." : "Simpan Produk"),
                  ),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }
}
