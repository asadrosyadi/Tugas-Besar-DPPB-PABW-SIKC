import 'package:flutter/material.dart';
import 'package:provider/provider.dart';

import '../../../../core/theme/app_colors.dart';
import '../providers/forum_provider.dart';

class CreatePostPage extends StatefulWidget {
  const CreatePostPage({super.key});

  @override
  State<CreatePostPage> createState() => _CreatePostPageState();
}

class _CreatePostPageState extends State<CreatePostPage> {
  final titleC = TextEditingController();
  final contentC = TextEditingController();

  @override
  void dispose() {
    titleC.dispose();
    contentC.dispose();
    super.dispose();
  }

  Widget _softCard({required Widget child}) {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(18),
        border: Border.all(color: AppColors.border),
        boxShadow: [
          BoxShadow(
            color: AppColors.shadow,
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
    final prov = context.watch<ForumProvider>();

    return Scaffold(
      appBar: AppBar(title: const Text("Buat Postingan")),
      body: Padding(
        padding: const EdgeInsets.all(18),
        child: Column(
          children: [
            _softCard(
              child: Column(
                children: [
                  TextField(
                    controller: titleC,
                    decoration: const InputDecoration(
                      labelText: "Judul",
                      prefixIcon: Icon(Icons.title),
                    ),
                  ),
                  const SizedBox(height: 12),
                  TextField(
                    controller: contentC,
                    maxLines: 7,
                    decoration: const InputDecoration(
                      labelText: "Isi Postingan",
                      prefixIcon: Icon(Icons.edit),
                      alignLabelWithHint: true,
                    ),
                  ),
                ],
              ),
            ),

            const SizedBox(height: 18),

            SizedBox(
              width: double.infinity,
              height: 52,
              child: ElevatedButton(
                onPressed: prov.isSubmitting
                    ? null
                    : () async {
                        final title = titleC.text.trim();
                        final content = contentC.text.trim();

                        if (title.isEmpty || content.isEmpty) {
                          ScaffoldMessenger.of(context).showSnackBar(
                            const SnackBar(content: Text("Judul & isi wajib diisi")),
                          );
                          return;
                        }

                        final ok = await prov.createPost(title, content);

                        if (!mounted) return;

                        if (ok) {
                          Navigator.pop(context, true);
                        } else {
                          ScaffoldMessenger.of(context).showSnackBar(
                            SnackBar(content: Text(prov.errorMessage ?? "Gagal membuat post")),
                          );
                        }
                      },
                child: prov.isSubmitting
                    ? const SizedBox(
                        height: 20,
                        width: 20,
                        child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white),
                      )
                    : const Text("Posting"),
              ),
            ),

            const SizedBox(height: 12),

            Text(
              "Pastikan postingan kamu sopan dan relevan ya 🙂",
              style: Theme.of(context).textTheme.bodySmall?.copyWith(fontWeight: FontWeight.w700),
              textAlign: TextAlign.center,
            ),
          ],
        ),
      ),
    );
  }
}
