import 'package:flutter/material.dart';
import 'package:flutter_bloc/flutter_bloc.dart';
import '../bloc/kontak_cubit.dart';

/// Screen Bantuan & FAQ dengan Form Kontak Admin
///
/// Screen ini menampilkan:
/// 1. FAQ (Frequently Asked Questions) - Pertanyaan umum
/// 2. Form Kontak Admin - Untuk mengirim pesan ke tim support
///
/// Integrasi API:
/// - POST /api/kontak untuk mengirim pesan
/// - Menggunakan KontakCubit untuk state management
class BantuanScreen extends StatefulWidget {
  const BantuanScreen({super.key});

  @override
  State<BantuanScreen> createState() => _BantuanScreenState();
}

class _BantuanScreenState extends State<BantuanScreen> {
  // Controllers untuk form input
  // Menggunakan TextEditingController agar bisa clear setelah sukses
  final _namaController = TextEditingController();
  final _emailController = TextEditingController();
  final _subjectController = TextEditingController();
  final _pesanController = TextEditingController();

  // Form key untuk validasi
  final _formKey = GlobalKey<FormState>();

  @override
  void dispose() {
    // Dispose controllers untuk menghindari memory leak
    _namaController.dispose();
    _emailController.dispose();
    _subjectController.dispose();
    _pesanController.dispose();
    super.dispose();
  }

  /// Clear semua form field setelah berhasil kirim
  void _clearForm() {
    _namaController.clear();
    _emailController.clear();
    _subjectController.clear();
    _pesanController.clear();
  }

