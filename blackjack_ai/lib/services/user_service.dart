import 'api_service.dart';

class UserService {
  final ApiService _apiService;

  UserService(this._apiService);

  Future<void> sendHeartbeat() async {
    try {
      await _apiService.post('/update-status', {
        'status': 'online',
      });
    } catch (e) {
      // Fail silently for heartbeat
      print('Heartbeat error: $e');
    }
  }
}
