import 'package:flutter/material.dart';
import 'package:provider/provider.dart';

import '../../../../core/theme/app_colors.dart';
import '../providers/product_provider.dart';
import 'product_detail_page.dart';

class ProductsPage extends StatefulWidget {
  const ProductsPage({super.key});

  @override
  State<ProductsPage> createState() => _ProductsPageState();
}

class _ProductsPageState extends State<ProductsPage> {
  final searchC = TextEditingController();
  final scrollC = ScrollController();

  final List<String> categories = [
    '',
    'makanan',
    'minuman',
    'fashion',
    'kerajinan',
    'jasa',
  ];

  @override
  void initState() {
    super.initState();

    Future.microtask(() {
      context.read<ProductProvider>().refreshProducts();
    });

    scrollC.addListener(() {
      final prov = context.read<ProductProvider>();
      if (scrollC.position.pixels >= scrollC.position.maxScrollExtent - 200) {
        prov.loadMore();
      }
    });
  }

  @override
  void dispose() {
    searchC.dispose();
    scrollC.dispose();
    super.dispose();
  }

  Color get _chipBg => AppColors.secondary.withOpacity(0.45);

  Widget _chip(String label, bool selected, VoidCallback onTap) {
    return InkWell(
      borderRadius: BorderRadius.circular(999),
      onTap: onTap,
      child: Container(
        margin: const EdgeInsets.only(right: 8),
        padding: const EdgeInsets.symmetric(horizontal: 13, vertical: 8),
        decoration: BoxDecoration(
          color: selected ? AppColors.primary : _chipBg,
          borderRadius: BorderRadius.circular(999),
          border: Border.all(
            color: selected ? AppColors.primary : AppColors.border,
          ),
        ),
        child: Text(
          label,
          style: TextStyle(
            fontSize: 12,
            fontWeight: FontWeight.w800,
            color: selected ? Colors.white : AppColors.text,
          ),
        ),
      ),
    );
  }

