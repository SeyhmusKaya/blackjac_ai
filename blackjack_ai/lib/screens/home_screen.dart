import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:intl/intl.dart';
import '../providers/app_version_provider.dart';
import '../providers/auth_provider.dart';
import '../providers/license_provider.dart';
import '../providers/site_provider.dart';
import '../models/site.dart';
import 'game_webview_screen.dart'; 
import '../constants/app_colors.dart'; 
import 'dart:async';
import '../providers/settings_provider.dart'; 
import '../providers/user_provider.dart'; 
import '../providers/api_key_provider.dart';
import '../services/config_service.dart'; // Needed for fetching key
import '../services/api_service.dart';    // Needed for fetching key 

class HomeScreen extends ConsumerStatefulWidget {
  const HomeScreen({super.key});

  @override
  ConsumerState<HomeScreen> createState() => _HomeScreenState();
}

class _HomeScreenState extends ConsumerState<HomeScreen> {

  // _urlController is no longer needed in the main body, will be used in dialog
  Timer? _heartbeatTimer;

  @override
  void initState() {
    super.initState();
    // Start heartbeat timer
    _sendHeartbeat();
    
    _heartbeatTimer = Timer.periodic(const Duration(minutes: 2), (timer) {
      _sendHeartbeat();
    });

    // Pre-fetch API Key for performance
    Future.microtask(() async {
      final configService = ConfigService(ApiService());
      final key = await configService.getOpenAIKey();
      if (mounted && key != null) {
        ref.read(apiKeyProvider.notifier).state = key;
        print("API Key cached successfully.");
      }
    });
  }

  @override
  void dispose() {
    _heartbeatTimer?.cancel();
    super.dispose();
  }

  Future<void> _sendHeartbeat() async {
    final userState = ref.read(authStateProvider);
    if (userState.value != null) {
       await ref.read(userServiceProvider).sendHeartbeat();
    }
  }

