import 'package:flutter/material.dart';
import '../controllers/dashboard_controller.dart'; 
import 'package:siaga_manado/pages/mitigation_page.dart';
import 'package:siaga_manado/pages/news_page.dart';
import 'package:siaga_manado/pages/report_page.dart';
import 'package:siaga_manado/pages/emergency_page.dart';

class DashboardPage extends StatefulWidget {
  @override
  State<DashboardPage> createState() => _DashboardPageState();
}

class _DashboardPageState extends State<DashboardPage> {

  final DashboardController _controller = DashboardController();

  String userName = "Memuat...";
  String weatherTemp = "--";
  String weatherDesc = "Memuat cuaca...";
  
  int currentIndex = 0; 
  bool _isAnimating = false;
  PageController _pageController = PageController(viewportFraction: 0.85, initialPage: 1000);
  double _currPageValue = 1000.0;

  final TextEditingController _feedbackNameController = TextEditingController();
  final TextEditingController _feedbackEmailController = TextEditingController();
  final TextEditingController _feedbackMsgController = TextEditingController();
  bool _isFeedbackLoading = false;

  @override
  void initState() {
    super.initState();
    _initData(); 

    _pageController.addListener(() {
      setState(() {
        _currPageValue = _pageController.page!;
      });
    });
  }

  void _initData() async {
    String user = await _controller.getUserName();
    Map<String, String> weather = await _controller.getCurrentWeather();

    if (mounted) {
      setState(() {
        userName = user;
        weatherTemp = weather['temp']!;
        weatherDesc = weather['desc']!;
      });
    }
  }

  void _handleKirimFeedback() async {
    if (_feedbackNameController.text.isEmpty ||
        _feedbackEmailController.text.isEmpty ||
        _feedbackMsgController.text.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(
        content: Text("Nama, Email, dan Pesan wajib diisi!"),
        backgroundColor: Colors.red,
      ));
      return;
    }

    setState(() => _isFeedbackLoading = true);

    bool sukses = await _controller.submitFeedback(
      nama: _feedbackNameController.text,
      email: _feedbackEmailController.text,
      pesan: _feedbackMsgController.text,
    );

    setState(() => _isFeedbackLoading = false);

