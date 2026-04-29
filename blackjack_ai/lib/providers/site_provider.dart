import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:uuid/uuid.dart';
import '../models/site.dart';
import '../services/site_service.dart';

final siteServiceProvider = Provider((ref) => SiteService());

final sitesProvider = StateNotifierProvider<SitesNotifier, AsyncValue<List<Site>>>((ref) {
  return SitesNotifier(ref.read(siteServiceProvider));
});

class SitesNotifier extends StateNotifier<AsyncValue<List<Site>>> {
  final SiteService _service;
  final _uuid = const Uuid();

  SitesNotifier(this._service) : super(const AsyncValue.loading()) {
    loadSites();
  }

  Future<void> loadSites() async {
    try {
      final sites = await _service.getSites();
      // Sort by favorite first
      sites.sort((a, b) {
        if (a.isFavorite && !b.isFavorite) return -1;
        if (!a.isFavorite && b.isFavorite) return 1;
        return 0;
      });
      state = AsyncValue.data(sites);
    } catch (e, st) {
      state = AsyncValue.error(e, st);
    }
  }

  Future<void> addSite(String name, String url) async {
    try {
      // Validate and format URL
      String formattedUrl = url.trim();
      if (!formattedUrl.startsWith('http://') && !formattedUrl.startsWith('https://')) {
        formattedUrl = 'https://$formattedUrl';
      }

      final newSite = Site(
        id: _uuid.v4(),
        name: name,
        url: formattedUrl,
      );
      
      await _service.saveSite(newSite);
      await loadSites();
    } catch (e) {
      // Handle error
    }
  }

  Future<void> updateSite(Site site) async {
    await _service.saveSite(site);
    await loadSites();
  }

  Future<void> deleteSite(String id) async {
    await _service.deleteSite(id);
    await loadSites();
  }

  Future<void> toggleFavorite(String id) async {
    await _service.toggleFavorite(id);
    await loadSites();
  }
}