  @override
  Widget build(BuildContext context) {
    final userAsync = ref.watch(authStateProvider);
    final licenseAsync = ref.watch(licenseProvider);
    final sitesAsync = ref.watch(sitesProvider);
    
    // Listen for App Version updates
    ref.listen(appVersionProvider, (previous, next) {
      next.whenData((data) {
        if (data != null && data['needs_update'] == true) {
            final isForce = data['force_update'] == true;
            Future.delayed(Duration.zero, () {
               if (context.mounted) {
                 _showUpdateDialog(context, isForce, data['download_url']);
               }
            });
        }
      });
    });

    return Scaffold(
      backgroundColor: const Color(0xFF121212),
      appBar: AppBar(
        title: Image.asset(
          'assets/images/test.png',
          height: 32, // Adjusted for AppBar
          fit: BoxFit.contain,
        ),
        backgroundColor: Colors.transparent,
        elevation: 0,
        actions: [
          IconButton(
            icon: const Icon(Icons.settings, color: Colors.grey),
            onPressed: () => _showSettingsDialog(context),
          ),
          IconButton(
            icon: const Icon(Icons.add, color: AppColors.emeraldAccent),
            onPressed: () => _showAddSiteDialog(context),
          ),
          IconButton(
            icon: const Icon(Icons.logout, color: Colors.redAccent),
            onPressed: () {
              ref.read(authStateProvider.notifier).logout();
            },
          ),
        ],
      ),
      body: userAsync.when(
        data: (user) {
          if (user == null) return const Center(child: Text("Oturum açılmadı"));
          return RefreshIndicator(
            onRefresh: () async {
               ref.invalidate(licenseProvider);
               ref.invalidate(sitesProvider);
            },
            child: ListView(
              padding: const EdgeInsets.all(20),
              children: [
                // Header
                Text(
                  'Hoş geldin,',
                  style: TextStyle(color: Colors.grey[400], fontSize: 16),
                ),
                Text(
                  user.name,
                  style: const TextStyle(
                    color: Colors.white,
                    fontSize: 28,
                    fontWeight: FontWeight.bold,
                  ),
                ),
                const SizedBox(height: 30),
                
                // License Card
                licenseAsync.when(
                  data: (license) {
                    if (license == null) return _buildNoLicenseCard();
                    return _buildLicenseCard(license);
                  },
                  loading: () => const Center(child: CircularProgressIndicator()),
                  error: (e, stack) => _buildErrorCard(e.toString()),
                ),

                const SizedBox(height: 30),

                // Sites Grid (Only if license is valid)
                if (licenseAsync.value != null) ...[
                   const Text(
                    "CANLI CASINO SİTELERİ",
                    style: TextStyle(
                      color: Colors.grey, 
                      fontSize: 12, 
                      fontWeight: FontWeight.bold, 
                      letterSpacing: 1.2
                    ),
                  ),
                  const SizedBox(height: 15),
                  
                  sitesAsync.when(
                    data: (sites) {
                      if (sites.isEmpty) {
                        return _buildEmptySitesState();
                      }
                      return GridView.builder(
                        shrinkWrap: true,
                        physics: const NeverScrollableScrollPhysics(),
                        gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
                          crossAxisCount: 2,
                          crossAxisSpacing: 15,
                          mainAxisSpacing: 15,
                          childAspectRatio: 1.3,
                        ),
                        itemCount: sites.length,
                        itemBuilder: (context, index) {
                          final site = sites[index];
                          return _buildSiteCard(site);
                        },
                      );
                    },
                    loading: () => const Center(child: CircularProgressIndicator()),
                    error: (e, s) => Text("Siteler yüklenemedi: $e", style: const TextStyle(color: Colors.red)),
                  ),
                ],
              ],
            ),
          );
        },
        loading: () => const Center(child: CircularProgressIndicator()),
        error: (e, stack) => Center(child: Text('Hata: $e')),
      ),
    );
  }

  Widget _buildSiteCard(Site site) {
    return InkWell(
      onTap: () {
          Navigator.push(
            context,
            MaterialPageRoute(
              builder: (context) => GameWebViewScreen(
                site: site
              ),
            ),
          );
      },
      borderRadius: BorderRadius.circular(20),
      child: Container(
        decoration: BoxDecoration(
          color: Colors.grey[900],
          borderRadius: BorderRadius.circular(20),
          border: Border.all(color: site.isFavorite ? AppColors.emerald : Colors.grey[800]!),
          boxShadow: [
            if (site.isFavorite)
              BoxShadow(
                color: AppColors.emerald.withValues(alpha: 0.1),
                blurRadius: 10,
                offset: const Offset(0, 4),
              ),
          ],
        ),
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          mainAxisAlignment: MainAxisAlignment.spaceBetween,
          children: [
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                const Icon(Icons.public, color: Colors.grey, size: 20),
                Row(
                  children: [
                    GestureDetector(
                      onTap: () {
                        ref.read(sitesProvider.notifier).toggleFavorite(site.id);
                      },
                      child: Icon(
                        site.isFavorite ? Icons.star : Icons.star_border,
                        color: site.isFavorite ? Colors.yellowAccent : Colors.grey,
                      ),
                    ),
                    const SizedBox(width: 10),
                    GestureDetector(
                      onTap: () => _showDeleteConfirmation(context, site),
                      child: const Icon(Icons.delete_outline, color: Colors.redAccent, size: 20),
                    ),
                  ],
                ),
              ],
            ),
            Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  site.name,
                  maxLines: 1,
                  overflow: TextOverflow.ellipsis,
                  style: const TextStyle(
                    color: Colors.white,
                    fontSize: 16,
                    fontWeight: FontWeight.bold,
                  ),
                ),
                const SizedBox(height: 4),
                Text(
                  site.url,
                  maxLines: 1,
                  overflow: TextOverflow.ellipsis,
                  style: TextStyle(color: Colors.grey[600], fontSize: 10),
                ),
              ],
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildEmptySitesState() {
    return Center(
      child: Padding(
        padding: const EdgeInsets.all(20.0),
        child: Column(
          children: [
            Icon(Icons.dashboard_customize_outlined, size: 48, color: Colors.grey[800]),
            const SizedBox(height: 10),
            Text(
              "Henüz site eklenmedi",
              style: TextStyle(color: Colors.grey[600]),
            ),
            TextButton.icon(
              onPressed: () => _showAddSiteDialog(context),
              icon: const Icon(Icons.add_circle_outline, color: AppColors.emerald),
              label: const Text("Site Ekle", style: TextStyle(color: AppColors.emerald)),
            )
          ],
        ),
      ),
    );
  }

  // ... License Cards and Logic (Same as before but improved)
  Widget _buildLicenseCard(license) {
     final dateFormat = DateFormat('dd.MM.yyyy');
    final isExpired = license.expiresAt.isBefore(DateTime.now());
    final daysRemaining = license.expiresAt.difference(DateTime.now()).inDays + 1;

    return Container(
      padding: const EdgeInsets.all(20),
      decoration: BoxDecoration(
        color: Colors.grey[900],
        borderRadius: BorderRadius.circular(20),
        border: Border.all(
          color: isExpired ? Colors.red.withValues(alpha: 0.5) : AppColors.emerald.withValues(alpha: 0.5),
        ),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              Text('LİSANS DURUMU', style: TextStyle(color: Colors.grey[500], fontSize: 12, fontWeight: FontWeight.bold)),
               Container(
                padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                decoration: BoxDecoration(
                  color: isExpired ? Colors.red.withValues(alpha: 0.2) : AppColors.emerald.withValues(alpha: 0.2),
                  borderRadius: BorderRadius.circular(20),
                ),
                child: Text(
                  isExpired ? 'SÜRESİ DOLDU' : 'AKTİF',
                  style: TextStyle(color: isExpired ? Colors.redAccent : AppColors.emeraldAccent, fontSize: 12, fontWeight: FontWeight.bold),
                ),
              ),
            ],
          ),
          const SizedBox(height: 15),
          Row(
            children: [
              Icon(Icons.timer_outlined, color: Colors.grey[400], size: 20),
              const SizedBox(width: 8),
              Text(
                isExpired ? "0 Gün Kaldı" : "$daysRemaining Gün Kaldı",
                style: const TextStyle(color: Colors.white, fontSize: 22, fontWeight: FontWeight.bold),
              ),
            ],
          ),
           const SizedBox(height: 15),
           Divider(color: Colors.grey[800]),
           const SizedBox(height: 10),
           Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              _buildInfoColumn('Başlangıç', dateFormat.format(license.startsAt)),
              _buildInfoColumn('Bitiş', dateFormat.format(license.expiresAt)),
            ],
          ),
        ],
      ),
    );
  }
   Widget _buildNoLicenseCard() {
    return Container(
      padding: const EdgeInsets.all(20),
      decoration: BoxDecoration(
        color: Colors.grey[900],
        borderRadius: BorderRadius.circular(20),
        border: Border.all(color: Colors.orange.withValues(alpha: 0.5)),
      ),
      child: const Column(
        children: [
          Icon(Icons.warning_amber_rounded, color: Colors.orange, size: 40),
          SizedBox(height: 10),
          Text(
            'Aktif Lisans Bulunamadı',
            style: TextStyle(color: Colors.white, fontSize: 18, fontWeight: FontWeight.bold),
          ),
        ],
      ),
    );
  }

  Widget _buildErrorCard(String error) {
    return Container(
      padding: const EdgeInsets.all(20),
       decoration: BoxDecoration(
        color: Colors.red[900]!.withValues(alpha: 0.2),
        borderRadius: BorderRadius.circular(20),
        border: Border.all(color: Colors.red),
      ),
      child: Text('Hata: $error', style: const TextStyle(color: Colors.white)),
    );
  }

  Widget _buildInfoColumn(String label, String value) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          label,
          style: TextStyle(color: Colors.grey[500], fontSize: 12),
        ),
        const SizedBox(height: 4),
        Text(
          value,
          style: const TextStyle(color: Colors.white, fontSize: 16, fontWeight: FontWeight.w600),
        ),
      ],
    );
  }

  void _showAddSiteDialog(BuildContext context) {
    final nameController = TextEditingController();
    final urlController = TextEditingController();

    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        backgroundColor: Colors.grey[900],
        title: const Text("Yeni Site Ekle", style: TextStyle(color: Colors.white)),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            TextField(
              controller: nameController,
              style: const TextStyle(color: Colors.white),
              decoration: const InputDecoration(
                labelText: "Site Adı",
                labelStyle: TextStyle(color: Colors.grey),
                enabledBorder: UnderlineInputBorder(borderSide: BorderSide(color: Colors.grey)),
              ),
            ),
            const SizedBox(height: 10),
            TextField(
              controller: urlController,
              style: const TextStyle(color: Colors.white),
              decoration: const InputDecoration(
                labelText: "URL (örn: casino.com)",
                labelStyle: TextStyle(color: Colors.grey),
                enabledBorder: UnderlineInputBorder(borderSide: BorderSide(color: Colors.grey)),
              ),
            ),
          ],
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context),
            child: const Text("İptal", style: TextStyle(color: Colors.grey)),
          ),
          ElevatedButton(
            style: ElevatedButton.styleFrom(backgroundColor: AppColors.emerald),
            onPressed: () {
              if (nameController.text.isNotEmpty && urlController.text.isNotEmpty) {
                 ref.read(sitesProvider.notifier).addSite(nameController.text, urlController.text);
                 Navigator.pop(context);
              }
            },
            child: const Text("Ekle", style: TextStyle(color: Colors.white)),
          ),
        ],
      ),
    );
  }

  void _showSettingsDialog(BuildContext context) {
    showDialog(
      context: context,
      builder: (context) => Consumer(
        builder: (context, ref, child) {
          final deckCount = ref.watch(deckCountProvider);
          return AlertDialog(
            backgroundColor: Colors.grey[900],
            title: Row(
              children: [
                const Icon(Icons.settings, color: Colors.white),
                const SizedBox(width: 10),
                const Text("Ayarlar", style: TextStyle(color: Colors.white)),
              ],
            ),
            content: Column(
              mainAxisSize: MainAxisSize.min,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text(
                  "Deste Sayısı",
                  style: TextStyle(color: Colors.white, fontSize: 16, fontWeight: FontWeight.bold),
                ),
                const SizedBox(height: 5),
                const Text(
                  "Oyunun kaç deste ile oynandığını seçin. Bu, Basic Strategy analizini etkiler.",
                  style: TextStyle(color: Colors.grey, fontSize: 12),
                ),
                const SizedBox(height: 20),
                DropdownButtonFormField<int>(
                  value: deckCount,
                  dropdownColor: Colors.grey[850],
                  style: const TextStyle(color: Colors.white),
                  decoration: InputDecoration(
                    filled: true,
                    fillColor: Colors.grey[800],
                    border: OutlineInputBorder(borderRadius: BorderRadius.circular(10)),
                  ),
                  items: [1, 2, 4, 6, 8].map((e) => DropdownMenuItem(
                    value: e,
                    child: Text("$e Deste"),
                  )).toList(),
                  onChanged: (val) {
                    if (val != null) {
                      ref.read(deckCountProvider.notifier).setDeckCount(val);
                    }
                  },
                ),
              ],
            ),
            actions: [
              TextButton(
                onPressed: () => Navigator.pop(context),
                child: const Text("Tamam", style: TextStyle(color: AppColors.emerald)),
              ),
            ],
          );
        },
      ),
    );
  }

  void _showUpdateDialog(BuildContext context, bool isForce, String? url) {
     showDialog(
      context: context,
      barrierDismissible: !isForce,
      builder: (context) => PopScope(
        canPop: !isForce,
        onPopInvokedWithResult: (didPop, result) async {
           // logic handled by canPop
        },
        child: AlertDialog(
          backgroundColor: Colors.grey[900],
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(20)),
          title: const Text("Yeni Güncelleme Mevcut", style: TextStyle(color: Colors.white)),
          content: Text(
            isForce 
             ? "Kullanıma devam etmek için uygulamayı güncellemeniz gerekmektedir."
             : "Uygulamanın yeni bir sürümü mevcut. Güncellemek ister misiniz?",
            style: const TextStyle(color: Colors.grey),
          ),
          actions: [
            if (!isForce)
              TextButton(
                onPressed: () => Navigator.pop(context),
                child: const Text("Daha Sonra", style: TextStyle(color: Colors.grey)),
              ),
            ElevatedButton(
              style: ElevatedButton.styleFrom(backgroundColor: AppColors.emerald),
              onPressed: () {
                 if (url != null) {
                    ref.read(appVersionServiceProvider).launchUpdateUrl(url);
                 }
              },
              child: const Text("Güncelle", style: TextStyle(color: Colors.white)),
            ),
          ],
        ),
      ),
    );
  }

  void _showDeleteConfirmation(BuildContext context, Site site) {
    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        backgroundColor: Colors.grey[900],
        title: const Text("Siteyi Sil", style: TextStyle(color: Colors.white)),
        content: const Text("Bu siteyi silmek istediğinize emin misiniz?", style: TextStyle(color: Colors.grey)),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context),
            child: const Text("İptal", style: TextStyle(color: Colors.grey)),
          ),
          ElevatedButton(
            style: ElevatedButton.styleFrom(backgroundColor: Colors.redAccent),
            onPressed: () {
              ref.read(sitesProvider.notifier).deleteSite(site.id);
              Navigator.pop(context);
            },
            child: const Text("Sil", style: TextStyle(color: Colors.white)),
          ),
        ],
      ),
    );
  }

}
