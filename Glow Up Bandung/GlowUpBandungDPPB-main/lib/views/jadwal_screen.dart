import 'package:flutter/material.dart';

class JadwalScreen extends StatelessWidget {
  const JadwalScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFFF8F9FA),
      body: Column(
        children: [
          Container(
            width: double.infinity,
            padding: const EdgeInsets.fromLTRB(20, 60, 20, 30),
            decoration: const BoxDecoration(
              color: Color(0xFF2979FF),
              borderRadius: BorderRadius.only(
                bottomLeft: Radius.circular(30),
                bottomRight: Radius.circular(30),
              ),
            ),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                
                const Center(
                  child: Column(
                    children: [
                      Text(
                        "Jadwal Pickup",
                        style: TextStyle(color: Colors.white, fontSize: 20, fontWeight: FontWeight.bold),
                      ),
                      SizedBox(height: 8),
                      Text(
                        "Jadwal pengangkutan sampah setiap hari\ndi wilayah Anda",
                        textAlign: TextAlign.center,
                        style: TextStyle(color: Colors.white70, fontSize: 12),
                      ),
                    ],
                  ),
                ),
              ],
            ),
          ),

          Expanded(
            child: ListView(
              padding: const EdgeInsets.all(20),
              children: [
                _buildJadwalCard(
                  hari: "SENIN",
                  jam: "15.00 - 16.30 WIB",
                  wilayah: "Wilayah Sukajadi",
                ),
                _buildJadwalCard(
                  hari: "SELASA",
                  jam: "08.00 - 10.00 WIB",
                  wilayah: "Wilayah Sukajadi",
                ),
                _buildJadwalCard(
                  hari: "RABU",
                  jam: "14.00 - 15.30 WIB",
                  wilayah: "Wilayah Sukajadi",
                ),
                _buildJadwalCard(
                  hari: "KAMIS",
                  jam: "10.00 - 11.30 WIB",
                  wilayah: "Wilayah Sukajadi",
                ),
                _buildJadwalCard(
                  hari: "JUMAT",
                  jam: "09.00 - 10.30 WIB",
                  wilayah: "Wilayah Sukajadi",
                ),
                _buildJadwalCard(
                  hari: "SABTU",
                  jam: "07.30 - 09.00 WIB",
                  wilayah: "Wilayah Sukajadi",
                ),
                Container(
                  margin: const EdgeInsets.only(bottom: 15),
                  padding: const EdgeInsets.all(16),
                  decoration: BoxDecoration(
                    color: Colors.grey.shade200,
                    borderRadius: BorderRadius.circular(16),
                  ),
                  child: Row(
                    children: [
                      Container(
                        padding: const EdgeInsets.all(10),
                        decoration: BoxDecoration(color: Colors.grey.shade400, shape: BoxShape.circle),
                        child: const Icon(Icons.calendar_today_outlined, color: Colors.white),
                      ),
                      const SizedBox(width: 15),
                      Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: const [
                          Text("MINGGU", style: TextStyle(fontWeight: FontWeight.bold, color: Colors.grey)),
                          Text("Libur", style: TextStyle(fontWeight: FontWeight.bold, fontSize: 16)),
                          Text("Tidak ada pengangkutan", style: TextStyle(color: Colors.grey, fontSize: 12)),
                        ],
                      )
                    ],
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildJadwalCard({
    required String hari,
    required String jam,
    required String wilayah,
  }) {
    return Container(
      margin: const EdgeInsets.only(bottom: 15),
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(16),
        boxShadow: [
          BoxShadow(
            color: Colors.grey.withOpacity(0.1),
            blurRadius: 10,
            offset: const Offset(0, 4),
          )
        ],
      ),
      child: Row(
        children: [
          Container(
            padding: const EdgeInsets.all(10),
            decoration: const BoxDecoration(
              color: Color(0xFFE3F2FD), 
              shape: BoxShape.circle,
            ),
            child: const Icon(Icons.calendar_month, color: Color(0xFF2979FF)),
          ),
          const SizedBox(width: 15),

          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(hari, style: const TextStyle(fontWeight: FontWeight.bold, color: Color(0xFF2979FF), fontSize: 12)),
                const SizedBox(height: 4),
                Text(jam, style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16)),
                const SizedBox(height: 4),
                Row(
                  children: [
                    const Icon(Icons.location_on, size: 12, color: Colors.grey),
                    const SizedBox(width: 4),
                    Text(wilayah, style: const TextStyle(color: Colors.grey, fontSize: 12)),
                  ],
                )
              ],
            ),
          ),

          const Icon(Icons.info_outline, color: Colors.grey, size: 20),
        ],
      ),
    );
  }
}