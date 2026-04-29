import 'package:package_info_plus/package_info_plus.dart';
import 'package:url_launcher/url_launcher.dart';
import 'api_service.dart';
import 'dart:io';

class AppVersionService {
  final ApiService _apiService;

  AppVersionService(this._apiService);

  Future<Map<String, dynamic>?> checkVersion() async {
    try {
      final packageInfo = await PackageInfo.fromPlatform();
      final currentVersion = packageInfo.version;

      final response = await _apiService.get('/app-version?platform=${Platform.isAndroid ? 'android' : 'ios'}&current_version=$currentVersion');
      
      if (response != null) {
        return {
          'current_version': currentVersion,
          'remote_version': response['version'],
          'force_update': response['force_update'] ?? false,
          'download_url': response['download_url'],
          'needs_update': _compareVersions(response['version'], currentVersion),
        };
      }
      return null;
    } catch (e) {
      return null;
    }
  }

  bool _compareVersions(String? remote, String current) {
    if (remote == null) return false;
    // Simple comparison: if remote != current (can be improved to semantic versioning comparison)
    return remote != current;
  }

  Future<void> launchUpdateUrl(String url) async {
    final uri = Uri.parse(url);
    if (await canLaunchUrl(uri)) {
      await launchUrl(uri, mode: LaunchMode.externalApplication);
    }
  }
}
