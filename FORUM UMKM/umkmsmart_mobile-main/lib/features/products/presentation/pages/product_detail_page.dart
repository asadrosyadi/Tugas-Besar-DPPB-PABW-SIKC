import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:url_launcher/url_launcher.dart';

import '../../../../core/theme/app_colors.dart';
import '../../../auth/providers/auth_provider.dart';
import '../../../comments/presentation/providers/comment_provider.dart';
import '../../data/models/product_model.dart';
import '../../../../widgets/umkm_map.dart';
import '../providers/product_provider.dart';
import 'product_edit_page.dart';

class ProductDetailPage extends StatefulWidget {
  final ProductModel product;

  const ProductDetailPage({
    super.key,
    required this.product,
  });

  @override
  State<ProductDetailPage> createState() => _ProductDetailPageState();
}

class _ProductDetailPageState extends State<ProductDetailPage> {
  final commentC = TextEditingController();

  int? replyToCommentId;
  String? replyToUser;

  @override
  void initState() {
    super.initState();
    Future.microtask(() {
      context.read<CommentProvider>().fetchComments(widget.product.id);
    });
  }

  @override
  void dispose() {
    commentC.dispose();
    super.dispose();
  }

  String? resolveImageUrl(String? url) {
    if (url == null || url.trim().isEmpty) return null;
    final u = url.trim();
    if (u.startsWith("http://") || u.startsWith("https://")) return u;
    if (u.startsWith("/")) return "http://127.0.0.1:8000$u";
    return "http://127.0.0.1:8000/$u";
  }

