import 'dart:convert';
import 'package:shared_preferences/shared_preferences.dart';
import '../models/user.dart';
import '../utils/constants.dart';
import 'api_service.dart';

class AuthService {
  final ApiService _apiService;

  AuthService(this._apiService);

  Future<User?> login(String email, String password, {String? deviceId, String? deviceModel}) async {
    final body = {
      'email': email,
      'password': password,
    };
    
    if (deviceId != null) body['device_id'] = deviceId;
    if (deviceModel != null) body['device_model'] = deviceModel;
    
    final response = await _apiService.post('/login', body);

    if (response != null && response['access_token'] != null) {
      await _saveToken(response['access_token']);
      return User.fromJson(response['user']);
    }
    return null;
  }

  Future<User?> register(String name, String email, String password) async {
    final response = await _apiService.post('/register', {
      'name': name,
      'email': email,
      'password': password,
      'password_confirmation': password,
    });

    if (response != null && response['access_token'] != null) {
      await _saveToken(response['access_token']);
      return User.fromJson(response['user']);
    }
    return null;
  }

  Future<void> logout() async {
    try {
      await _apiService.post('/logout', {});
    } catch (e) {
      // Ignore error on logout
    }
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove(AppConstants.tokenKey);
  }

  Future<void> _saveToken(String token) async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString(AppConstants.tokenKey, token);
  }

  Future<String?> getToken() async {
    final prefs = await SharedPreferences.getInstance();
    return prefs.getString(AppConstants.tokenKey);
  }
  
  Future<User?> getUser() async {
     try {
       final response = await _apiService.get('/user');
       if (response != null) {
         return User.fromJson(response);
       }
     } catch (e) {
       return null;
     }
     return null;
  }
}
