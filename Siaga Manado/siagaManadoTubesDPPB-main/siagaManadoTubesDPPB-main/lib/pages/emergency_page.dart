import 'package:flutter/material.dart';

class EmergencyPage extends StatefulWidget {
  @override
  _EmergencyPageState createState() => _EmergencyPageState();
}

class _EmergencyPageState extends State<EmergencyPage> {


  final List<Map<String, dynamic>> contacts = [
    {'name': 'BPBD Manado', 'number': '117', 'icon': Icons.flood, 'color': Colors.orange},
    {'name': 'Ambulans', 'number': '119', 'icon': Icons.medical_services, 'color': Colors.red},
    {'name': 'Pemadam', 'number': '113', 'icon': Icons.fire_truck, 'color': Colors.deepOrange},
    {'name': 'Polisi', 'number': '110', 'icon': Icons.local_police, 'color': Colors.blue},
    {'name': 'Tim SAR', 'number': '115', 'icon': Icons.support, 'color': Colors.orangeAccent},
    {'name': 'PLN (Listrik)', 'number': '123', 'icon': Icons.electric_bolt, 'color': Colors.yellow},
  ];


  void _callNumber(String number) {
    print("Memanggil nomor: $number...");
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      extendBodyBehindAppBar: true,
      body: Container(
        width: double.infinity,
        height: double.infinity,
        decoration: BoxDecoration(
          gradient: LinearGradient(
            begin: Alignment.topCenter,
            end: Alignment.bottomCenter,
            colors: [
              Color(0xFFFFEBEE),
              Colors.white,
            ],
            stops: [0.0, 0.5],
          ),
        ),
        child: SafeArea(
          child: Column(
            children: [
              Padding(
                padding: const EdgeInsets.symmetric(horizontal: 16.0, vertical: 8.0),
                child: Row(
                  children: [
                    IconButton(
                      icon: Icon(Icons.arrow_back_ios_new_rounded, color: Colors.red[900]),
                      onPressed: () => Navigator.pop(context),
                    ),
                    Expanded(
                      child: Center(
                        child: Text(
                          "Panggilan Darurat", 
                          style: TextStyle(
                            color: Colors.red[900], 
                            fontWeight: FontWeight.bold, 
                            fontSize: 18
                          )
                        ),
                      ),
                    ),
                    SizedBox(width: 48), 
                  ],
                ),
              ),

              SizedBox(height: 20),

              Stack(
                alignment: Alignment.center,
                children: [
                  Container(
                    height: 180,
                    width: 180,
                    decoration: BoxDecoration(
                      shape: BoxShape.circle,
                      color: Colors.red.withOpacity(0.05),
                    ),
                  ),
                  Container(
                    height: 150,
                    width: 150,
                    decoration: BoxDecoration(
                      shape: BoxShape.circle,
                      color: Colors.red.withOpacity(0.1),
                    ),
                  ),

                  GestureDetector(
                    onTap: () => _callNumber("112"), 
                    child: Container(
                      height: 120, width: 120,
                      decoration: BoxDecoration(
                        shape: BoxShape.circle,
                        color: Colors.red[600],
                        boxShadow: [
                          BoxShadow(color: Colors.red.withOpacity(0.4), blurRadius: 20, offset: Offset(0, 10))
                        ]
                      ),
                      child: Column(
                        mainAxisAlignment: MainAxisAlignment.center,
                        children: [
                          Icon(Icons.sos_rounded, size: 40, color: Colors.white),
                          Text("SOS", style: TextStyle(color: Colors.white, fontWeight: FontWeight.bold, fontSize: 20)),
                        ],
                      ),
                    ),
                  ),
                ],
              ),
              
              SizedBox(height: 10),
              Text(
                "Tekan untuk bantuan darurat 112",
                style: TextStyle(color: Colors.grey[600], fontSize: 12),
              ),

              SizedBox(height: 30),

              Expanded(
                child: Container(
                  padding: EdgeInsets.symmetric(horizontal: 24),
                  decoration: BoxDecoration(
                    gradient: LinearGradient(
                      begin: Alignment.topCenter,
                      end: Alignment.bottomCenter,
                      colors:[
                        Color(0xFFE1EEFF),
                        Colors.white,
                      ]
                      ),
                    borderRadius: BorderRadius.only(
                      topLeft: Radius.circular(30),
                      topRight: Radius.circular(30),
                    ),
                    boxShadow: [
                      BoxShadow(color: Colors.black.withOpacity(0.05), blurRadius: 20, offset: Offset(0, -5))
                    ]
                  ),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      SizedBox(height: 24),
                      Text("Nomor Penting Lainnya", style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold, color: Colors.black87)),
                      SizedBox(height: 16),

                      Expanded(
                        child: GridView.builder(
                          physics: BouncingScrollPhysics(),
                          gridDelegate: SliverGridDelegateWithFixedCrossAxisCount(
                            crossAxisCount: 2, 
                            childAspectRatio: 1.4, 
                            crossAxisSpacing: 16,
                            mainAxisSpacing: 16,
                          ),
                          itemCount: contacts.length,
                          itemBuilder: (context, index) {
                            final item = contacts[index];
                            return _buildContactCard(item);
                          },
                        ),
                      ),
                    ],
                  ),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildContactCard(Map<String, dynamic> item) {
    return Container(
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(20),
        border: Border.all(color: Colors.grey[100]!),
        boxShadow: [
          BoxShadow(color: Colors.black.withOpacity(0.03), blurRadius: 10, offset: Offset(0, 5))
        ]
      ),
      child: Material(
        color: Colors.transparent,
        child: InkWell(
          onTap: () => _callNumber(item['number']),
          borderRadius: BorderRadius.circular(20),
          child: Padding(
            padding: EdgeInsets.all(16),
            child: Column(
              mainAxisAlignment: MainAxisAlignment.center,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Container(
                      padding: EdgeInsets.all(8),
                      decoration: BoxDecoration(
                        color: Color(0xFF053B73).withOpacity(0.1),
                        shape: BoxShape.circle,
                      ),
                      child: Icon(item['icon'], color: Color(0xFF053B73), size: 20),
                    ),
                    Text(
                      item['number'],
                      style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold, color: Colors.black87),
                    ),
                  ],
                ),
                Spacer(),
                Text(
                  item['name'],
                  style: TextStyle(fontSize: 14, color: Colors.grey[600], fontWeight: FontWeight.w500),
                ),
                SizedBox(height: 4),
                Row(
                  children: [
                    Text("Panggil", style: TextStyle(fontSize: 10, color: Color(0xFF053B73), fontWeight: FontWeight.bold)),
                    Icon(Icons.chevron_right, size: 12, color: Color(0xFF053B73))
                  ],
                )
              ],
            ),
          ),
        ),
      ),
    );
  }
}