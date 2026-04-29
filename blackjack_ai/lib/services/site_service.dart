import 'dart:convert';
import 'package:shared_preferences/shared_preferences.dart';
import '../models/site.dart';

class SiteService {
  static const String _storageKey = 'saved_sites';

  Future<List<Site>> getSites() async {
    final prefs = await SharedPreferences.getInstance();
    final String? sitesJson = prefs.getString(_storageKey);
    if (sitesJson == null) return [];

    final List<dynamic> decoded = jsonDecode(sitesJson);
    return decoded.map((e) => Site.fromJson(e)).toList();
  }

  Future<void> saveSite(Site site) async {
    final sites = await getSites();
    final index = sites.indexWhere((s) => s.id == site.id);
    if (index >= 0) {
      sites[index] = site;
    } else {
      sites.add(site);
    }
    await _saveSitesToDisk(sites);
  }

  Future<void> deleteSite(String id) async {
    final sites = await getSites();
    sites.removeWhere((s) => s.id == id);
    await _saveSitesToDisk(sites);
  }

  Future<void> toggleFavorite(String id) async {
    final sites = await getSites();
    final index = sites.indexWhere((s) => s.id == id);
    if (index != -1) {
      final site = sites[index];
      sites[index] = site.copyWith(isFavorite: !site.isFavorite);
      await _saveSitesToDisk(sites);
    }
  }

  Future<void> _saveSitesToDisk(List<Site> sites) async {
    final prefs = await SharedPreferences.getInstance();
    final String encoded = jsonEncode(sites.map((e) => e.toJson()).toList());
    await prefs.setString(_storageKey, encoded);
  }
}
