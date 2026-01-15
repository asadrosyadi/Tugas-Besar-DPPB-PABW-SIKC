class CommentModel {
  final int id;
  final String content;
  final String userName;
  final String? reply; // balasan dari umkm (optional)

  CommentModel({
    required this.id,
    required this.content,
    required this.userName,
    this.reply,
  });

  factory CommentModel.fromJson(Map<String, dynamic> json) {
    return CommentModel(
      id: json["id"] ?? 0,

      // fleksibel: backend bisa pakai content/comment/message
     content: json["content"] ??
    json["comment"] ??
    json["message"] ??
    json["isi"] ?? // ✅ tambah ini
    "",


      // fleksibel: user bisa nested atau langsung
      userName: json["user"]?["name"] ??
          json["user_name"] ??
          json["name"] ??
          "Anon",

      // balasan umkm
      reply: json["reply"] ?? json["balasan"],
    );
  }
}
