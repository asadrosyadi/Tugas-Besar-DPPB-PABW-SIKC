import 'package:flutter/material.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:dutts_project/src/navigation_helper.dart';
import 'package:dutts_project/src/data.dart';

class HomePage extends StatelessWidget {
  const HomePage({super.key});

  @override
  Widget build(BuildContext context) {
    final theme = Theme.of(context);
    return Scaffold(
      appBar: AppBar(
        title: const Text('Dutts Project'),
        backgroundColor: Colors.transparent,
        elevation: 0,
        actions: [
          TextButton(
            onPressed: () => Navigator.pushReplacementNamed(context, '/'),
            child: const Text('Home', style: TextStyle(color: Colors.white)),
          ),
          TextButton(
            onPressed: () => Navigator.pushNamed(context, '/blog'),
            child: const Text('Blog', style: TextStyle(color: Colors.white)),
          ),
          TextButton(
            onPressed: () async {
              final res = await navigateToBookingIfLoggedIn(context);
              if (res == 'booked') {
                showDialog<void>(
                  context: context,
                  builder: (c) => AlertDialog(
                    title: const Text('Berhasil booking'),
                    content: const Text('Booking berhasil dikirim.'),
                    actions: [
                      TextButton(
                        onPressed: () => Navigator.of(c).pop(),
                        child: const Text('OK'),
                      ),
                    ],
                  ),
                );
              }
            },
            child: const Text('Booking', style: TextStyle(color: Colors.white)),
          ),
          IconButton(
            tooltip: 'Logout',
            onPressed: () async {
              final prefs = await SharedPreferences.getInstance();
              await prefs.remove('auth_token');
              Navigator.pushReplacementNamed(context, '/intro');
            },
            icon: const Icon(Icons.logout, color: Colors.white),
          ),
        ],
      ),
      body: LayoutBuilder(
        builder: (context, constraints) {
          final isNarrow = constraints.maxWidth < 600;
          return SingleChildScrollView(
            padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 24),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                // Landing
                Card(
                  color: Colors.grey[900],
                  child: Padding(
                    padding: const EdgeInsets.all(20),
                    child: isNarrow
                        ? Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: _landingChildren(context, isNarrow),
                          )
                        : Row(
                            children: [
                              Expanded(
                                child: Column(
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: _landingChildren(context, isNarrow),
                                ),
                              ),
                              const SizedBox(width: 16),
                              SizedBox(
                                width: 220,
                                height: 120,
                                child: DecoratedBox(
                                  decoration: BoxDecoration(
                                    color: Colors.grey[900],
                                    borderRadius: BorderRadius.circular(8),
                                  ),
                                  child: const Center(
                                    child: Text(
                                      'Dutts Project',
                                      textAlign: TextAlign.center,
                                      style: TextStyle(
                                        color: Colors.yellow,
                                        fontWeight: FontWeight.bold,
                                        fontSize: 20,
                                      ),
                                    ),
                                  ),
                                ),
                              ),
                            ],
                          ),
                  ),
                ),

                const SizedBox(height: 24),

                // Professional quality / Gallery
                Text(
                  'Professional quality',
                  style: theme.textTheme.headlineMedium,
                ),
                const SizedBox(height: 12),
                SizedBox(
                  height: 120,
                  child: ListView.separated(
                    scrollDirection: Axis.horizontal,
                    itemCount: sampleImages.length,
                    separatorBuilder: (context, index) =>
                        const SizedBox(width: 12),
                    itemBuilder: (context, index) => ClipRRect(
                      borderRadius: BorderRadius.circular(8),
                      child: Image.network(
                        sampleImages[index],
                        width: 120,
                        height: 120,
                        fit: BoxFit.cover,
                        errorBuilder: (context, error, stack) => Container(
                          width: 120,
                          height: 120,
                          color: Colors.grey[800],
                          child: const Icon(Icons.image, color: Colors.white54),
                        ),
                      ),
                    ),
                  ),
                ),

                const SizedBox(height: 24),

                // Services
                Text('Our Service', style: theme.textTheme.headlineMedium),
                const SizedBox(height: 12),
                Wrap(
                  spacing: 12,
                  runSpacing: 12,
                  children: services
                      .map(
                        (s) => ElevatedButton(
                          style: ElevatedButton.styleFrom(
                            backgroundColor: Colors.yellow.shade600,
                            foregroundColor: Colors.black,
                          ),
                          onPressed: () {},
                          child: Text(s),
                        ),
                      )
                      .toList(),
                ),

                const SizedBox(height: 40),

                Center(
                  child: Column(
                    children: [
                      Text(
                        'Explore your world of fashion and create your dream fashion business',
                        textAlign: TextAlign.center,
                        style: theme.textTheme.headlineMedium,
                      ),
                      const SizedBox(height: 18),
                      ElevatedButton.icon(
                        style: ElevatedButton.styleFrom(
                          backgroundColor: Colors.yellow.shade600,
                          foregroundColor: Colors.black,
                          padding: const EdgeInsets.symmetric(
                            horizontal: 18,
                            vertical: 12,
                          ),
                        ),
                        onPressed: () async {
                          final res = await navigateToBookingIfLoggedIn(
                            context,
                          );
                          if (res == 'booked') {
                            showDialog<void>(
                              context: context,
                              builder: (c) => AlertDialog(
                                title: const Text('Berhasil booking'),
                                content: const Text(
                                  'Booking berhasil dikirim.',
                                ),
                                actions: [
                                  TextButton(
                                    onPressed: () => Navigator.of(c).pop(),
                                    child: const Text('OK'),
                                  ),
                                ],
                              ),
                            );
                          }
                        },
                        icon: const Icon(Icons.event_available),
                        label: const Text('Booking Konsultasi!'),
                      ),
                    ],
                  ),
                ),

                const SizedBox(height: 48),

                // Footer
                Center(
                  child: Text(
                    '© 2025 Dutts Project. Bandung, Indonesia',
                    style: theme.textTheme.bodyMedium,
                  ),
                ),
              ],
            ),
          );
        },
      ),
    );
  }

  List<Widget> _landingChildren(BuildContext context, bool isNarrow) {
    return [
      Text(
        'Hi SobatDutts!',
        style: Theme.of(
          context,
        ).textTheme.bodyMedium!.copyWith(color: Colors.yellow.shade600),
      ),
      const SizedBox(height: 8),
      Text(
        'YOUR BUSINESS FASHION WILL BE GROWTH WITH US',
        style: Theme.of(context).textTheme.headlineLarge,
      ),
      const SizedBox(height: 12),
      Text(
        'Dutts Project membantu brand lokal dan UMKM membuat produk fashion berkualitas tinggi dan layanan fleksibel.',
        style: Theme.of(context).textTheme.bodyMedium,
      ),
      const SizedBox(height: 16),
      Row(
        children: [
          ElevatedButton(
            style: ElevatedButton.styleFrom(
              backgroundColor: Colors.yellow.shade600,
              foregroundColor: Colors.black,
            ),
            onPressed: () => Navigator.pushNamed(context, '/blog'),
            child: const Text('Lihat Projects'),
          ),
          const SizedBox(width: 12),
          OutlinedButton(
            onPressed: () async {
              final res = await navigateToBookingIfLoggedIn(context);
              if (res == 'booked') {
                showDialog<void>(
                  context: context,
                  builder: (c) => AlertDialog(
                    title: const Text('Berhasil booking'),
                    content: const Text('Booking berhasil dikirim.'),
                    actions: [
                      TextButton(
                        onPressed: () => Navigator.of(c).pop(),
                        child: const Text('OK'),
                      ),
                    ],
                  ),
                );
              }
            },
            child: const Text(
              'Booking Konsultasi',
              style: TextStyle(color: Colors.white),
            ),
          ),
        ],
      ),
    ];
  }
}