  Widget _badgeKategori(String? kategori) {
    final text = (kategori == null || kategori.trim().isEmpty) ? "-" : kategori;
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
      decoration: BoxDecoration(
        color: AppColors.secondary.withOpacity(0.55),
        borderRadius: BorderRadius.circular(999),
        border: Border.all(color: AppColors.border),
      ),
      child: Text(
        text.toUpperCase(),
        style: const TextStyle(
          fontSize: 11,
          fontWeight: FontWeight.w900,
          color: AppColors.primary,
        ),
      ),
    );
  }

  Widget _productCard(BuildContext context, dynamic p) {
    final imgUrl = p.imageUrl;

    return InkWell(
      borderRadius: BorderRadius.circular(18),
      onTap: () {
        Navigator.push(
          context,
          MaterialPageRoute(builder: (_) => ProductDetailPage(product: p)),
        );
      },
      child: Container(
        margin: const EdgeInsets.only(bottom: 12),
        padding: const EdgeInsets.all(12),
        decoration: BoxDecoration(
          color: Colors.white,
          borderRadius: BorderRadius.circular(18),
          border: Border.all(color: AppColors.border),
          boxShadow: [
            BoxShadow(
              color: Colors.black.withOpacity(0.06),
              blurRadius: 16,
              offset: const Offset(0, 10),
            ),
          ],
        ),
        child: Row(
          children: [
            ClipRRect(
              borderRadius: BorderRadius.circular(14),
              child: imgUrl == null
                  ? Container(
                      width: 84,
                      height: 84,
                      color: AppColors.secondary.withOpacity(0.6),
                      child: Icon(Icons.image_not_supported, color: AppColors.muted),
                    )
                  : Image.network(
                      imgUrl,
                      width: 84,
                      height: 84,
                      fit: BoxFit.cover,
                      errorBuilder: (_, __, ___) {
                        return Container(
                          width: 84,
                          height: 84,
                          color: AppColors.secondary.withOpacity(0.6),
                          child: Icon(Icons.broken_image, color: AppColors.muted),
                        );
                      },
                    ),
            ),
            const SizedBox(width: 12),

            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    p.name,
                    maxLines: 1,
                    overflow: TextOverflow.ellipsis,
                    style: const TextStyle(
                      fontWeight: FontWeight.w900,
                      fontSize: 15,
                      color: AppColors.text,
                    ),
                  ),
                  const SizedBox(height: 5),
                  Text(
                    "Rp ${p.price.toStringAsFixed(0)}",
                    style: const TextStyle(
                      fontWeight: FontWeight.w900,
                      fontSize: 14,
                      color: AppColors.primary,
                    ),
                  ),
                  const SizedBox(height: 8),
                  _badgeKategori(p.kategori),
                ],
              ),
            ),

            const SizedBox(width: 8),
            Icon(Icons.arrow_forward_ios, size: 16, color: AppColors.muted),
          ],
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    final prov = context.watch<ProductProvider>();

    return Scaffold(
      floatingActionButton: FloatingActionButton.extended(
        backgroundColor: AppColors.primary,
        foregroundColor: Colors.white,
        onPressed: () async {
          final result = await Navigator.pushNamed(context, "/products/create");
          if (result == true) {
            await prov.refreshProducts();
          }
        },
        icon: const Icon(Icons.add),
        label: const Text("Tambah"),
      ),

      // ✅ Pakai CustomScrollView biar header & list jadi 1 scroll (lebih enak di web)
      body: CustomScrollView(
        controller: scrollC,
        slivers: [
          SliverToBoxAdapter(
            child: Container(
              padding: const EdgeInsets.fromLTRB(16, 10, 16, 10), // ✅ lebih pendek
              decoration: const BoxDecoration(color: AppColors.bg),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    children: [
                      const Icon(Icons.storefront, color: AppColors.primary),
                      const SizedBox(width: 8),
                      Text(
                        "Katalog Produk",
                        style: Theme.of(context).textTheme.titleLarge,
                      ),
                    ],
                  ),
                  const SizedBox(height: 4),
                  Text(
                    "Cari produk UMKM favorit kamu",
                    style: Theme.of(context).textTheme.bodySmall,
                  ),
                  const SizedBox(height: 10),

                  TextField(
                    controller: searchC,
                    decoration: InputDecoration(
                      hintText: "Cari produk...",
                      prefixIcon: const Icon(Icons.search),
                      suffixIcon: IconButton(
                        icon: const Icon(Icons.close),
                        onPressed: () {
                          searchC.clear();
                          prov.resetFilters();
                        },
                      ),
                    ),
                    onChanged: prov.setSearch,
                    onSubmitted: prov.setSearch,
                  ),
                  const SizedBox(height: 10),

                  SizedBox(
                    height: 42,
                    child: ListView(
                      scrollDirection: Axis.horizontal,
                      children: [
                        _chip("Semua", prov.selectedKategori.isEmpty, () => prov.setKategori('')),
                        ...categories.where((e) => e.isNotEmpty).map((e) {
                          final selected = prov.selectedKategori == e;
                          return _chip(e.toUpperCase(), selected, () => prov.setKategori(e));
                        }),
                      ],
                    ),
                  ),
                ],
              ),
            ),
          ),

          // ✅ List konten
          if (prov.isLoading)
            const SliverFillRemaining(
              child: Center(child: CircularProgressIndicator()),
            )
          else if (prov.errorMessage != null)
            SliverFillRemaining(
              child: Center(
                child: Padding(
                  padding: const EdgeInsets.all(18),
                  child: Text(
                    prov.errorMessage!,
                    style: const TextStyle(color: Colors.red, fontWeight: FontWeight.w700),
                    textAlign: TextAlign.center,
                  ),
                ),
              ),
            )
          else if (prov.products.isEmpty)
            const SliverFillRemaining(
              child: Center(
                child: Padding(
                  padding: EdgeInsets.all(18),
                  child: Text(
                    "Produk tidak ditemukan.\nCoba ganti kata kunci atau kategori.",
                    textAlign: TextAlign.center,
                  ),
                ),
              ),
            )
          else
            SliverPadding(
              padding: const EdgeInsets.fromLTRB(14, 12, 14, 110),
              sliver: SliverList(
                delegate: SliverChildBuilderDelegate(
                  (context, index) {
                    final p = prov.products[index];
                    return _productCard(context, p);
                  },
                  childCount: prov.products.length,
                ),
              ),
            ),

          // ✅ Loader loadMore
          if (prov.isLoadingMore)
            const SliverToBoxAdapter(
              child: Padding(
                padding: EdgeInsets.symmetric(vertical: 18),
                child: Center(child: CircularProgressIndicator()),
              ),
            ),
        ],
      ),
    );
  }
}
