import 'package:flutter/material.dart';

class MitigationDetailPage extends StatefulWidget {
  final String title;
  final IconData icon;
  final Color color;
  final Color accentColor;

  const MitigationDetailPage({
    Key? key,
    required this.title,
    required this.icon,
    required this.color,
    required this.accentColor,
  }) : super(key: key);

  @override
  _MitigationDetailPageState createState() => _MitigationDetailPageState();
}

class _MitigationDetailPageState extends State<MitigationDetailPage> with SingleTickerProviderStateMixin {
  int _selectedTab = 0;
  
  late AnimationController _controller;

  @override
  void initState() {
    super.initState();
    _controller = AnimationController(
      vsync: this,
      duration: Duration(milliseconds: 1000), 
    );
    _controller.forward();
  }

  @override
  void dispose() {
    _controller.dispose();
    super.dispose();
  }

  void _changeTab(int index) async {
    if (_selectedTab == index) return;

    await _controller.reverse();

    setState(() {
      _selectedTab = index;
    });

    _controller.forward();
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
              Color(0xFFF2F7FF), 
              Colors.white,    
            ],
            stops: [0.0, 0.6],
          ),
        ),

        child: SafeArea(
          child: Column(
            children: [
              Padding(
                padding: const EdgeInsets.symmetric(horizontal: 8.0, vertical: 8.0),
                child: Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    IconButton(
                      icon: Icon(Icons.arrow_back_ios_new_rounded, color: Color(0xFF053B73)),
                      onPressed: () => Navigator.pop(context),
                    ),
                    Text(
                      "Panduan Keselamatan", 
                      style: TextStyle(
                        color: Color(0xFF053B73), 
                        fontWeight: FontWeight.bold, 
                        fontSize: 16
                      )
                    ),
                    SizedBox(width: 48), 
                  ],
                ),
              ),

              SizedBox(height: 10),
              Center(
                child: Hero(
                  tag: 'icon_${widget.title}',
                  child: Container(
                    height: 120, width: 120,
                    decoration: BoxDecoration(
                      color: widget.color,
                      shape: BoxShape.circle,
                      boxShadow: [
                        BoxShadow(color: widget.accentColor.withOpacity(0.3), blurRadius: 20, offset: Offset(0, 10))
                      ]
                    ),
                    child: Icon(widget.icon, size: 60, color: widget.accentColor),
                  ),
                ),
              ),
              SizedBox(height: 16),
              Text(
                widget.title,
                style: TextStyle(fontSize: 28, fontWeight: FontWeight.bold, color: Color(0xFF053B73)),
              ),
              
              SizedBox(height: 24),

              Material(
                elevation: 5,
                borderRadius: BorderRadius.circular(30),
                color: Colors.transparent,
                shadowColor: Colors.black.withOpacity(0.1),
                child: Container(
                  margin: EdgeInsets.symmetric(horizontal: 24),
                  padding: EdgeInsets.all(4),
                  decoration: BoxDecoration(
                    color: Colors.white,
                    borderRadius: BorderRadius.circular(30),
                    border: Border.all(color: Colors.grey[200]!),
                  ),
                  child: Row(
                    children: [
                      _buildTabBtn("Persiapan", 0),
                      _buildTabBtn("Saat Kejadian", 1),
                      _buildTabBtn("Pasca", 2),
                    ],
                  ),
                ),
              ),

              SizedBox(height: 20),

              Expanded(
                child: ClipRect(
                  child: _buildStaggeredList(),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildTabBtn(String label, int index) {
    bool isActive = _selectedTab == index;
    return Expanded(
      child: GestureDetector(
        onTap: () => _changeTab(index),
        child: AnimatedContainer(
          duration: Duration(milliseconds: 200),
          alignment: Alignment.center,
          padding: EdgeInsets.symmetric(vertical: 12),
          decoration: BoxDecoration(
            color: isActive ? widget.accentColor : Colors.transparent,
            borderRadius: BorderRadius.circular(25),
          ),
          child: Text(
            label,
            style: TextStyle(
              fontWeight: FontWeight.bold,
              fontSize: 13,
              color: isActive ? Colors.white : Colors.grey[500],
            ),
          ),
        ),
      ),
    );
  }

  Widget _buildStaggeredList() {
    List<String> points = [];
    String subHeader = "";
    IconData subIcon = Icons.info;

    if (_selectedTab == 0) {
      subHeader = "Apa yang harus disiapkan?";
      subIcon = Icons.backpack_rounded;
      points = [
        "Siapkan Tas Siaga Bencana (P3K, Senter, Makanan, Dokumen Penting).",
        "Kenali jalur evakuasi di rumah maupun di tempat kerja.",
        "Catat nomor telepon penting (Damkar, Ambulans, Polisi).",
        "Matikan aliran listrik dan gas jika akan bepergian jauh.",
      ];
    } else if (_selectedTab == 1) {
      subHeader = "Apa yang harus dilakukan?";
      subIcon = Icons.run_circle_rounded;
      points = [
        "JANGAN PANIK! Tetap tenang agar bisa berpikir jernih.",
        "Lindungi kepala dengan tangan, tas, atau bantal.",
        "Jauhi kaca, tiang listrik, pohon, dan bangunan tinggi.",
        "Jika di dalam gedung, sembunyi di bawah meja yang kokoh.",
      ];
    } else {
      subHeader = "Setelah bencana reda";
      subIcon = Icons.medical_services_rounded;
      points = [
        "Periksa anggota keluarga, pastikan tidak ada yang terluka.",
        "Waspada gempa susulan atau bahaya lanjutan.",
        "Jangan masuk ke bangunan yang terlihat retak parah.",
        "Dengarkan informasi resmi dari radio atau HP.",
      ];
    }

    List<Widget> listItems = [];
    listItems.add(
      Row(
        children: [
          Icon(subIcon, size: 18, color: widget.accentColor),
          SizedBox(width: 8),
          Text(subHeader, style: TextStyle(fontWeight: FontWeight.bold, color: widget.accentColor, fontSize: 14)),
        ],
      )
    );
    for (var poin in points) {
      listItems.add(
        Container(
          margin: EdgeInsets.only(bottom: 12),
          padding: EdgeInsets.all(16),
          decoration: BoxDecoration(
            color: Colors.white,
            borderRadius: BorderRadius.circular(16),
            border: Border.all(color: Colors.grey.withOpacity(0.1)),
            boxShadow: [
              BoxShadow(color: Colors.black.withOpacity(0.03), blurRadius: 10, offset: Offset(0, 5))
            ]
          ),
          child: Row(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Container(
                margin: EdgeInsets.only(top: 6),
                height: 8, width: 8,
                decoration: BoxDecoration(color: widget.accentColor, shape: BoxShape.circle),
              ),
              SizedBox(width: 12),
              Expanded(
                child: Text(poin, style: TextStyle(height: 1.5, color: Colors.black87, fontSize: 14)),
              ),
            ],
          ),
        )
      );
    }

    return ListView.builder(
      padding: EdgeInsets.symmetric(horizontal: 24, vertical: 0),
      physics: BouncingScrollPhysics(),
      itemCount: listItems.length + 1,
      itemBuilder: (context, index) {
        if (index == listItems.length) return SizedBox(height: 50);

        final double start = (index * 0.1).clamp(0.0, 1.0);
        final double end = (start + 0.4).clamp(0.0, 1.0);

        final animationCurve = CurvedAnimation(
          parent: _controller,
          curve: Interval(start, end, curve: Curves.easeOutCubic),
        );

        return SlideTransition(
          position: Tween<Offset>(
            begin: Offset(0, -0.5),
            end: Offset.zero,
          ).animate(animationCurve),
          child: FadeTransition(
            opacity: animationCurve,
            child: listItems[index],
          ),
        );
      },
    );
  }
}