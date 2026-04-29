import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:shared_preferences/shared_preferences.dart';

// Keys for SharedPreferences
class SettingsKeys {
  static const String deckCount = 'deck_count';
  static const String username = 'player_username';
}

// Provider for SharedPreferences instance
final sharedPreferencesProvider = Provider<SharedPreferences>((ref) {
  throw UnimplementedError();
});

// Provider for Deck Count (defaults to 4)
final deckCountProvider = StateNotifierProvider<DeckCountNotifier, int>((ref) {
  final prefs = ref.watch(sharedPreferencesProvider);
  return DeckCountNotifier(prefs);
});

class DeckCountNotifier extends StateNotifier<int> {
  final SharedPreferences _prefs;

  DeckCountNotifier(this._prefs) : super(_prefs.getInt(SettingsKeys.deckCount) ?? 4);

  Future<void> setDeckCount(int count) async {
    state = count;
    await _prefs.setInt(SettingsKeys.deckCount, count);
  }
}

// Provider for Username
final usernameProvider = StateNotifierProvider<UsernameNotifier, String?>((ref) {
  final prefs = ref.watch(sharedPreferencesProvider);
  return UsernameNotifier(prefs);
});

class UsernameNotifier extends StateNotifier<String?> {
  final SharedPreferences _prefs;

  UsernameNotifier(this._prefs) : super(_prefs.getString(SettingsKeys.username));

  Future<void> setUsername(String name) async {
    state = name;
    if (name.isEmpty) {
      await _prefs.remove(SettingsKeys.username);
    } else {
      await _prefs.setString(SettingsKeys.username, name);
    }
  }
}
