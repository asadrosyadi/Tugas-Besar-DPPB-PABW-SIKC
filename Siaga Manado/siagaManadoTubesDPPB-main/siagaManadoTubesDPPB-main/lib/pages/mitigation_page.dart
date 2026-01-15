import 'package:flutter/material.dart';
import 'mitigation_detail_page.dart'; 

class MitigationPage extends StatelessWidget {

  final List<Map<String, dynamic>> menuItems = [
    {'title': 'Gempa Bumi', 'icon': 'assets/gempa.png', 'color': Color(0xFFFFF3E0), 'accent': Colors.blue},
    {'title': 'Gunung Api', 'icon': 'assets/volcano.png', 'color': Color(0xFFE3F2FD), 'accent': Colors.blue},
    {'title': 'Banjir', 'icon': 'assets/banjirNews.jpeg', 'color': Color(0xFFE0F2F1), 'accent': Colors.blue},
    {'title': 'Tsunami', 'icon': 'assets/tsunami.png', 'color': Color(0xFFE8EAF6), 'accent': Colors.blue},
    {'title': 'Longsor', 'icon': 'assets/landslide.png', 'color': Color(0xFFFBE9E7), 'accent': Colors.blue},
    {'title': 'Kebakaran', 'icon': 'assets/fire.png', 'color': Color(0xFFFFEBEE), 'accent': Colors.blue},
  ];

  @override
  Widget build(BuildContext context) {
    bool isDark = MediaQuery.of(context).platformBrightness == Brightness.dark;

    return Scaffold(
      backgroundColor: Colors.transparent, 
      body: Container(
        decoration: BoxDecoration(
          gradient: LinearGradient(
            begin: Alignment.topCenter,
            end: Alignment.bottomCenter,
            colors: isDark
            ? [Color(0xFF0F172A), Color(0xFF020617)]
            : [Color(0xFFE1EEFF), Colors.white],
            stops: [0.0, 0.7]
            ),
        ),
        child: ListView(
          physics: BouncingScrollPhysics(),
          padding: EdgeInsets.fromLTRB(20, 50, 20, 100),
          children: [

            Text("Pusat Edukasi", style: TextStyle(fontSize: 16, color: isDark ? Color(0xFF94A3B8) :Colors.grey[600])),
            SizedBox(height: 4),
            Text("Mitigasi Bencana", style: TextStyle(fontSize: 28, fontWeight: FontWeight.bold, color: isDark ? Color(0xFFF1F5F9) : Color(0xFF053B73))),
            SizedBox(height: 20),

            Stack(
              clipBehavior: Clip.none,
              children: [
                Container(
                  padding: EdgeInsets.all(24),
                  width: double.infinity,
                  decoration: BoxDecoration(
                    color: isDark ? Color(0xFF1E293B) : Color(0xFF053B73),
                    borderRadius: BorderRadius.circular(24),
                    boxShadow: [
                      BoxShadow(color: isDark ? Colors.transparent : Color(0xFF053B73).withOpacity(0.4), blurRadius: 15, offset: Offset(0, 8))
                    ]
                  ),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      SizedBox(width: 200, child: Text("Apa Itu Mitigasi Bencana Alam?", style: TextStyle(color: isDark ? Color(0xFFF1F5F9) :Colors.white, fontSize: 20, fontWeight: FontWeight.bold))),
                      SizedBox(height: 8),
                      SizedBox(
                        width: 220,
                        child: Text(
                          "Mitigasi bencana alam adalah segala upaya yang dilakukan untuk mengurangi risiko dan dampak dari bencana alam.",
                          style: TextStyle(color: isDark ? Color(0xFF94A3B8) :Colors.white70, fontSize: 12, height: 1.5),
                        ),
                      ),
                    ],
                  ),
                ),

                Positioned(
                  right: -10, 
                  top: -10,
                  child: Container(
                    height: 120,
                    width: 120,
                    child: Icon(Icons.verified_user_rounded, size: 80, color: isDark ? Color(0xFF053B73): Colors.amber), 
                  ),
                )
              ],
            ),

            SizedBox(height: 30),
            
            Text("Pilih Panduan", style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold, color: isDark ? Color(0xFFF1F5F9) : Color(0xFF053B73))),
            SizedBox(height: 16),

            GridView.builder(
              shrinkWrap: true,
              physics: NeverScrollableScrollPhysics(),
              gridDelegate: SliverGridDelegateWithFixedCrossAxisCount(
                crossAxisCount: 2,
                crossAxisSpacing: 16,
                mainAxisSpacing: 16,
                childAspectRatio: 0.85,
              ),
              itemCount: menuItems.length,
              itemBuilder: (context, index) {
                final item = menuItems[index];
                return _buildMitigationCard(item, context, isDark); 
              },
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildMitigationCard(Map<String, dynamic> item, BuildContext context, bool isDark) {
    return Container(
      decoration: BoxDecoration(
        color: isDark ? Color(0xFF1E293B) : Color(0xFF91C2FF),
        borderRadius: BorderRadius.circular(20),
        boxShadow: isDark 
          ? [] 
          : [BoxShadow(color: Colors.black.withOpacity(0.05), blurRadius: 10, offset: Offset(0, 5))],
      ),
      child: ClipRRect(
        borderRadius: BorderRadius.circular(20),
        child: Material(
          color: Colors.transparent,
          child: InkWell(
            splashColor: item['accent'].withOpacity(0.1),
            highlightColor: item['accent'].withOpacity(0.05),
            
            onTap: () {
              Navigator.push(
                context,
                MaterialPageRoute(
                  builder: (context) => MitigationDetailPage(
                    title: item['title'],
                    icon: Icons.landscape, 
                    color: item['color'],
                    accentColor: item['accent'],
                  ),
                ),
              );
            },

            child: Padding(
              padding: EdgeInsets.all(16),
              child: Column(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  Container(
                    height: 80, width: 80,
                    decoration: BoxDecoration(
                      color: isDark ? Color(0xFF334155) : item['color'], 
                      shape: BoxShape.circle
                    ),
                    padding: EdgeInsets.all(15),
                    child: Hero(
                      tag: 'icon_${item['title']}', 
                      child: Icon(Icons.landscape, size: 40, color: item['accent']),
                    ),
                  ),
                  SizedBox(height: 12),
                  Text(
                    item['title'], 
                    style: TextStyle(
                      fontSize: 16, 
                      fontWeight: FontWeight.bold, 
                      color: isDark ? Color(0xFFF1F5F9) :Colors.white 
                    )
                  ),
                  SizedBox(height: 8),
                  Container(
                    padding: EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                    decoration: BoxDecoration(
                      color: isDark ? Colors.white10 : Color(0xFF053B73).withOpacity(0.1), 
                      borderRadius: BorderRadius.circular(20)
                    ),
                    child: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        Text("Baca", style: TextStyle(fontSize: 10, fontWeight: FontWeight.bold, color: Colors.white)),
                        SizedBox(width: 4),
                        Icon(Icons.arrow_forward_rounded, size: 12, color: Colors.white)
                      ],
                    ),
                  )
                ],
              ),
            ),
          ),
        ),
      ),
    );
  }
}