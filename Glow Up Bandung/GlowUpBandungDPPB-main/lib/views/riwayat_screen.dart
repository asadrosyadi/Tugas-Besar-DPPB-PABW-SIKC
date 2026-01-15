import 'package:flutter/material.dart';

class RiwayatScreen extends StatelessWidget {
  const RiwayatScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return DefaultTabController(
      length: 3, 
      child: Scaffold(
        appBar: AppBar(
          title: const Text("Riwayat Laporan", style: TextStyle(fontWeight: FontWeight.bold)),
          backgroundColor: Colors.white,
          foregroundColor: Colors.black,
          elevation: 0,
          bottom: const TabBar(
            labelColor: Color(0xFF2979FF),
            unselectedLabelColor: Colors.grey,
            indicatorColor: Color(0xFF2979FF),
            tabs: [
              Tab(text: "Semua"),
              Tab(text: "Proses"),
              Tab(text: "Selesai"),
            ],
          ),
        ),
        body: TabBarView(
          children: [
            _buildListRiwayat("semua"),
            _buildListRiwayat("proses"),
            _buildListRiwayat("selesai"),
          ],
        ),
      ),
    );
  }

  Widget _buildListRiwayat(String filter) {
    final List<Map<String, dynamic>> dataLaporan = [
      {
        "judul": "Sampah Numpuk di Pasar",
        "lokasi": "Pasar Baru, Bandung",
        "tanggal": "16 Jan 2024",
        "status": "Selesai",
        "warna": Colors.green,
      },
      {
        "judul": "Tong Sampah Rusak",
        "lokasi": "Taman Lansia",
        "tanggal": "15 Jan 2024",
        "status": "Proses",
        "warna": Colors.orange,
      },
      {
        "judul": "Limbah Restoran Bau",
        "lokasi": "Jl. Braga No. 10",
        "tanggal": "14 Jan 2024",
        "status": "Pending",
        "warna": Colors.grey,
      },
    ];

    return ListView.builder(
      padding: const EdgeInsets.all(16),
      itemCount: dataLaporan.length,
      itemBuilder: (context, index) {
        final item = dataLaporan[index];

        if (filter == "proses" && item['status'] == "Selesai") return const SizedBox.shrink();
        if (filter == "selesai" && item['status'] != "Selesai") return const SizedBox.shrink();

        return Card(
          margin: const EdgeInsets.only(bottom: 12),
          elevation: 2,
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
          child: Padding(
            padding: const EdgeInsets.all(12),
            child: Row(
              children: [
                Container(
                  width: 60, height: 60,
                  decoration: BoxDecoration(
                    color: item['warna'].withOpacity(0.1),
                    borderRadius: BorderRadius.circular(12),
                  ),
                  child: Icon(Icons.description, color: item['warna']),
                ),
                const SizedBox(width: 12),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(item['judul'], style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 14)),
                      const SizedBox(height: 4),
                      Text(item['lokasi'], style: const TextStyle(color: Colors.grey, fontSize: 12)),
                      const SizedBox(height: 8),
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          Text(item['tanggal'], style: const TextStyle(fontSize: 10, color: Colors.grey)),
                          Container(
                            padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                            decoration: BoxDecoration(
                              color: item['warna'].withOpacity(0.1),
                              borderRadius: BorderRadius.circular(8)
                            ),
                            child: Text(
                              item['status'], 
                              style: TextStyle(color: item['warna'], fontSize: 10, fontWeight: FontWeight.bold)
                            ),
                          )
                        ],
                      )
                    ],
                  ),
                )
              ],
            ),
          ),
        );
      },
    );
  }
}