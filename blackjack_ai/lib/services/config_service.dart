import '../services/api_service.dart';

class ConfigService {
  final ApiService _apiService;

  ConfigService(this._apiService);

  Future<Map<String, dynamic>?> getConfig() async {
    try {
      final response = await _apiService.get('/config');
      return response;
    } catch (e) {
      print('Config fetch error: $e');
      return null;
    }
  }

  Future<String?> getOpenAIKey() async {
    final config = await getConfig();
    return config?['openai_api_key'];
  }
}
