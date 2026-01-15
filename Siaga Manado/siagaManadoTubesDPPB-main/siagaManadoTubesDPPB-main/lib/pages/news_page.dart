import 'package:flutter/material.dart';
import '../models/news_item.dart';     
import '../controllers/news_controller.dart'; 

class NewsPage extends StatefulWidget {
  @override
  _NewsPageState createState() => _NewsPageState();
}

class _NewsPageState extends State<NewsPage> {
  final NewsController _controller = NewsController();
  late Future<List<NewsItem>> _futureNews;

  int selectedCategoryIndex = 0;
  final List<String> categories = ["Semua", "Bencana", "Listrik", "Lalu Lintas", "Kesehatan"];
  
  bool isSearching = false;
  final TextEditingController _searchController = TextEditingController();

  @override
  void initState() {
    super.initState();
    _futureNews = _controller.fetchAllNews();
  }

  Future<void> _refreshData() async {
    setState(() {
      _futureNews = _controller.fetchAllNews();
    });
  }

  @override
  Widget build(BuildContext context) {
    bool isDark = MediaQuery.of(context).platformBrightness == Brightness.dark;

    Color primaryTextColor = isDark ? Colors.white : Color(0xFF053B73);
    Color secondaryTextColor = isDark ? Colors.white70 : Colors.black54;

    return Scaffold(
      extendBodyBehindAppBar: true,
      backgroundColor: Colors.transparent, 
      
      appBar: AppBar(
        backgroundColor: Colors.transparent, 
        elevation: 0,
        automaticallyImplyLeading: false,
        title: isSearching
            ? TextField(
                controller: _searchController,
                autofocus: true, 
                style: TextStyle(color: primaryTextColor), 
                decoration: InputDecoration(
                  hintText: "Cari berita...",
                  hintStyle: TextStyle(color: secondaryTextColor), 
                  contentPadding: EdgeInsets.symmetric(horizontal: 20, vertical: 12),
                  enabledBorder: OutlineInputBorder(
                    borderRadius: BorderRadius.circular(30),
                    borderSide: BorderSide(color: isDark ? Colors.white54 : Colors.blueGrey, width: 1.0),
                  ),
                  focusedBorder: OutlineInputBorder(
                    borderRadius: BorderRadius.circular(30),
                    borderSide: BorderSide(color: primaryTextColor, width: 2.0),
                  ),
                ),
                onChanged: (value) => setState(() {}),
              )
            : Text(
                "Pusat Informasi",
                style: TextStyle(color: primaryTextColor, fontWeight: FontWeight.bold, fontSize: 22),
              ),
        actions: [
          IconButton(
            icon: Icon(
              isSearching ? Icons.close : Icons.search,
              color: isSearching ? Colors.red : primaryTextColor,
            ),
            onPressed: () {
              setState(() {
                if (isSearching) {
                  isSearching = false;
                  _searchController.clear();
                } else {
                  isSearching = true;
                }
              });
            },
          ),
          SizedBox(width: 10),
        ],
      ),
      
      body: Container(
        width: double.infinity,
        height: double.infinity,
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
          child: Column(
            children: [
              Container(
                height: 50,
                margin: EdgeInsets.symmetric(vertical: 10),
                child: ListView.builder(
                  scrollDirection: Axis.horizontal,
                  padding: EdgeInsets.symmetric(horizontal: 20),
                  itemCount: categories.length,
                  itemBuilder: (context, index) {
                    bool isSelected = selectedCategoryIndex == index;
                    return GestureDetector(
                      onTap: () => setState(() => selectedCategoryIndex = index),
                      child: AnimatedContainer(
                        duration: Duration(milliseconds: 300),
                        margin: EdgeInsets.only(right: 12),
                        padding: EdgeInsets.symmetric(horizontal: 20, vertical: 8),
                        decoration: BoxDecoration(
                          color: isSelected 
                              ? (isDark ? Color(0xFF3B82F6) : Color(0xFF053B73)) 
                              : (isDark ? Colors.white10 : Colors.white),
                          borderRadius: BorderRadius.circular(20),
                          border: isSelected ? null : Border.all(color: Colors.grey.withOpacity(0.3)),
                        ),
                        child: Center(
                          child: Text(
                            categories[index],
                            style: TextStyle(
                              color: isSelected ? Colors.white : (isDark ? Colors.white70 : Colors.grey[600]),
                              fontWeight: FontWeight.w600,
                            ),
                          ),
                        ),
                      ),
                    );
                  },
                ),
              ),

              Expanded(
                child: FutureBuilder<List<NewsItem>>(
                  future: _futureNews, 
                  builder: (context, snapshot) {
                    if (snapshot.connectionState == ConnectionState.waiting) {
                      return Center(child: CircularProgressIndicator());
                    } 
                    else if (snapshot.hasError) {
                      return Center(child: Text("Gagal memuat data", style: TextStyle(color: secondaryTextColor)));
                    } 
                    else if (snapshot.hasData) {
                      List<NewsItem> allNews = snapshot.data!;

                      String currentCategory = categories[selectedCategoryIndex];
                      String searchQuery = _searchController.text.toLowerCase();

                      List<NewsItem> displayedNews = allNews.where((item) {
                        bool matchesCategory = (currentCategory == "Semua") || (item.category.toLowerCase() == currentCategory.toLowerCase());
                        bool matchesSearch = item.title.toLowerCase().contains(searchQuery);
                        return matchesCategory && matchesSearch;
                      }).toList();

                      if (displayedNews.isEmpty) {
                        return Center(
                          child: Column(
                            mainAxisAlignment: MainAxisAlignment.center,
                            children: [
                              Icon(Icons.search_off_rounded, size: 60, color: Colors.grey[400]),
                              Text("Berita tidak ditemukan", style: TextStyle(color: Colors.grey)),
                            ],
                          ),
                        );
                      }

                      return RefreshIndicator(
                        onRefresh: _refreshData,
                        child: ListView.builder(
                          physics: BouncingScrollPhysics(),
                          padding: EdgeInsets.symmetric(horizontal: 20, vertical: 10),
                          itemCount: displayedNews.length,
                          itemBuilder: (context, index) {
                            return _buildInfoCard(
                              news: displayedNews[index], 
                              isDark: isDark,
                            );
                          },
                        ),
                      );
                    }
                    return Container();
                  },
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildInfoCard({required NewsItem news, required bool isDark}) {
    Color textColor = isDark ? Colors.white : Colors.black87;
    Color subTextColor = isDark ? Colors.white70 : Colors.black54;
    Color cardBg = isDark ? Color(0xFF1E293B) : Colors.white;

    return Container(
      margin: EdgeInsets.only(bottom: 16),
      width: double.infinity,
      height: 140, 
      decoration: BoxDecoration(
        color: cardBg,
        borderRadius: BorderRadius.circular(16),
        boxShadow: isDark 
            ? [] 
            : [BoxShadow(color: Colors.black.withOpacity(0.05), blurRadius: 10, offset: Offset(0, 4))],
      ),
      child: Row(
        children: [
          
          Container(
            width: 130,
            height: double.infinity, 
            decoration: BoxDecoration(
              borderRadius: BorderRadius.only(
                topLeft: Radius.circular(16),
                bottomLeft: Radius.circular(16),
              ),
              image: DecorationImage(
                image: AssetImage(news.img), 
                fit: BoxFit.cover, 
              ),
            ),
          ),

          Expanded(
            child: Padding(
              padding: EdgeInsets.all(14), 
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Container(
                        padding: EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                        decoration: BoxDecoration(
                          color: news.cardColor.withOpacity(0.1),
                          borderRadius: BorderRadius.circular(6),
                        ),
                        child: Text(
                          news.category,
                          style: TextStyle(
                            fontSize: 10, 
                            color: news.cardColor, 
                            fontWeight: FontWeight.bold
                          ),
                        ),
                      ),
                      SizedBox(height: 8),
                      
                      Text(
                        news.title, 
                        style: TextStyle(
                          color: textColor, 
                          fontSize: 15, 
                          fontWeight: FontWeight.bold, 
                          height: 1.2
                        ), 
                        maxLines: 2, 
                        overflow: TextOverflow.ellipsis
                      ),
                    ],
                  ),

                  Row(
                    children: [
                      Icon(Icons.access_time_rounded, color: subTextColor, size: 14), 
                      SizedBox(width: 4), 
                      Text(
                        news.date, 
                        style: TextStyle(color: subTextColor, fontSize: 11)
                      )
                    ],
                  )
                ],
              ),
            ),
          ),
        ],
      ),
    );
  }
}