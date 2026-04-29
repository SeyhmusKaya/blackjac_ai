import 'api_service.dart';

class AIService {
  final ApiService _apiService;

  AIService(this._apiService);

  Future<bool> logUsage(String action, int tokens, String details) async {
    try {
      final response = await _apiService.post('/log-usage', {
        'action': action,
        'tokens': tokens,
        'details': details,
      });

      if (response != null && response['status'] == 'success') {
        return true;
      }
      return false;
    } catch (e) {
      return false;
    }
  }
}