  Future<void> openMaps(double lat, double lng) async {
    final uri = Uri.parse("https://www.google.com/maps/search/?api=1&query=$lat,$lng");

    if (await canLaunchUrl(uri)) {
      await launchUrl(uri, mode: LaunchMode.externalApplication);
    } else {
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text("Gagal membuka Google Maps")),
      );
    }
  }

  Future<void> confirmDelete() async {
    final confirm = await showDialog<bool>(
      context: context,
      builder: (_) => AlertDialog(
        title: const Text("Hapus Produk?"),
        content: const Text("Produk akan dihapus permanen."),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context, false),
            child: const Text("Batal"),
          ),
          ElevatedButton(
            onPressed: () => Navigator.pop(context, true),
            child: const Text("Hapus"),
          ),
        ],
      ),
    );

    if (confirm != true) return;

    final prov = context.read<ProductProvider>();
    final ok = await prov.deleteProduct(widget.product.id);

    if (!mounted) return;

    if (!ok) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text(prov.errorMessage ?? "Gagal hapus produk")),
      );
    } else {
      Navigator.pop(context, true);
    }
  }

  Widget _badgeKategori(String? kategori) {
    final text = (kategori == null || kategori.trim().isEmpty) ? "-" : kategori;
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 7),
      decoration: BoxDecoration(
        color: AppColors.secondary.withOpacity(0.6),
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

  Widget _softCard({
    required Widget child,
    EdgeInsets padding = const EdgeInsets.all(14),
  }) {
    return Container(
      padding: padding,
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
      child: child,
    );
  }

  @override
  Widget build(BuildContext context) {
    final commentProv = context.watch<CommentProvider>();
    final auth = context.watch<AuthProvider>();

    final imgUrl = resolveImageUrl(widget.product.imageUrl);

    final profile = widget.product.umkmProfile;
    final lat = double.tryParse(profile?.lat ?? "");
    final lng = double.tryParse(profile?.lng ?? "");
    final alamat = profile?.alamat ?? "-";

    // ✅ UMKM ONLY
    final bool isUmkm = (auth.user?.role ?? "").toLowerCase() == "umkm";

    return Scaffold(
      appBar: AppBar(
        title: Text(widget.product.name),
        actions: [
          if (isUmkm) ...[
            IconButton(
              tooltip: "Edit",
              icon: const Icon(Icons.edit_outlined),
              onPressed: () async {
                final result = await Navigator.push(
                  context,
                  MaterialPageRoute(builder: (_) => ProductEditPage(product: widget.product)),
                );

                if (result == true && mounted) {
                  Navigator.pop(context, true);
                }
              },
            ),
            IconButton(
              tooltip: "Hapus",
              icon: const Icon(Icons.delete_outline),
              onPressed: confirmDelete,
            ),
            const SizedBox(width: 6),
          ],
        ],
      ),
      body: SafeArea(
        child: ListView(
          padding: const EdgeInsets.fromLTRB(16, 16, 16, 120),
          children: [
            // ✅ HERO IMAGE
            Container(
              height: 230,
              decoration: BoxDecoration(
                borderRadius: BorderRadius.circular(18),
                boxShadow: [
                  BoxShadow(
                    color: Colors.black.withOpacity(0.08),
                    blurRadius: 18,
                    offset: const Offset(0, 12),
                  )
                ],
              ),
              child: ClipRRect(
                borderRadius: BorderRadius.circular(18),
                child: imgUrl != null
                    ? Image.network(
                        imgUrl,
                        width: double.infinity,
                        height: 230,
                        fit: BoxFit.cover,
                        errorBuilder: (_, __, ___) {
                          return Container(
                            color: AppColors.secondary.withOpacity(0.6),
                            child: const Center(child: Icon(Icons.broken_image, size: 50)),
                          );
                        },
                      )
                    : Container(
                        color: AppColors.secondary.withOpacity(0.6),
                        child: const Center(child: Text("Tidak ada gambar")),
                      ),
              ),
            ),

            const SizedBox(height: 18),

            // ✅ Product info
            _softCard(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(widget.product.name, style: Theme.of(context).textTheme.titleLarge),
                  const SizedBox(height: 10),

                  Row(
                    children: [
                      Text(
                        "Rp ${widget.product.price.toStringAsFixed(0)}",
                        style: const TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.w900,
                          color: AppColors.primary,
                        ),
                      ),
                      const SizedBox(width: 12),
                      _badgeKategori(widget.product.kategori),
                    ],
                  ),
                  const SizedBox(height: 12),

                  Text(
                    widget.product.description.isNotEmpty ? widget.product.description : "Tidak ada deskripsi",
                    style: const TextStyle(fontSize: 14.5, height: 1.4),
                  ),
                ],
              ),
            ),

            // ✅ MAP lokasi
            if (lat != null && lng != null) ...[
              const SizedBox(height: 14),
              _softCard(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      "Lokasi UMKM 📍",
                      style: TextStyle(fontSize: 16, fontWeight: FontWeight.w900),
                    ),
                    const SizedBox(height: 10),
                    SizedBox(height: 220, child: UmkmMap(lat: lat, lng: lng)),
                    const SizedBox(height: 10),
                    Text("Alamat: $alamat", style: const TextStyle(fontWeight: FontWeight.w600)),
                    const SizedBox(height: 12),
                    SizedBox(
                      width: double.infinity,
                      child: ElevatedButton.icon(
                        icon: const Icon(Icons.map_outlined),
                        label: const Text("Buka di Google Maps"),
                        onPressed: () => openMaps(lat, lng),
                      ),
                    ),
                  ],
                ),
              ),
            ],

            const SizedBox(height: 16),

            // ✅ Komentar Section
            _softCard(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const Text(
                    "Komentar 💬",
                    style: TextStyle(fontSize: 16, fontWeight: FontWeight.w900),
                  ),
                  const SizedBox(height: 10),

                  Builder(
                    builder: (_) {
                      if (commentProv.isLoading) {
                        return const Padding(
                          padding: EdgeInsets.symmetric(vertical: 14),
                          child: Center(child: CircularProgressIndicator()),
                        );
                      }

                      if (commentProv.errorMessage != null) {
                        return Text(
                          commentProv.errorMessage!,
                          style: const TextStyle(color: Colors.red, fontWeight: FontWeight.w700),
                        );
                      }

                      if (commentProv.comments.isEmpty) {
                        return const Padding(
                          padding: EdgeInsets.symmetric(vertical: 10),
                          child: Text(
                            "Belum ada komentar.",
                            style: TextStyle(fontWeight: FontWeight.w700),
                          ),
                        );
                      }

                      return ListView.builder(
                        shrinkWrap: true,
                        physics: const NeverScrollableScrollPhysics(),
                        itemCount: commentProv.comments.length,
                        itemBuilder: (context, i) {
                          final c = commentProv.comments[i];

                          return Container(
                            margin: const EdgeInsets.only(bottom: 10),
                            padding: const EdgeInsets.all(12),
                            decoration: BoxDecoration(
                              color: AppColors.secondary.withOpacity(0.35),
                              borderRadius: BorderRadius.circular(16),
                              border: Border.all(color: AppColors.border),
                            ),
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Text(
                                  c.userName,
                                  style: const TextStyle(fontWeight: FontWeight.w900),
                                ),
                                const SizedBox(height: 6),
                                Text(c.content, style: const TextStyle(height: 1.35)),
                                Align(
                                  alignment: Alignment.centerLeft,
                                  child: TextButton(
                                    onPressed: () {
                                      setState(() {
                                        replyToCommentId = c.id;
                                        replyToUser = c.userName;
                                      });
                                    },
                                    child: const Text("Balas"),
                                  ),
                                ),
                              ],
                            ),
                          );
                        },
                      );
                    },
                  ),

                  const SizedBox(height: 10),

                  if (replyToCommentId != null)
                    Container(
                      padding: const EdgeInsets.all(10),
                      margin: const EdgeInsets.only(bottom: 10),
                      decoration: BoxDecoration(
                        color: AppColors.primary.withOpacity(0.08),
                        borderRadius: BorderRadius.circular(14),
                        border: Border.all(color: AppColors.border),
                      ),
                      child: Row(
                        children: [
                          Expanded(
                            child: Text(
                              "Membalas: $replyToUser",
                              style: const TextStyle(fontWeight: FontWeight.w800),
                            ),
                          ),
                          TextButton(
                            onPressed: () {
                              setState(() {
                                replyToCommentId = null;
                                replyToUser = null;
                              });
                            },
                            child: const Text("Batal"),
                          ),
                        ],
                      ),
                    ),

                  Row(
                    children: [
                      Expanded(
                        child: TextField(
                          controller: commentC,
                          decoration: InputDecoration(
                            hintText: replyToCommentId != null ? "Tulis balasan..." : "Tulis komentar...",
                          ),
                        ),
                      ),
                      const SizedBox(width: 8),
                      Container(
                        decoration: BoxDecoration(
                          color: AppColors.primary,
                          borderRadius: BorderRadius.circular(14),
                        ),
                        child: IconButton(
                          icon: const Icon(Icons.send, color: Colors.white),
                          onPressed: () async {
                            final text = commentC.text.trim();
                            if (text.isEmpty) return;

                            await commentProv.postComment(
                              widget.product.id,
                              text,
                              parentId: replyToCommentId,
                            );

                            if (!mounted) return;

                            if (commentProv.errorMessage != null) {
                              ScaffoldMessenger.of(context).showSnackBar(
                                SnackBar(content: Text(commentProv.errorMessage!)),
                              );
                            } else {
                              commentC.clear();
                              setState(() {
                                replyToCommentId = null;
                                replyToUser = null;
                              });
                            }
                          },
                        ),
                      ),
                    ],
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }
}
