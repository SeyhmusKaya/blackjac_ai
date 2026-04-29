import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:device_info_plus/device_info_plus.dart';
import 'dart:io';
import '../../providers/auth_provider.dart';
import '../../constants/app_colors.dart';
import 'register_screen.dart';

class LoginScreen extends ConsumerStatefulWidget {
  const LoginScreen({super.key});

  @override
  ConsumerState<LoginScreen> createState() => _LoginScreenState();
}

class _LoginScreenState extends ConsumerState<LoginScreen> {
  final _formKey = GlobalKey<FormState>();
  final _emailController = TextEditingController();
  final _passwordController = TextEditingController();

  bool _isLoading = false;

  Future<void> _login() async {
    if (_formKey.currentState!.validate()) {
      setState(() => _isLoading = true);
      
      // Get device info
      String? deviceId;
      String? deviceModel;
      
      try {
        final deviceInfo = DeviceInfoPlugin();
        if (Platform.isAndroid) {
          final androidInfo = await deviceInfo.androidInfo;
          deviceId = androidInfo.id; // Unique Android ID
          deviceModel = '${androidInfo.brand} ${androidInfo.model}';
        } else if (Platform.isIOS) {
          final iosInfo = await deviceInfo.iosInfo;
          deviceId = iosInfo.identifierForVendor; // Unique iOS ID
          deviceModel = '${iosInfo.name} ${iosInfo.model}';
        }
      } catch (e) {
        // Fallback if device info fails
        deviceId = 'unknown';
        deviceModel = 'Unknown Device';
      }
      
      try {
        await ref.read(authStateProvider.notifier).login(
              _emailController.text,
              _passwordController.text,
              deviceId: deviceId,
              deviceModel: deviceModel,
            );
      } catch (e) {
        if (mounted) {
           setState(() => _isLoading = false);
           String errorMessage = e.toString().replaceAll('Exception: ', '').replaceAll('API Error: 401 - ', '').replaceAll('API Error: 422 - ', '');
           
           if (errorMessage.contains("Giriş bilgileri hatalı")) {
             errorMessage = "Giriş bilgileri hatalı, lütfen kontrol ediniz.";
           }

            ScaffoldMessenger.of(context).showSnackBar(
              SnackBar(
                content: Row(
                  children: [
                    const Icon(Icons.error_outline, color: Colors.white),
                    const SizedBox(width: 10),
                    Expanded(child: Text(errorMessage, style: const TextStyle(color: Colors.white))),
                  ],
                ),
                backgroundColor: Colors.redAccent.withValues(alpha: 0.9),
                behavior: SnackBarBehavior.floating,
                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                margin: const EdgeInsets.all(20),
                elevation: 4,
                duration: const Duration(seconds: 4),
              ),
            );
        }
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    // final authState = ref.watch(authStateProvider); // Remove this since we manage loading locally

    return Scaffold(
      backgroundColor: Colors.grey[900],
      body: Center(
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(24.0),
          child: Form(
            key: _formKey,
            child: Column(
              mainAxisAlignment: MainAxisAlignment.center,
              crossAxisAlignment: CrossAxisAlignment.stretch,
              children: [
                Image.asset(
                  'assets/images/alvexa-full.png',
                  height: 150,
                  fit: BoxFit.contain,
                ),
                const SizedBox(height: 48),
                TextFormField(
                  controller: _emailController,
                  style: const TextStyle(color: Colors.white),
                  decoration: InputDecoration(
                    labelText: 'E-posta',
                    labelStyle: const TextStyle(color: Colors.grey),
                    prefixIcon: const Icon(Icons.email_outlined, color: AppColors.emerald),
                    enabledBorder: OutlineInputBorder(
                      borderRadius: BorderRadius.circular(12),
                      borderSide: BorderSide(color: Colors.grey[800]!),
                    ),
                    focusedBorder: OutlineInputBorder(
                      borderRadius: BorderRadius.circular(12),
                      borderSide: const BorderSide(color: AppColors.emerald),
                    ),
                    filled: true,
                    fillColor: Colors.grey[850],
                  ),
                  validator: (value) =>
                      value!.isEmpty ? 'Lütfen e-posta giriniz' : null,
                ),
                const SizedBox(height: 16),
                TextFormField(
                  controller: _passwordController,
                  obscureText: true,
                  style: const TextStyle(color: Colors.white),
                  decoration: InputDecoration(
                    labelText: 'Şifre',
                    labelStyle: const TextStyle(color: Colors.grey),
                    prefixIcon: const Icon(Icons.lock_outline, color: AppColors.emerald),
                    enabledBorder: OutlineInputBorder(
                      borderRadius: BorderRadius.circular(12),
                      borderSide: BorderSide(color: Colors.grey[800]!),
                    ),
                    focusedBorder: OutlineInputBorder(
                      borderRadius: BorderRadius.circular(12),
                      borderSide: const BorderSide(color: AppColors.emerald),
                    ),
                    filled: true,
                    fillColor: Colors.grey[850],
                  ),
                  validator: (value) =>
                      value!.isEmpty ? 'Lütfen şifre giriniz' : null,
                ),
                const SizedBox(height: 24),
                ElevatedButton(
                  onPressed: _isLoading ? null : _login,
                  style: ElevatedButton.styleFrom(
                    backgroundColor: AppColors.emerald,
                    padding: const EdgeInsets.symmetric(vertical: 16),
                    shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(12),
                    ),
                  ),
                  child: _isLoading
                      ? const CircularProgressIndicator(color: Colors.white)
                      : const Text(
                          'GİRİŞ YAP',
                          style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.bold,
                            color: Colors.white,
                          ),
                        ),
                ),
                const SizedBox(height: 16),
                TextButton(
                  onPressed: () {
                    Navigator.push(
                      context,
                      MaterialPageRoute(builder: (context) => const RegisterScreen()),
                    );
                  },
                  child: const Text(
                    'Hesabınız yok mu? Kayıt Olun',
                    style: TextStyle(color: AppColors.emeraldAccent),
                  ),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }
}
