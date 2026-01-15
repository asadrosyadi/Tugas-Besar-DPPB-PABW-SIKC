import 'package:flutter/material.dart';
import 'package:provider/provider.dart';

import '../../../../core/theme/app_colors.dart';
import '../../providers/auth_provider.dart';

class RegisterPage extends StatefulWidget {
  const RegisterPage({super.key});

  @override
  State<RegisterPage> createState() => _RegisterPageState();
}

class _RegisterPageState extends State<RegisterPage> {
  final nameC = TextEditingController();
  final emailC = TextEditingController();
  final passC = TextEditingController();

  String selectedRole = "mahasiswa";
  bool hidePass = true;

  @override
  void dispose() {
    nameC.dispose();
    emailC.dispose();
    passC.dispose();
    super.dispose();
  }

  Widget _softCard({required Widget child}) {
    return Container(
      padding: const EdgeInsets.all(18),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(22),
        border: Border.all(color: AppColors.border),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withOpacity(0.06),
            blurRadius: 18,
            offset: const Offset(0, 10),
          ),
        ],
      ),
      child: child,
    );
  }

  @override
  Widget build(BuildContext context) {
    final auth = context.watch<AuthProvider>();

    return Scaffold(
      body: SafeArea(
        child: LayoutBuilder(
          builder: (context, constraints) {
            return SingleChildScrollView(
              padding: const EdgeInsets.all(18),
              child: ConstrainedBox(
                constraints: BoxConstraints(minHeight: constraints.maxHeight),
                child: Center(
                  child: ConstrainedBox(
                    constraints: const BoxConstraints(maxWidth: 520),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.stretch,
                      mainAxisAlignment: MainAxisAlignment.center,
                      children: [
                        // ✅ Banner
                        ClipRRect(
                          borderRadius: BorderRadius.circular(18),
                          child: SizedBox(
                            height: 150,
                            child: Stack(
                              fit: StackFit.expand,
                              children: [
                                Image.asset(
                                  "assets/images/umkmtelkom_university.jpeg",
                                  fit: BoxFit.cover,
                                ),
                                Container(
                                  decoration: BoxDecoration(
                                    gradient: LinearGradient(
                                      colors: [
                                        AppColors.primary.withOpacity(0.85),
                                        AppColors.primary.withOpacity(0.25),
                                      ],
                                      begin: Alignment.bottomLeft,
                                      end: Alignment.topRight,
                                    ),
                                  ),
                                ),
                                const Positioned(
                                  left: 16,
                                  bottom: 16,
                                  child: Text(
                                    "Create Account ✨",
                                    style: TextStyle(
                                      color: Colors.white,
                                      fontSize: 22,
                                      fontWeight: FontWeight.w900,
                                    ),
                                  ),
                                ),
                              ],
                            ),
                          ),
                        ),

                        const SizedBox(height: 16),

                        // ✅ Card Form
                        _softCard(
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              const Text(
                                "Buat akun baru",
                                style: TextStyle(
                                  fontSize: 16,
                                  fontWeight: FontWeight.w900,
                                  color: AppColors.text,
                                ),
                              ),
                              const SizedBox(height: 6),
                              Text(
                                "Pilih role & lengkapi data kamu.",
                                style: TextStyle(
                                  fontSize: 13,
                                  color: AppColors.muted,
                                  fontWeight: FontWeight.w600,
                                ),
                              ),
                              const SizedBox(height: 18),

                              TextField(
                                controller: nameC,
                                decoration: const InputDecoration(
                                  labelText: "Nama",
                                  prefixIcon: Icon(Icons.person_outline),
                                ),
                              ),
                              const SizedBox(height: 12),

                              TextField(
                                controller: emailC,
                                keyboardType: TextInputType.emailAddress,
                                decoration: const InputDecoration(
                                  labelText: "Email",
                                  prefixIcon: Icon(Icons.email_outlined),
                                ),
                              ),
                              const SizedBox(height: 12),

                              TextField(
                                controller: passC,
                                obscureText: hidePass,
                                decoration: InputDecoration(
                                  labelText: "Password",
                                  prefixIcon: const Icon(Icons.lock_outline),
                                  suffixIcon: IconButton(
                                    icon: Icon(hidePass ? Icons.visibility_off : Icons.visibility),
                                    onPressed: () => setState(() => hidePass = !hidePass),
                                  ),
                                ),
                              ),
                              const SizedBox(height: 12),

                              DropdownButtonFormField<String>(
                                value: selectedRole,
                                items: const [
                                  DropdownMenuItem(
                                    value: "mahasiswa",
                                    child: Text("Mahasiswa (Pembeli)"),
                                  ),
                                  DropdownMenuItem(
                                    value: "umkm",
                                    child: Text("UMKM (Penjual)"),
                                  ),
                                ],
                                onChanged: (val) {
                                  if (val != null) setState(() => selectedRole = val);
                                },
                                decoration: const InputDecoration(
                                  labelText: "Daftar sebagai",
                                  prefixIcon: Icon(Icons.badge_outlined),
                                ),
                              ),

                              const SizedBox(height: 14),

                              if (auth.errorMessage != null)
                                Container(
                                  width: double.infinity,
                                  padding: const EdgeInsets.all(12),
                                  decoration: BoxDecoration(
                                    color: AppColors.secondary.withOpacity(0.6),
                                    borderRadius: BorderRadius.circular(14),
                                    border: Border.all(color: AppColors.border),
                                  ),
                                  child: Text(
                                    auth.errorMessage!,
                                    style: TextStyle(
                                      color: AppColors.primary,
                                      fontWeight: FontWeight.w800,
                                      fontSize: 12.5,
                                    ),
                                  ),
                                ),

                              const SizedBox(height: 14),

                              SizedBox(
                                width: double.infinity,
                                height: 52,
                                child: ElevatedButton(
                                  onPressed: auth.isLoading
                                      ? null
                                      : () async {
                                          final navigator = Navigator.of(context);
                                          final messenger = ScaffoldMessenger.of(context);

                                          final ok = await auth.register(
                                            nameC.text.trim(),
                                            emailC.text.trim(),
                                            passC.text.trim(),
                                            role: selectedRole,
                                          );

                                          if (!mounted) return;

                                          if (ok) {
                                            messenger.showSnackBar(
                                              const SnackBar(
                                                content: Text("Register berhasil ✅ Silakan login"),
                                              ),
                                            );
                                            navigator.pop();
                                          } else {
                                            messenger.showSnackBar(
                                              const SnackBar(content: Text("Register gagal ❌")),
                                            );
                                          }
                                        },
                                  child: auth.isLoading
                                      ? const SizedBox(
                                          height: 20,
                                          width: 20,
                                          child: CircularProgressIndicator(
                                            strokeWidth: 2,
                                            color: Colors.white,
                                          ),
                                        )
                                      : const Text("Register"),
                                ),
                              ),

                              const SizedBox(height: 10),

                              Row(
                                mainAxisAlignment: MainAxisAlignment.center,
                                children: [
                                  const Text("Sudah punya akun? "),
                                  TextButton(
                                    onPressed: () => Navigator.pop(context),
                                    child: const Text("Login"),
                                  ),
                                ],
                              ),
                            ],
                          ),
                        ),
                      ],
                    ),
                  ),
                ),
              ),
            );
          },
        ),
      ),
    );
  }
}
