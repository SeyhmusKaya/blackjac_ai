class Site {
  final String id;
  final String name;
  final String url;
  final bool isFavorite;
  final Map<String, double>? dealerArea; // {x, y, w, h}
  final Map<String, double>? playerArea; // {x, y, w, h}

  Site({
    required this.id,
    required this.name,
    required this.url,
    this.isFavorite = false,
    this.dealerArea,
    this.playerArea,
  });

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'name': name,
      'url': url,
      'isFavorite': isFavorite,
      'dealerArea': dealerArea,
      'playerArea': playerArea,
    };
  }

  factory Site.fromJson(Map<String, dynamic> json) {
    return Site(
      id: json['id'],
      name: json['name'],
      url: json['url'],
      isFavorite: json['isFavorite'] ?? false,
      dealerArea: json['dealerArea'] != null 
        ? Map<String, double>.from(json['dealerArea']) 
        : null,
      playerArea: json['playerArea'] != null 
        ? Map<String, double>.from(json['playerArea']) 
        : null,
    );
  }

  Site copyWith({
    String? id,
    String? name,
    String? url,
    bool? isFavorite,
    Map<String, double>? dealerArea,
    Map<String, double>? playerArea,
  }) {
    return Site(
      id: id ?? this.id,
      name: name ?? this.name,
      url: url ?? this.url,
      isFavorite: isFavorite ?? this.isFavorite,
      dealerArea: dealerArea ?? this.dealerArea,
      playerArea: playerArea ?? this.playerArea,
    );
  }
}
