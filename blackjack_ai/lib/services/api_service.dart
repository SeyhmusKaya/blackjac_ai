import 'dart:convert';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';
import '../utils/constants.dart';

class ApiService {
  Future<Map<String, String>> _getHeaders() async {
    final prefs = await SharedPreferences.getInstance();
    final token = prefs.getString(AppConstants.tokenKey);
    return {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      if (token != null) 'Authorization': 'Bearer $token',
    };
  }

  Future<dynamic> get(String endpoint) async {
    final url = Uri.parse('${AppConstants.baseUrl}$endpoint');
    final headers = await _getHeaders();

    final response = await http.get(url, headers: headers);
    return _handleResponse(response);
  }

  Future<dynamic> post(String endpoint, Map<String, dynamic> body) async {
    final url = Uri.parse('${AppConstants.baseUrl}$endpoint');
    final headers = await _getHeaders();

    final response = await http.post(
      url,
      headers: headers,
      body: jsonEncode(body),
    );
    return _handleResponse(response);
  }

  dynamic _handleResponse(http.Response response) {
    if (response.statusCode >= 200 && response.statusCode < 300) {
      if (response.body.isEmpty) return null;
      // Use utf8.decode to ensure correct character encoding
      return jsonDecode(utf8.decode(response.bodyBytes));
    } else {
      // Try to parse error message from JSON body
      String errorMessage = response.body;
      try {
        final decoded = jsonDecode(utf8.decode(response.bodyBytes));
        if (decoded is Map) {
           if (decoded.containsKey('message')) {
             errorMessage = decoded['message'];
           }
           // detailed errors
           if (decoded.containsKey('errors')) {
             // If there are validation errors, append them? 
             // Usually message is enough: "E-posta adresi geçersiz."
           }
        }
      } catch (_) {}
      
      throw Exception('API Error: ${response.statusCode} - $errorMessage');
    }
  }
}
