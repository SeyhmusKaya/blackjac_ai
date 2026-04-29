class License {
  final int id;
  final String licenseKey;
  final String status;
  final DateTime startsAt;
  final DateTime expiresAt;

  License({
    required this.id,
    required this.licenseKey,
    required this.status,
    required this.startsAt,
    required this.expiresAt,
  });

  factory License.fromJson(Map<String, dynamic> json) {
    return License(
      id: json['id'],
      licenseKey: json['license_key'],
      status: json['status'],
      startsAt: json['starts_at'] != null 
          ? DateTime.parse(json['starts_at']) 
          : (json['created_at'] != null ? DateTime.parse(json['created_at']) : DateTime.now()),
      expiresAt: DateTime.parse(json['expires_at']),
    );
  }
}
