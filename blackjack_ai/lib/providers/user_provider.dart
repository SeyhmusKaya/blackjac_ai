import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../services/user_service.dart';
import '../providers/auth_provider.dart'; // Import where apiServiceProvider is defined

final userServiceProvider = Provider<UserService>((ref) {
  final apiService = ref.read(apiServiceProvider);
  return UserService(apiService);
});
