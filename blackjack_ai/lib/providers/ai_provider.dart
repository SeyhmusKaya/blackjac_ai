import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../services/ai_service.dart';
import '../services/api_service.dart';
import '../providers/auth_provider.dart';

final aiServiceProvider = Provider<AIService>((ref) {
  return AIService(ref.read(apiServiceProvider));
});

// Simple state notifier to handle usage logging state
final aiUsageProvider = StateNotifierProvider<AIUsageNotifier, AsyncValue<bool>>((ref) {
  return AIUsageNotifier(ref.read(aiServiceProvider));
});

class AIUsageNotifier extends StateNotifier<AsyncValue<bool>> {
  final AIService _aiService;

  AIUsageNotifier(this._aiService) : super(const AsyncValue.data(false));

  Future<void> logAction(String action, int tokens, String details) async {
    state = const AsyncValue.loading();
    try {
      final success = await _aiService.logUsage(action, tokens, details);
      if (success) {
        state = const AsyncValue.data(true);
      } else {
        state = AsyncValue.error('İşlem kaydedilemedi', StackTrace.current);
      }
    } catch (e, st) {
      state = AsyncValue.error(e, st);
    }
  }
  
  void reset() {
    state = const AsyncValue.data(false);
  }
}
