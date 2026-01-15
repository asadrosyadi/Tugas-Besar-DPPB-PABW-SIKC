import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../providers/auth_provider.dart';

class SplashPage extends StatefulWidget {
  const SplashPage({super.key});

  @override
  State<SplashPage> createState() => _SplashPageState();
}

class _SplashPageState extends State<SplashPage> {
  @override
  void initState() {
    super.initState();
    Future.microtask(() => checkAuth());
  }

  Future<void> checkAuth() async {
    final auth = context.read<AuthProvider>();
    final hasToken = await auth.hasToken();

    if (!mounted) return;

    if (hasToken) {
  await auth.loadUser();
  if (!mounted) return;
  Navigator.pushReplacementNamed(context, "/home");
} else {
  if (!mounted) return;
  Navigator.pushReplacementNamed(context, "/login");
}

  }

  @override
  Widget build(BuildContext context) {
    return const Scaffold(
      body: Center(
        child: CircularProgressIndicator(),
      ),
    );
  }
}