    if (sukses) {
      _feedbackNameController.clear();
      _feedbackEmailController.clear();
      _feedbackMsgController.clear();
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(
        content: Text("Masukan berhasil dikirim! Terima kasih."),
        backgroundColor: Colors.green,
      ));
    } else {
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(
        content: Text("Gagal mengirim. Cek koneksi internet."),
        backgroundColor: Colors.red,
      ));
    }
  }

  @override
  void dispose() {
    _pageController.dispose();
    _feedbackNameController.dispose();
    _feedbackEmailController.dispose();
    _feedbackMsgController.dispose();
    super.dispose();
  }

  Widget _buildGreetingHeader(bool isDark) {
    return Row(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Expanded(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text('Hallo', style: TextStyle(color: isDark ? Color(0xFFF1F5F9) : Colors.black54)),
              SizedBox(height: 4),
              Text(userName,
                  style: TextStyle(
                      fontSize: 20,
                      fontWeight: FontWeight.bold,
                      color: isDark ? Color(0xFFF1F5F9) : Color(0xFF0B62A8)),
                  maxLines: 1,
                  overflow: TextOverflow.ellipsis)
            ],
          ),
        ),
        GestureDetector(
          onTap: () {
            Navigator.pushNamed(context, '/profile');
          },
          child: CircleAvatar(
            radius: 25,
            backgroundColor: Colors.grey.shade200,
            backgroundImage: AssetImage('assets/syg.jpeg'), 
          ),
        )
      ],
    );
  }

  Widget _buildWeatherCard(bool isDark) {
    return Container(
      padding: EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: isDark ? Color(0xFF1E293B) : Color(0xFF5DB6FF),
        borderRadius: BorderRadius.circular(14),
        boxShadow: [
          BoxShadow(
              color: isDark ? Color(0xFF1E293B) : Color(0xFF5DB6FF).withOpacity(0.4),
              blurRadius: 15,
              offset: Offset(0, 10))
        ],
      ),
      child: Row(
        children: [
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text('Selamat malam, $userName!',
                    style: TextStyle(
                        fontSize: 16,
                        fontWeight: FontWeight.w600,
                        color: isDark ? Color(0xFFF1F5F9) : Colors.white)),
                SizedBox(height: 6),
                Row(
                  children: [
                    Text("$weatherTemp°C",
                        style: TextStyle(
                            fontSize: 24,
                            fontWeight: FontWeight.bold,
                            color: isDark ? Colors.white : Colors.white)),
                    SizedBox(width: 10),
                    Expanded(
                      child: Text(
                        weatherDesc,
                        style: TextStyle(
                          color: isDark ? Color(0xFF94A3B8) : Colors.white,
                          fontSize: 14,
                        ),
                        maxLines: 2,
                        overflow: TextOverflow.ellipsis,
                      ),
                    ),
                  ],
                ),
              ],
            ),
          ),
          Container(
            width: 80,
            height: 80,
            child: Image.asset(
              'assets/cloud.png',
              fit: BoxFit.contain,
            ),
          )
        ],
      ),
    );
  }

  Widget _buildReportCard(bool isDark) {
    return Container(
      padding: EdgeInsets.symmetric(vertical: 40, horizontal: 16),
      decoration: BoxDecoration(
        color: isDark ? Color(0xFF1E293B) : Color(0xFF7AC2FF),
        borderRadius: BorderRadius.circular(14),
      ),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  'Melihat bencana terkini?\nSegera laporkan kami agar cepat ditangani!',
                  style: TextStyle(fontWeight: FontWeight.w600, color: isDark ? Color(0xFFF1F5F9) : Colors.white),
                ),
                SizedBox(height: 12),
                
                ElevatedButton.icon(
                  style: ElevatedButton.styleFrom(
                    backgroundColor: isDark ? Color(0xFF3B82F6) : Color(0xFFFFC107),
                    foregroundColor: isDark ? Color(0xFFF1F5F9) : Colors.black87,
                    padding: EdgeInsets.symmetric(horizontal: 18, vertical: 12),
                    shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(10),
                    ),
                    elevation: 0,
                  ),
                  onPressed: () {
                    Navigator.push(
                      context,
                      MaterialPageRoute(builder: (context) => ReportPage()),
                    );
                  },
                  label: Text('Laporkan!'),
                  icon: Icon(Icons.campaign),
                )
              ],
            ),
          ),
          SizedBox(width: 12),
          Container(
            width: 120,
            height: 120,
            child: Image.asset(
              'assets/vector1.png',
              fit: BoxFit.contain,
            ),
          )
        ],
      ),
    );
  }

  Widget _buildNewsSection(bool isDark) {
    List<Map<String, dynamic>> newsList = [
      {'title': 'Banjir Melanda', 'sub': 'Waspada daerah tepian sungai', 'img': 'assets/banjirNews.jpeg', 'color': Color(0xFFEF5350)},
      {'title': 'Pemadaman Listrik', 'sub': 'Perbaikan gardu di Tikala', 'img': 'assets/banjirNews.jpeg', 'color': Color(0xFF29B6F6)},
      {'title': 'Lalu Lintas Padat', 'sub': 'Macet total arah pusat kota', 'img': 'assets/banjirNews.jpeg', 'color': Color(0xFF66BB6A)},
    ];

    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Padding(
          padding: const EdgeInsets.symmetric(horizontal: 20.0),
          child: Text('Berita Terkini',
              style: TextStyle(
                  fontSize: 20,
                  fontWeight: FontWeight.bold,
                  color: isDark ? Color(0xFFF1F5F9) : Color(0xFF3B70A9))),
        ),
        SizedBox(height: 16),
        SizedBox(
          height: 220,
          child: PageView.builder(
            controller: _pageController,
            itemCount: 10000,
            physics: BouncingScrollPhysics(),
            itemBuilder: (context, index) {
              final item = newsList[index % newsList.length];
              return _buildCarouselItem(index, item);
            },
          ),
        ),
      ],
    );
  }

  Widget _buildCarouselItem(int index, Map<String, dynamic> news) {
    Matrix4 matrix = Matrix4.identity();
    double currScale;
    double currTrans;

    if (index == _currPageValue.floor()) {
      var currScaleValue = 1 - (_currPageValue - index) * (1 - 0.85);
      currScale = currScaleValue;
      currTrans = 220 * (1 - currScale) / 2;
      matrix = Matrix4.diagonal3Values(1, currScale, 1)..setTranslationRaw(0, currTrans, 0);
    } else if (index == _currPageValue.floor() + 1) {
      var currScaleValue = 0.85 + (_currPageValue - index + 1) * (1 - 0.85);
      currScale = currScaleValue;
      currTrans = 220 * (1 - currScale) / 2;
      matrix = Matrix4.diagonal3Values(1, currScale, 1)..setTranslationRaw(0, currTrans, 0);
    } else if (index == _currPageValue.floor() - 1) {
      var currScaleValue = 1 - (_currPageValue - index) * (1 - 0.85);
      currScale = currScaleValue;
      currTrans = 220 * (1 - currScale) / 2;
      matrix = Matrix4.diagonal3Values(1, currScale, 1)..setTranslationRaw(0, currTrans, 0);
    } else {
      currScale = 0.85;
      matrix = Matrix4.diagonal3Values(1, currScale, 1)..setTranslationRaw(0, 220 * (1 - currScale) / 2, 0);
    }

    return Transform(
      transform: matrix,
      child: Container(
        margin: EdgeInsets.symmetric(horizontal: 10),
        decoration: BoxDecoration(
            borderRadius: BorderRadius.circular(20),
            color: news['color'],
            boxShadow: [
              BoxShadow(
                  color: news['color'].withOpacity(0.3),
                  blurRadius: 10,
                  offset: Offset(0, 5))
            ]),
        child: ClipRRect(
          borderRadius: BorderRadius.circular(20),
          child: Stack(
            children: [
              Positioned.fill(
                child: Image.asset(
                  news['img'],
                  fit: BoxFit.cover,
                ),
              ),
              Positioned.fill(
                child: Container(
                  decoration: BoxDecoration(
                      gradient: LinearGradient(
                          begin: Alignment.topCenter,
                          end: Alignment.bottomCenter,
                          colors: [
                        Colors.transparent,
                        Colors.black.withOpacity(0.1),
                        Colors.black.withOpacity(0.8)
                      ],
                          stops: [
                        0.0,
                        0.5,
                        1.0
                      ])),
                ),
              ),
              Padding(
                padding: const EdgeInsets.all(20.0),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  mainAxisAlignment: MainAxisAlignment.end,
                  children: [
                    Container(
                      padding: EdgeInsets.all(8),
                      decoration: BoxDecoration(
                          color: Colors.white24,
                          borderRadius: BorderRadius.circular(8)),
                      child: Text("BERITA UTAMA",
                          style: TextStyle(
                              color: Colors.white,
                              fontSize: 10,
                              fontWeight: FontWeight.bold)),
                    ),
                    SizedBox(height: 10),
                    Text(
                      news['title'],
                      style: TextStyle(
                          color: Colors.white,
                          fontSize: 18,
                          fontWeight: FontWeight.bold),
                    ),
                    SizedBox(height: 4),
                    Text(
                      news['sub'],
                      style: TextStyle(
                          color: Colors.white70, fontSize: 12),
                      maxLines: 2,
                      overflow: TextOverflow.ellipsis,
                    ),
                  ],
                ),
              )
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildFeedbackSection(bool isDark) {
    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 20.0),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(
            'Masukan & Saran',
            style: TextStyle(
                fontSize: 20,
                fontWeight: FontWeight.bold,
                color: isDark ? Color(0xFFF1F5F9) : Color(0xFF053B73)),
          ),
          SizedBox(height: 16),
          Container(
            padding: EdgeInsets.all(20),
            decoration: BoxDecoration(
              color: isDark ? Color(0xFF1E293B) : Color(0xFFF0F7FF),
              borderRadius: BorderRadius.circular(20),
              border: Border.all(
                  color: isDark ? Colors.white10 : Color(0xFFCCE4FF),
                  width: 1.5),
              boxShadow: [
                BoxShadow(
                    color: Color(0xFF053B73).withOpacity(0.1),
                    blurRadius: 15,
                    offset: Offset(0, 8))
              ],
            ),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  children: [
                    Container(
                      padding: EdgeInsets.all(8),
                      decoration: BoxDecoration(
                        color: Colors.white,
                        shape: BoxShape.circle,
                        border: Border.all(color: Color(0xFFCCE4FF)),
                      ),
                      child: Icon(Icons.mark_chat_unread_rounded,
                          color: Color(0xFF0B62A8), size: 20),
                    ),
                    SizedBox(width: 12),
                    Expanded(
                      child: Text(
                        "Bantu kami meningkatkan layanan Siaga Manado.",
                        style: TextStyle(
                            fontSize: 14,
                            color: isDark ? Color(0xFF94A3B8) : Colors.black87,
                            fontWeight: FontWeight.w500),
                      ),
                    ),
                  ],
                ),
                SizedBox(height: 20),
                _buildCompactInput("Nama Lengkap", Icons.person_outline,
                    _feedbackNameController, isDark),
                SizedBox(height: 12),
                _buildCompactInput("Email", Icons.email_outlined,
                    _feedbackEmailController, isDark),
                SizedBox(height: 12),
                TextField(
                  controller: _feedbackMsgController,
                  maxLines: 3,
                  style: TextStyle(
                      fontSize: 14,
                      color: isDark ? Colors.white : Colors.black),
                  decoration: InputDecoration(
                    hintText: "Tulis kritik atau saran Anda disini...",
                    hintStyle: TextStyle(
                        color: isDark ? Colors.grey : Colors.grey[500],
                        fontSize: 13),
                    filled: true,
                    fillColor: isDark ? Color(0xFF334155) : Colors.white,
                    border: OutlineInputBorder(
                      borderRadius: BorderRadius.circular(12),
                      borderSide: BorderSide.none,
                    ),
                    focusedBorder: OutlineInputBorder(
                      borderRadius: BorderRadius.circular(12),
                      borderSide: BorderSide(
                          color: isDark ? Color(0xFFF1F5F9) : Color(0xFF0B62A8),
                          width: 1.5),
                    ),
                    contentPadding: EdgeInsets.all(16),
                  ),
                ),
                SizedBox(height: 16),
                SizedBox(
                  width: double.infinity,
                  child: ElevatedButton(
                    onPressed: _isFeedbackLoading ? null : _handleKirimFeedback, // <--- Panggil fungsi baru
                    style: ElevatedButton.styleFrom(
                      backgroundColor:
                          isDark ? Color(0xFF3B82F6) : Color(0xFF053B73),
                      foregroundColor:
                          isDark ? Color(0xFFF1F5F9) : Colors.white,
                      shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(12)),
                      padding: EdgeInsets.symmetric(vertical: 14),
                      elevation: 0,
                    ),
                    child: _isFeedbackLoading
                        ? SizedBox(
                            height: 20,
                            width: 20,
                            child: CircularProgressIndicator(
                                color: Colors.white, strokeWidth: 2))
                        : Text("Kirim Masukan",
                            style: TextStyle(fontWeight: FontWeight.bold)),
                  ),
                )
              ],
            ),
          ),
        ],
      ),
    );
  }

