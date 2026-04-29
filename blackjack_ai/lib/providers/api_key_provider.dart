import 'package:flutter_riverpod/flutter_riverpod.dart';

// Stores the OpenAI API Key in memory to avoid repeated fetching
final apiKeyProvider = StateProvider<String?>((ref) => null);
