import '../models/license.dart';
import 'api_service.dart';

class LicenseService {
  final ApiService _apiService;

  LicenseService(this._apiService);

  Future<License?> checkLicense() async {
    try {
      final response = await _apiService.get('/check-license');

      if (response != null) {
          // Check for the new response format from backend
          if (response['has_license'] == true && response['license'] != null) {
             return License.fromJson(response['license']);
          }
          
          // Fallback for any legacy response
          if (response['status'] == 'active' && response['license'] != null) {
            return License.fromJson(response['license']);
          }
      }
      return null;
    } catch (e) {
      return null;
    }
  }
}
