import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../services/app_version_service.dart';
import '../providers/auth_provider.dart';

final appVersionServiceProvider = Provider<AppVersionService>((ref) {
  return AppVersionService(ref.read(apiServiceProvider));
});

final appVersionProvider = FutureProvider<Map<String, dynamic>?>((ref) async {
   // We might want to delay this check or trigger it manually in Splash/Home
   final service = ref.read(appVersionServiceProvider);
   return service.checkVersion();
});
