import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../models/user.dart';
import '../services/api_service.dart';
import '../services/auth_service.dart';

final apiServiceProvider = Provider<ApiService>((ref) => ApiService());

final authServiceProvider = Provider<AuthService>((ref) {
  return AuthService(ref.read(apiServiceProvider));
});

final authStateProvider = StateNotifierProvider<AuthNotifier, AsyncValue<User?>>((ref) {
  return AuthNotifier(ref.read(authServiceProvider));
});

class AuthNotifier extends StateNotifier<AsyncValue<User?>> {
  final AuthService _authService;

  AuthNotifier(this._authService) : super(const AsyncValue.loading()) {
    checkLoginStatus();
  }

  Future<void> checkLoginStatus() async {
    try {
      final token = await _authService.getToken();
      if (token != null) {
        final user = await _authService.getUser();
        if (user != null) {
          state = AsyncValue.data(user);
        } else {
          state = const AsyncValue.data(null);
        }
      } else {
        state = const AsyncValue.data(null);
      }
    } catch (e, st) {
      state = AsyncValue.error(e, st);
    }
  }

  Future<void> login(String email, String password, {String? deviceId, String? deviceModel}) async {
    // state = const AsyncValue.loading(); // Removing this to prevent UI unmount
    try {
      final user = await _authService.login(email, password, deviceId: deviceId, deviceModel: deviceModel);
      if (user != null) {
        state = AsyncValue.data(user);
      } else {
        // state = const AsyncValue.data(null); // Not needed if we didn't change it
        throw Exception('Giriş başarısız');
      }
    } catch (e) {
      // state = const AsyncValue.data(null); // Not needed
      rethrow;
    }
  }

  Future<void> register(String name, String email, String password) async {
    // state = const AsyncValue.loading();
    try {
      final user = await _authService.register(name, email, password);
      if (user != null) {
        state = AsyncValue.data(user);
      } else {
        throw Exception('Kayıt başarısız');
      }
    } catch (e) {
      rethrow;
    }
  }

  Future<void> logout() async {
    await _authService.logout();
    state = const AsyncValue.data(null);
  }
}
