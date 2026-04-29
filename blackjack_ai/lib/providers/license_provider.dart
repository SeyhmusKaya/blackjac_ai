import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../models/license.dart';
import '../providers/auth_provider.dart';
import '../services/license_service.dart';

final licenseServiceProvider = Provider<LicenseService>((ref) {
  return LicenseService(ref.read(apiServiceProvider));
});

final licenseProvider = FutureProvider<License?>((ref) async {
  final service = ref.read(licenseServiceProvider);
  return service.checkLicense();
});
