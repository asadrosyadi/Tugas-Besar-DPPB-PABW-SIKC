class UmkmProfileModel {
  final String? lat;
  final String? lng;
  final String? alamat;

  UmkmProfileModel({
    this.lat,
    this.lng,
    this.alamat,
  });

  factory UmkmProfileModel.fromJson(Map<String, dynamic> json) {
    return UmkmProfileModel(
      lat: json["lat"]?.toString(),
      lng: json["lng"]?.toString(),
      alamat: json["alamat"]?.toString(),
    );
  }
}