//home conttent
  Widget _buildHomeContent(bool isDark) {
    return Container(
      decoration: BoxDecoration(
        gradient: LinearGradient(
          begin: Alignment.topCenter,
          end: Alignment.bottomCenter,
          colors: isDark
              ? [Color(0xFF0F172A), Color(0xFF020617)]
              : [Color(0xFFE1EEFF), Colors.white],
          stops: [0.0, 0.7],
        ),
      ),
      child: SafeArea(
        bottom: false,
        child: ListView(
          physics: BouncingScrollPhysics(),
          padding: EdgeInsets.fromLTRB(20, 30, 20, 100),
          children: [
            _buildGreetingHeader(isDark),
            SizedBox(height: 18),
            _buildWeatherCard(isDark),
            SizedBox(height: 16),
            _buildReportCard(isDark),
            SizedBox(height: 18),
            _buildNewsSection(isDark),
            SizedBox(height: 60),
            _buildFeedbackSection(isDark),
          ],
        ),
      ),
    );
  }

  Widget _buildBodyContent(bool isDark) {
    switch (currentIndex) {
      case 0:
        return _buildHomeContent(isDark);
      case 1:
        return NewsPage();
      case 2:
        return MitigationPage();
      case 3:
        return EmergencyPage();
      default:
        return Container();
    }
  }

  Widget _buildBottomNav(bool isDark) {
    return Container(
      margin: EdgeInsets.fromLTRB(18, 0, 18, 24),
      height: 70,
      decoration: BoxDecoration(
        color: isDark ? Color(0xFF0B1220) : Color(0xFF053B73),
        borderRadius: BorderRadius.circular(30),
        boxShadow: [
          BoxShadow(
              color: Colors.black.withOpacity(0.3),
              blurRadius: 10,
              offset: Offset(0, 5))
        ],
      ),
      child: LayoutBuilder(
        builder: (context, constraints) {
          double totalWidth = constraints.maxWidth;
          double itemWidth = totalWidth / 4;
          double currentBubbleWidth = _isAnimating ? 90.0 : 60.0;
          double leftOffset = (currentIndex * itemWidth) +
              (itemWidth / 2) -
              (currentBubbleWidth / 2);

          return Stack(
            children: [
              AnimatedPositioned(
                duration: Duration(milliseconds: 300),
                curve: Curves.easeOutQuint,
                left: leftOffset,
                top: (70 - 60) / 2,
                width: currentBubbleWidth,
                height: 60,
                child: Container(
                  decoration: BoxDecoration(
                    color: isDark ? Color(0xFF1E293B) : Color(0xFFFAFDFF),
                    borderRadius: BorderRadius.circular(30),
                  ),
                ),
              ),
              Row(
                children: [
                  _navItem(Icons.home, 'Rumah', 0, isDark),
                  _navItem(Icons.article, 'Berita', 1, isDark),
                  _navItem(Icons.add_alert, 'Mitigasi', 2, isDark),
                  _navItem(Icons.call, 'Darurat', 3, isDark),
                ],
              ),
            ],
          );
        },
      ),
    );
  }

  Widget _navItem(IconData icon, String label, int idx, bool isDark) {
    bool isActive = (currentIndex == idx);

    return Expanded(
      child: GestureDetector(
        behavior: HitTestBehavior.translucent,
        onTap: () {
          if (currentIndex == idx) return;
          setState(() {
            currentIndex = idx;
            _isAnimating = true;
          });

          Future.delayed(Duration(milliseconds: 250), () {
            if (mounted) {
              setState(() {
                _isAnimating = false;
              });
            }
          });
        },
        child: Container(
          height: 70,
          alignment: Alignment.center,
          child: Column(
            mainAxisSize: MainAxisSize.min,
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              Icon(
                icon,
                size: 24,
                color: isActive
                    ? (isDark ? Color(0xFFF1F5F9) : Color(0xFF053B73))
                    : (isDark ? Colors.grey[400] : Colors.white),
              ),
              SizedBox(height: 4),
              Text(
                label,
                style: TextStyle(
                  color: isActive
                      ? (isDark ? Color(0xFFF1F5F9) : Color(0xFF053B73))
                      : (isDark ? Colors.grey[400] : Colors.white),
                  fontSize: 10,
                  fontWeight: isActive ? FontWeight.bold : FontWeight.normal,
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    bool isDark = MediaQuery.of(context).platformBrightness == Brightness.dark;

    return Scaffold(
      extendBody: true,
      backgroundColor: isDark ? Color(0xFF0F172A) : Colors.white,

      body: AnimatedSwitcher(
        duration: Duration(milliseconds: 600),
        switchInCurve: Curves.easeOutCubic,
        switchOutCurve: Curves.easeInCubic,
        transitionBuilder: (Widget child, Animation<double> animation) {
          return FadeTransition(
            opacity: animation,
            child: ScaleTransition(
              scale: Tween<double>(begin: 0.95, end: 1.0).animate(animation),
              child: child,
            ),
          );
        },
        child: Container(
          key: ValueKey<int>(currentIndex),
          child: _buildBodyContent(isDark), 
        ),
      ),

      bottomNavigationBar: _buildBottomNav(isDark),
    );
  }
  
  // Helper Widget
  Widget _buildCompactInput(String hint, IconData icon, TextEditingController controller, bool isDark) {
    return TextField(
      controller: controller,
      style: TextStyle(fontSize: 14, color: isDark ? Colors.white : Colors.black),
      decoration: InputDecoration(
        prefixIcon: Icon(icon, size: 20, color: isDark ? Colors.grey : Colors.grey[400]),
        hintText: hint,
        hintStyle: TextStyle(color: isDark ? Colors.grey : Colors.grey[500], fontSize: 13),
        filled: true,
        fillColor: isDark ? Color(0xFF334155) : Colors.white,
        border: OutlineInputBorder(borderRadius: BorderRadius.circular(12), borderSide: BorderSide.none),
        contentPadding: EdgeInsets.symmetric(vertical: 0, horizontal: 10),
      ),
    );
  }
}