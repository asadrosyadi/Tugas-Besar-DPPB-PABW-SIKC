class ForumPostModel {
  final int id;
  final String title;
  final String content;
  final String userName;
  final String createdAt;

  ForumPostModel({
    required this.id,
    required this.title,
    required this.content,
    required this.userName,
    required this.createdAt,
  });

  factory ForumPostModel.fromJson(Map<String, dynamic> json) {
    return ForumPostModel(
      id: json["id"] ?? 0,
      title: json["title"] ?? json["judul"] ?? "",
      content: json["content"] ?? json["isi"] ?? json["body"] ?? "",
      userName: json["user_name"] ?? json["user"]?["name"] ?? "Anon",
      createdAt: json["created_at"]?.toString() ?? "",
    );
  }
}
