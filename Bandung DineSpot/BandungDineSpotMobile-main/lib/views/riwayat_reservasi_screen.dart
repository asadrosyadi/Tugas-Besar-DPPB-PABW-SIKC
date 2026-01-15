import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import '../models/reservasi_model.dart';
import '../services/reservasi_service.dart';

/// RiwayatReservasiScreen - Halaman riwayat reservasi user
/// Menampilkan daftar reservasi yang pernah dibuat
class RiwayatReservasiScreen extends StatefulWidget {
  static const routeName = '/riwayat-reservasi';

  const RiwayatReservasiScreen({super.key});

  @override
  State<RiwayatReservasiScreen> createState() => _RiwayatReservasiScreenState();
}

class _RiwayatReservasiScreenState extends State<RiwayatReservasiScreen> {
  // Warna tema
  static const Color primaryGreen = Color(0xFF22C55E);
  static const Color warningOrange = Color(0xFFFF9800);
  static const Color dangerRed = Color(0xFFEF4444);

  // Service
  final ReservasiService _reservasiService = ReservasiService();

  // State
  bool _isLoading = true;
  List<Reservasi> _reservasis = [];
  String? _errorMessage;

  @override
  void initState() {
    super.initState();
    _loadReservasis();
  }

  Future<void> _loadReservasis() async {
    setState(() {
      _isLoading = true;
      _errorMessage = null;
    });

    final result = await _reservasiService.getReservasis();

    if (mounted) {
      setState(() {
        _isLoading = false;
        if (result.success) {
          _reservasis = result.reservasis;
        } else {
          _errorMessage = result.message;
        }
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.grey[50],
      appBar: AppBar(
        title: const Text('Riwayat Reservasi'),
        backgroundColor: Colors.white,
        foregroundColor: Colors.black87,
        elevation: 0,
        actions: [
          IconButton(
            icon: const Icon(Icons.refresh),
            onPressed: _loadReservasis,
          ),
        ],
      ),
      body: _buildBody(),
    );
  }

  Widget _buildBody() {
    if (_isLoading) {
      return const Center(
        child: CircularProgressIndicator(color: primaryGreen),
      );
    }

    if (_errorMessage != null) {
      return Center(
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            Icon(Icons.error_outline, size: 64, color: Colors.grey[400]),
            const SizedBox(height: 16),
            Text(
              _errorMessage!,
              style: TextStyle(color: Colors.grey[600]),
              textAlign: TextAlign.center,
            ),
            const SizedBox(height: 16),
            ElevatedButton(
              onPressed: _loadReservasis,
              style: ElevatedButton.styleFrom(
                backgroundColor: primaryGreen,
                foregroundColor: Colors.white,
              ),
              child: const Text('Coba Lagi'),
            ),
          ],
        ),
      );
    }

    if (_reservasis.isEmpty) {
      return Center(
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            Icon(Icons.calendar_today, size: 64, color: Colors.grey[400]),
            const SizedBox(height: 16),
            Text(
              'Belum ada reservasi',
              style: TextStyle(
                fontSize: 18,
                fontWeight: FontWeight.w600,
                color: Colors.grey[700],
              ),
            ),
            const SizedBox(height: 8),
            Text(
              'Reservasi restoran favorit Anda sekarang!',
              style: TextStyle(color: Colors.grey[500]),
            ),
            const SizedBox(height: 24),
            ElevatedButton.icon(
              onPressed: () => Navigator.pushNamed(context, '/home'),
              icon: const Icon(Icons.restaurant),
              label: const Text('Lihat Restoran'),
              style: ElevatedButton.styleFrom(
                backgroundColor: primaryGreen,
                foregroundColor: Colors.white,
                padding: const EdgeInsets.symmetric(
                  horizontal: 24,
                  vertical: 12,
                ),
              ),
            ),
          ],
        ),
      );
    }

    return RefreshIndicator(
      onRefresh: _loadReservasis,
      color: primaryGreen,
      child: ListView.builder(
        padding: const EdgeInsets.all(16),
        itemCount: _reservasis.length,
        itemBuilder: (context, index) {
          return _buildReservasiCard(_reservasis[index]);
        },
      ),
    );
  }

  Widget _buildReservasiCard(Reservasi reservasi) {
    final dateFormat = DateFormat('dd MMM yyyy');
    final timeFormat = DateFormat('HH:mm');

    return Container(
      margin: const EdgeInsets.only(bottom: 16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.05),
            blurRadius: 8,
            offset: const Offset(0, 2),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          // Header dengan status
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
            decoration: BoxDecoration(
              color: _getStatusColor(reservasi.status).withValues(alpha: 0.1),
              borderRadius: const BorderRadius.vertical(
                top: Radius.circular(12),
              ),
            ),
            child: Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                // Restaurant name
                Expanded(
                  child: Text(
                    reservasi.restaurant?.name ??
                        'Restoran #${reservasi.restaurantId}',
                    style: const TextStyle(
                      fontWeight: FontWeight.bold,
                      fontSize: 16,
                    ),
                    overflow: TextOverflow.ellipsis,
                  ),
                ),
                // Status badge
                Container(
                  padding: const EdgeInsets.symmetric(
                    horizontal: 12,
                    vertical: 4,
                  ),
                  decoration: BoxDecoration(
                    color: _getStatusColor(reservasi.status),
                    borderRadius: BorderRadius.circular(20),
                  ),
                  child: Text(
                    reservasi.statusText,
                    style: const TextStyle(
                      color: Colors.white,
                      fontSize: 12,
                      fontWeight: FontWeight.w600,
                    ),
                  ),
                ),
              ],
            ),
          ),

          // Content
          Padding(
            padding: const EdgeInsets.all(16),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                // Tanggal & Waktu
                Row(
                  children: [
                    Container(
                      padding: const EdgeInsets.all(8),
                      decoration: BoxDecoration(
                        color: primaryGreen.withValues(alpha: 0.1),
                        borderRadius: BorderRadius.circular(8),
                      ),
                      child: const Icon(
                        Icons.calendar_today,
                        size: 18,
                        color: primaryGreen,
                      ),
                    ),
                    const SizedBox(width: 12),
                    Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          dateFormat.format(reservasi.waktuReservasi),
                          style: const TextStyle(
                            fontWeight: FontWeight.w600,
                            fontSize: 14,
                          ),
                        ),
                        Text(
                          timeFormat.format(reservasi.waktuReservasi),
                          style: TextStyle(
                            color: Colors.grey[600],
                            fontSize: 13,
                          ),
                        ),
                      ],
                    ),
                  ],
                ),
                const SizedBox(height: 12),

                // Jumlah tamu
                Row(
                  children: [
                    Container(
                      padding: const EdgeInsets.all(8),
                      decoration: BoxDecoration(
                        color: Colors.blue.withValues(alpha: 0.1),
                        borderRadius: BorderRadius.circular(8),
                      ),
                      child: const Icon(
                        Icons.people_outline,
                        size: 18,
                        color: Colors.blue,
                      ),
                    ),
                    const SizedBox(width: 12),
                    Text(
                      '${reservasi.jumlahTamu} Tamu',
                      style: const TextStyle(
                        fontWeight: FontWeight.w600,
                        fontSize: 14,
                      ),
                    ),
                  ],
                ),

                // Catatan (jika ada)
                if (reservasi.catatan != null &&
                    reservasi.catatan!.isNotEmpty) ...[
                  const SizedBox(height: 12),
                  Row(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Container(
                        padding: const EdgeInsets.all(8),
                        decoration: BoxDecoration(
                          color: Colors.grey.withValues(alpha: 0.1),
                          borderRadius: BorderRadius.circular(8),
                        ),
                        child: Icon(
                          Icons.notes,
                          size: 18,
                          color: Colors.grey[600],
                        ),
                      ),
                      const SizedBox(width: 12),
                      Expanded(
                        child: Text(
                          reservasi.catatan!,
                          style: TextStyle(
                            color: Colors.grey[700],
                            fontSize: 13,
                          ),
                        ),
                      ),
                    ],
                  ),
                ],

                // Status kedatangan (jika sudah diterima)
                if (reservasi.status == 'diterima' &&
                    reservasi.statusKedatangan != null) ...[
                  const SizedBox(height: 12),
                  Row(
                    children: [
                      Container(
                        padding: const EdgeInsets.all(8),
                        decoration: BoxDecoration(
                          color: reservasi.statusKedatangan == 'datang'
                              ? Colors.green.withValues(alpha: 0.1)
                              : Colors.orange.withValues(alpha: 0.1),
                          borderRadius: BorderRadius.circular(8),
                        ),
                        child: Icon(
                          reservasi.statusKedatangan == 'datang'
                              ? Icons.check_circle
                              : Icons.warning,
                          size: 18,
                          color: reservasi.statusKedatangan == 'datang'
                              ? Colors.green
                              : Colors.orange,
                        ),
                      ),
                      const SizedBox(width: 12),
                      Text(
                        reservasi.statusKedatangan == 'datang'
                            ? 'Sudah Datang'
                            : 'Tidak Datang',
                        style: TextStyle(
                          fontWeight: FontWeight.w600,
                          fontSize: 14,
                          color: reservasi.statusKedatangan == 'datang'
                              ? Colors.green
                              : Colors.orange,
                        ),
                      ),
                    ],
                  ),
                ],
              ],
            ),
          ),

          // Action buttons
          _buildActionButtons(reservasi),
        ],
      ),
    );
  }

  Widget _buildActionButtons(Reservasi reservasi) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
      decoration: BoxDecoration(
        color: Colors.grey[50],
        borderRadius: const BorderRadius.vertical(bottom: Radius.circular(12)),
      ),
      child: Column(
        children: [
          // Info waktu dibuat
          Row(
            children: [
              Icon(Icons.access_time, size: 14, color: Colors.grey[500]),
              const SizedBox(width: 4),
              Text(
                'Dibuat: ${DateFormat('dd/MM/yyyy HH:mm').format(reservasi.createdAt)}',
                style: TextStyle(fontSize: 12, color: Colors.grey[500]),
              ),
            ],
          ),
          const SizedBox(height: 12),

          // Action buttons row
          Wrap(
            spacing: 8,
            runSpacing: 8,
            children: [
              // Download bukti (semua status kecuali ditolak)
              if (reservasi.status != 'ditolak')
                _buildActionButton(
                  icon: Icons.download,
                  label: 'Unduh Bukti',
                  color: Colors.blue,
                  onTap: () => _downloadReceipt(reservasi),
                ),

              // Reschedule (hanya pending)
              if (reservasi.status == 'pending')
                _buildActionButton(
                  icon: Icons.schedule,
                  label: 'Ubah Jadwal',
                  color: Colors.orange,
                  onTap: () => _reschedule(reservasi),
                ),

              // Bayar (hanya diterima dan belum bayar)
              if (reservasi.status == 'diterima' &&
                  reservasi.pembayaran == null)
                _buildActionButton(
                  icon: Icons.payment,
                  label: 'Bayar',
                  color: primaryGreen,
                  onTap: () => _pay(reservasi),
                ),

              // Beri ulasan (hanya setelah datang)
              if (reservasi.status == 'diterima' &&
                  reservasi.statusKedatangan == 'datang')
                _buildActionButton(
                  icon: Icons.rate_review,
                  label: 'Beri Ulasan',
                  color: Colors.amber[700]!,
                  onTap: () => _giveReview(reservasi),
                ),

              // Batalkan (hanya pending)
              if (reservasi.status == 'pending')
                _buildActionButton(
                  icon: Icons.cancel,
                  label: 'Batalkan',
                  color: dangerRed,
                  onTap: () => _cancelReservation(reservasi),
                ),
            ],
          ),
        ],
      ),
    );
  }

  Widget _buildActionButton({
    required IconData icon,
    required String label,
    required Color color,
    required VoidCallback onTap,
  }) {
    return InkWell(
      onTap: onTap,
      borderRadius: BorderRadius.circular(8),
      child: Container(
        padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
        decoration: BoxDecoration(
          color: color.withValues(alpha: 0.1),
          borderRadius: BorderRadius.circular(8),
          border: Border.all(color: color.withValues(alpha: 0.3)),
        ),
        child: Row(
          mainAxisSize: MainAxisSize.min,
          children: [
            Icon(icon, size: 16, color: color),
            const SizedBox(width: 6),
            Text(
              label,
              style: TextStyle(
                color: color,
                fontSize: 12,
                fontWeight: FontWeight.w600,
              ),
            ),
          ],
        ),
      ),
    );
  }

  void _downloadReceipt(Reservasi reservasi) {
    // Generate receipt data
    final receipt =
        '''
═══════════════════════════════════
       BUKTI RESERVASI
       BandungDinespot
═══════════════════════════════════

No. Reservasi: #${reservasi.id}
Status: ${reservasi.statusText}

DETAIL RESERVASI
───────────────────────────────────
Restoran: ${reservasi.restaurant?.name ?? '-'}
Tanggal: ${DateFormat('dd MMMM yyyy').format(reservasi.waktuReservasi)}
Waktu: ${DateFormat('HH:mm').format(reservasi.waktuReservasi)}
Jumlah Tamu: ${reservasi.jumlahTamu} orang
${reservasi.catatan != null ? 'Catatan: ${reservasi.catatan}' : ''}

───────────────────────────────────
Tanggal Pemesanan: ${DateFormat('dd/MM/yyyy HH:mm').format(reservasi.createdAt)}

Terima kasih telah menggunakan
BandungDinespot!
═══════════════════════════════════
''';

    // Show receipt in dialog
    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        title: const Row(
          children: [
            Icon(Icons.receipt_long, color: primaryGreen),
            SizedBox(width: 8),
            Text('Bukti Reservasi'),
          ],
        ),
        content: SingleChildScrollView(
          child: Container(
            padding: const EdgeInsets.all(12),
            decoration: BoxDecoration(
              color: Colors.grey[100],
              borderRadius: BorderRadius.circular(8),
            ),
            child: Text(
              receipt,
              style: const TextStyle(fontFamily: 'monospace', fontSize: 11),
            ),
          ),
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context),
            child: const Text('Tutup'),
          ),
          ElevatedButton.icon(
            onPressed: () {
              Navigator.pop(context);
              ScaffoldMessenger.of(context).showSnackBar(
                const SnackBar(
                  content: Text('Screenshot untuk menyimpan bukti reservasi'),
                  backgroundColor: primaryGreen,
                ),
              );
            },
            icon: const Icon(Icons.check, size: 18),
            label: const Text('OK'),
            style: ElevatedButton.styleFrom(
              backgroundColor: primaryGreen,
              foregroundColor: Colors.white,
            ),
          ),
        ],
      ),
    );
  }

  void _reschedule(Reservasi reservasi) async {
    final result = await Navigator.pushNamed(
      context,
      '/reschedule',
      arguments: reservasi,
    );
    if (result == true) {
      _loadReservasis();
    }
  }

  void _pay(Reservasi reservasi) async {
    final result = await Navigator.pushNamed(
      context,
      '/pembayaran',
      arguments: reservasi,
    );
    if (result == true) {
      _loadReservasis();
    }
  }

  void _giveReview(Reservasi reservasi) async {
    final result = await Navigator.pushNamed(
      context,
      '/ulasan',
      arguments: {
        'restaurant': reservasi.restaurant,
        'restaurantId': reservasi.restaurantId,
      },
    );
    if (result == true) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text('Terima kasih atas ulasan Anda!'),
          backgroundColor: primaryGreen,
        ),
      );
    }
  }

  void _cancelReservation(Reservasi reservasi) {
    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        title: const Text('Batalkan Reservasi?'),
        content: const Text(
          'Apakah Anda yakin ingin membatalkan reservasi ini?',
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context),
            child: const Text('Tidak'),
          ),
          ElevatedButton(
            onPressed: () {
              Navigator.pop(context);
              // TODO: Call API cancel
              ScaffoldMessenger.of(context).showSnackBar(
                const SnackBar(
                  content: Text('Fitur pembatalan akan segera hadir'),
                ),
              );
            },
            style: ElevatedButton.styleFrom(
              backgroundColor: dangerRed,
              foregroundColor: Colors.white,
            ),
            child: const Text('Ya, Batalkan'),
          ),
        ],
      ),
    );
  }

  Color _getStatusColor(String status) {
    switch (status) {
      case 'pending':
        return warningOrange;
      case 'diterima':
        return primaryGreen;
      case 'ditolak':
        return dangerRed;
      default:
        return Colors.grey;
    }
  }
}