  @override
  Widget build(BuildContext context) {
    final List<Map<String, String>> faqs = [
      {
        "question": "Bagaimana cara membuat laporan pungli?",
        "answer":
            "Buka menu 'Laporan', klik tombol '+' atau 'Buat Laporan Baru'. Isi kolom judul, lokasi, dan kronologi kejadian dengan detail. Pastikan informasi akurat agar membantu penyelidikan. Klik 'Kirim' untuk mengirimkan laporan.",
      },
      {
        "question": "Apakah identitas saya aman?",
        "answer":
            "Ya, semua laporan dijaga kerahasiaannya. Anda bisa melaporkan secara anonim. Sistem enkripsi kami menjamin data Anda tidak diakses oleh pihak yang tidak berwenang.",
      },
      {
        "question": "Berapa lama proses penyelidikan?",
        "answer":
            "Waktu penyelidikan tergantung kompleksitas kasus, biasanya 2-4 minggu. Anda bisa memantau perkembangan laporan di menu 'Riwayat Aktivitas' dengan update status real-time.",
      },
      {
        "question": "Apa saja jenis pungli yang bisa dilaporkan?",
        "answer":
            "Semua jenis pungutan liar bisa dilaporkan: pungli layanan publik (KTP, SIM), parkir liar, sekolah, perizinan usaha, dan lainnya.",
      },
      {
        "question": "Bagaimana jika saya lupa password?",
        "answer":
            "Anda bisa reset password melalui menu 'Edit Profil' atau 'Pengaturan Akun'. Pilih 'Lupa Password' dan ikuti instruksi yang dikirim ke email Anda.",
      },
    ];

    return Scaffold(
      backgroundColor: const Color(0xFFF6F6F6),
      appBar: AppBar(
        title: const Text(
          "Bantuan & FAQ",
          style: TextStyle(fontWeight: FontWeight.bold, color: Colors.white),
        ),
        backgroundColor: const Color(0xFF163172),
        elevation: 0,
        centerTitle: true,
        iconTheme: const IconThemeData(color: Colors.white),
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(20),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Container(
              width: double.infinity,
              padding: const EdgeInsets.all(20),
              decoration: BoxDecoration(
                gradient: const LinearGradient(
                  colors: [Color(0xFF1E56A0), Color(0xFF163172)],
                  begin: Alignment.topLeft,
                  end: Alignment.bottomRight,
                ),
                borderRadius: BorderRadius.circular(20),
              ),
              child: const Column(
                children: [
                  Icon(Icons.help_center, color: Colors.white, size: 50),
                  SizedBox(height: 10),
                  Text(
                    "Pusat Bantuan & FAQ",
                    textAlign: TextAlign.center,
                    style: TextStyle(
                      color: Colors.white,
                      fontSize: 18,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                  SizedBox(height: 8),
                  Text(
                    "Temukan jawaban atas pertanyaan Anda",
                    textAlign: TextAlign.center,
                    style: TextStyle(color: Colors.white70, fontSize: 12),
                  ),
                ],
              ),
            ),
            const SizedBox(height: 25),
            const Text(
              "Pertanyaan Umum",
              style: TextStyle(
                fontSize: 16,
                fontWeight: FontWeight.bold,
                color: Color(0xFF163172),
              ),
            ),
            const SizedBox(height: 15),
            ...faqs.map(
              (faq) => Container(
                margin: const EdgeInsets.only(bottom: 12),
                decoration: BoxDecoration(
                  color: Colors.white,
                  borderRadius: BorderRadius.circular(15),
                  boxShadow: [
                    BoxShadow(
                      color: Colors.grey.withOpacity(0.1),
                      blurRadius: 10,
                      offset: const Offset(0, 4),
                    ),
                  ],
                ),
                child: Theme(
                  data: Theme.of(
                    context,
                  ).copyWith(dividerColor: Colors.transparent),
                  child: ExpansionTile(
                    title: Text(
                      faq["question"]!,
                      style: const TextStyle(
                        fontSize: 13,
                        fontWeight: FontWeight.bold,
                        color: Color(0xFF163172),
                      ),
                    ),
                    leading: const Icon(
                      Icons.help_outline,
                      color: Color(0xFF1E56A0),
                      size: 20,
                    ),
                    children: [
                      Padding(
                        padding: const EdgeInsets.fromLTRB(20, 0, 20, 20),
                        child: SizedBox(
                          width: double.infinity,
                          child: Text(
                            faq["answer"]!,
                            style: TextStyle(
                              fontSize: 13,
                              color: Colors.grey[700],
                              height: 1.6,
                            ),
                            textAlign: TextAlign.left,
                          ),
                        ),
                      ),
                    ],
                  ),
                ),
              ),
            ),
            const SizedBox(height: 30),
            const Text(
              "Hubungi Kami",
              style: TextStyle(
                fontSize: 16,
                fontWeight: FontWeight.bold,
                color: Color(0xFF163172),
              ),
            ),
            const SizedBox(height: 15),
            // BlocProvider untuk KontakCubit
            // Menyediakan state management untuk form kontak
            BlocProvider(
              create: (_) => KontakCubit(),
              child: BlocConsumer<KontakCubit, KontakState>(
                // Listener untuk menangani side effects (snackbar, clear form)
                listener: (context, state) {
                  if (state is KontakSuccess) {
                    // Tampilkan snackbar sukses
                    ScaffoldMessenger.of(context).showSnackBar(
                      SnackBar(
                        content: Row(
                          children: [
                            const Icon(Icons.check_circle, color: Colors.white),
                            const SizedBox(width: 8),
                            Expanded(child: Text(state.message)),
                          ],
                        ),
                        backgroundColor: Colors.green,
                        behavior: SnackBarBehavior.floating,
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(10),
                        ),
                      ),
                    );
                    // Clear form setelah sukses
                    _clearForm();
                    // Reset state cubit
                    context.read<KontakCubit>().reset();
                  } else if (state is KontakError) {
                    // Tampilkan snackbar error
                    ScaffoldMessenger.of(context).showSnackBar(
                      SnackBar(
                        content: Row(
                          children: [
                            const Icon(Icons.error, color: Colors.white),
                            const SizedBox(width: 8),
                            Expanded(child: Text(state.error)),
                          ],
                        ),
                        backgroundColor: Colors.red,
                        behavior: SnackBarBehavior.floating,
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(10),
                        ),
                      ),
                    );
                  }
                },
                // Builder untuk membangun UI berdasarkan state
                builder: (context, state) {
                  final isLoading = state is KontakLoading;

                  return Container(
                    padding: const EdgeInsets.all(20),
                    decoration: BoxDecoration(
                      color: Colors.white,
                      borderRadius: BorderRadius.circular(15),
                      boxShadow: [
                        BoxShadow(
                          color: Colors.grey.withOpacity(0.1),
                          blurRadius: 10,
                          offset: const Offset(0, 4),
                        ),
                      ],
                    ),
                    child: Form(
                      key: _formKey,
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          const Text(
                            "Isi form di bawah dan tim kami akan merespons dalam 24 jam",
                            style: TextStyle(fontSize: 12, color: Colors.grey),
                          ),
                          const SizedBox(height: 15),
                          // Field Nama
                          TextFormField(
                            controller: _namaController,
                            enabled: !isLoading,
                            decoration: InputDecoration(
                              labelText: "Nama Anda",
                              prefixIcon: const Icon(
                                Icons.person,
                                color: Color(0xFF1E56A0),
                              ),
                              border: OutlineInputBorder(
                                borderRadius: BorderRadius.circular(10),
                              ),
                              filled: true,
                              fillColor: const Color(0xFFF6F6F6),
                            ),
                            validator: (value) {
                              if (value == null || value.isEmpty) {
                                return 'Nama tidak boleh kosong';
                              }
                              return null;
                            },
                          ),
                          const SizedBox(height: 12),
                          // Field Email
                          TextFormField(
                            controller: _emailController,
                            enabled: !isLoading,
                            keyboardType: TextInputType.emailAddress,
                            decoration: InputDecoration(
                              labelText: "Email",
                              prefixIcon: const Icon(
                                Icons.email,
                                color: Color(0xFF1E56A0),
                              ),
                              border: OutlineInputBorder(
                                borderRadius: BorderRadius.circular(10),
                              ),
                              filled: true,
                              fillColor: const Color(0xFFF6F6F6),
                            ),
                            validator: (value) {
                              if (value == null || value.isEmpty) {
                                return 'Email tidak boleh kosong';
                              }
                              // Validasi format email
                              if (!RegExp(
                                r'^[^@]+@[^@]+\.[^@]+',
                              ).hasMatch(value)) {
                                return 'Format email tidak valid';
                              }
                              return null;
                            },
                          ),
                          const SizedBox(height: 12),
                          // Field Subject
                          TextFormField(
                            controller: _subjectController,
                            enabled: !isLoading,
                            decoration: InputDecoration(
                              labelText: "Subjek",
                              prefixIcon: const Icon(
                                Icons.subject,
                                color: Color(0xFF1E56A0),
                              ),
                              border: OutlineInputBorder(
                                borderRadius: BorderRadius.circular(10),
                              ),
                              filled: true,
                              fillColor: const Color(0xFFF6F6F6),
                            ),
                            validator: (value) {
                              if (value == null || value.isEmpty) {
                                return 'Subjek tidak boleh kosong';
                              }
                              return null;
                            },
                          ),
                          const SizedBox(height: 12),
                          // Field Pesan
                          TextFormField(
                            controller: _pesanController,
                            enabled: !isLoading,
                            maxLines: 3,
                            decoration: InputDecoration(
                              labelText: "Pesan",
                              alignLabelWithHint: true,
                              prefixIcon: const Padding(
                                padding: EdgeInsets.only(bottom: 50),
                                child: Icon(
                                  Icons.message,
                                  color: Color(0xFF1E56A0),
                                ),
                              ),
                              border: OutlineInputBorder(
                                borderRadius: BorderRadius.circular(10),
                              ),
                              filled: true,
                              fillColor: const Color(0xFFF6F6F6),
                            ),
                            validator: (value) {
                              if (value == null || value.isEmpty) {
                                return 'Pesan tidak boleh kosong';
                              }
                              return null;
                            },
                          ),
                          const SizedBox(height: 15),
                          // Tombol Kirim
                          SizedBox(
                            width: double.infinity,
                            height: 45,
                            child: ElevatedButton(
                              style: ElevatedButton.styleFrom(
                                backgroundColor: const Color(0xFF1E56A0),
                                shape: RoundedRectangleBorder(
                                  borderRadius: BorderRadius.circular(10),
                                ),
                                // Disable button saat loading
                                disabledBackgroundColor: Colors.grey[400],
                              ),
                              onPressed: isLoading
                                  ? null
                                  : () {
                                      // Validasi form sebelum kirim
                                      if (_formKey.currentState!.validate()) {
                                        // Panggil cubit untuk kirim pesan
                                        context.read<KontakCubit>().kirimPesan(
                                          nama: _namaController.text.trim(),
                                          email: _emailController.text.trim(),
                                          subject: _subjectController.text
                                              .trim(),
                                          message: _pesanController.text.trim(),
                                        );
                                      }
                                    },
                              child: isLoading
                                  ? const SizedBox(
                                      width: 20,
                                      height: 20,
                                      child: CircularProgressIndicator(
                                        strokeWidth: 2,
                                        valueColor:
                                            AlwaysStoppedAnimation<Color>(
                                              Colors.white,
                                            ),
                                      ),
                                    )
                                  : const Text(
                                      "Kirim Pesan",
                                      style: TextStyle(
                                        color: Colors.white,
                                        fontWeight: FontWeight.bold,
                                      ),
                                    ),
                            ),
                          ),
                        ],
                      ),
                    ),
                  );
                },
              ),
            ),
            const SizedBox(height: 20),
          ],
        ),
      ),
    );
  }
}
