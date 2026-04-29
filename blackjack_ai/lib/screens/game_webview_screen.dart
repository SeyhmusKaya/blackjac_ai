import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import 'package:flutter/services.dart'; // Clipboard
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../providers/api_key_provider.dart';
import 'package:webview_flutter/webview_flutter.dart';
import 'package:screenshot/screenshot.dart';
import 'dart:typed_data';
import 'dart:convert';
import '../providers/ai_provider.dart';
import '../services/config_service.dart';
import '../services/openai_service.dart';
import '../services/api_service.dart';
import '../constants/app_colors.dart';
import '../providers/settings_provider.dart';
import 'package:image/image.dart' as img;
import 'dart:async'; // For TimeoutException
import '../utils/basic_strategy.dart';
import '../providers/site_provider.dart';
import '../models/site.dart';
import '../models/ai_response.dart';

class GameWebViewScreen extends ConsumerStatefulWidget {
  final Site site;

  const GameWebViewScreen({super.key, required this.site});

  @override
  ConsumerState<GameWebViewScreen> createState() => _GameWebViewScreenState();
}

class _GameWebViewScreenState extends ConsumerState<GameWebViewScreen> {
  late final WebViewController _controller;
  final ScreenshotController _screenshotController = ScreenshotController();
  final GlobalKey _stackKey = GlobalKey(); // To get exact render size
  
  bool _isAnalyzing = false;
  bool _isMenuExpanded = false;
  bool _isCalibrationMode = false;
  
  // Local Analysis Service (Removed - using static helper)
  // final LocalAnalysisService _localService = LocalAnalysisService();

  // ROI Rects (x, y, w, h) - Default values
  Map<String, double> _dealerRoi = {'x': 100, 'y': 50, 'w': 100, 'h': 50};
  Map<String, double> _playerRoi = {'x': 100, 'y': 300, 'w': 100, 'h': 50};
  
  // ID for checking selected ROI
  String? _selectedRoiId; // 'DEALER' or 'PLAYER'

  // In-Memory Logs (No file storage)
  final StringBuffer _logHistory = StringBuffer();
  Uint8List? _lastImageBytes;
  
  // URL State
  late String _currentUrl;

  Offset _position = const Offset(20, 20); // Controls position

  @override
  void initState() {
    super.initState();
    // Force Landscape for Game
    SystemChrome.setPreferredOrientations([
      DeviceOrientation.landscapeLeft,
      DeviceOrientation.landscapeRight,
    ]);

    // Load saved ROIs if available
    if (widget.site.dealerArea != null) {
      _dealerRoi = Map.from(widget.site.dealerArea!);
    }
    if (widget.site.playerArea != null) {
      _playerRoi = Map.from(widget.site.playerArea!);
    }

    _currentUrl = widget.site.url;

    _controller = WebViewController()
      ..setJavaScriptMode(JavaScriptMode.unrestricted)
      ..setBackgroundColor(const Color(0x00000000))
      ..setNavigationDelegate(
        NavigationDelegate(
          onPageFinished: (String url) async {
             debugPrint("PageFinished: $url");
             if (url != _currentUrl) {
               setState(() {
                 _currentUrl = url;
               });
             }
          },
          onUrlChange: (UrlChange change) async {
             debugPrint("UrlChange: ${change.url}");
             if (change.url != null && change.url != _currentUrl) {
               setState(() {
                 _currentUrl = change.url!;
               });
             }
          },
        ),
      )
      ..loadRequest(Uri.parse(widget.site.url));
  }

  @override
  void dispose() {
    // _localService.dispose(); // Removed
    // Restore Portrait for Main App
    SystemChrome.setPreferredOrientations([
      DeviceOrientation.portraitUp,
    ]);
    
    _controller.loadRequest(Uri.parse('about:blank'));
    super.dispose();
  }

  // --- HELPERS ---

    int? _parseScore(dynamic v) {
      if (v == null) return null;
      if (v is int) return v;
      if (v is double) return v.round();
      if (v is String) {
        final s = v.trim().toUpperCase();
        if (s.contains("BJ")) return 21;

        if (s.contains("/")) {
          final parts = s.split("/");
          if (parts.length >= 2) {
            final a = int.tryParse(parts[0].trim());
            final b = int.tryParse(parts[1].trim());
            if (a != null && b != null) {
              final hi = (a > b) ? a : b;
              final lo = (a > b) ? b : a;
              return hi <= 21 ? hi : (lo <= 21 ? lo : hi);
            }
          }
        }
        return int.tryParse(s);
      }
      return null;
    }

    bool _validScore(int? v) => v != null && v >= 1 && v <= 21;

  // --- ANALYSIS LOGIC ---

  Future<void> _triggerAnalysis() async {
    setState(() {
      _isAnalyzing = true;
    });

    final Stopwatch stopwatch = Stopwatch()..start();
    final StringBuffer logs = StringBuffer();
    // Clear previous logs
    // Clear previous logs
    // _logHistory.clear(); // Keep history for debugging
    
    logs.writeln("--- Analiz Başladı: ${DateTime.now()} ---");
    
    Uint8List? compressedImage;

    try {
      // 1. Capture screenshot (High Quality for OCR, but clamped)
      logs.writeln("[${stopwatch.elapsedMilliseconds}ms] Screenshot Başlıyor...");
      final double pr = MediaQuery.of(context).devicePixelRatio.clamp(1.0, 2.0).toDouble();
      final screenshot = await _screenshotController.capture(pixelRatio: pr); 
      logs.writeln("[${stopwatch.elapsedMilliseconds}ms] Screenshot Alındı. Boyut: ${screenshot?.length ?? 0} bytes");

      if (screenshot == null) throw Exception('Screenshot alınamadı');
      _lastImageBytes = screenshot; // Show in logs immediately

      // 2. Get Screen Size
      Size size = MediaQuery.of(context).size; 
      final RenderBox? box = _stackKey.currentContext?.findRenderObject() as RenderBox?;
      if (box != null && box.hasSize) {
         size = box.size;
      }

      // 3. INTERNAL LOCAL ANALYSIS (SKIPPED - AI ONLY)
      logs.writeln("[${stopwatch.elapsedMilliseconds}ms] Lokal Analiz bypass edildi (AI ONLY mod).");
      
      // 4. Fallback to OpenAI
      // Process image for AI
      final Map<String, dynamic> params = {
        'imageBytes': screenshot,
        'screenWidth': size.width,
        'screenHeight': size.height,
        'dealerRoi': _dealerRoi,
        'playerRoi': _playerRoi,
      };

      final processed = await compute(_processImageInBackground, params);

      final isoLogs = (processed['logs'] as List).cast<String>();
      for (final line in isoLogs) {
        logs.writeln("[${stopwatch.elapsedMilliseconds}ms] ISO: $line");
      }

      compressedImage = processed['bytes'] as Uint8List;
      _lastImageBytes = compressedImage;
      logs.writeln("[${stopwatch.elapsedMilliseconds}ms] Isolate Bitti. Yeni Boyut: ${compressedImage.length} bytes");

      // Get API Key
      String? apiKey = ref.read(apiKeyProvider);
      if (apiKey == null) {
         final configService = ConfigService(ApiService());
         apiKey = await configService.getOpenAIKey();
         if (apiKey != null) ref.read(apiKeyProvider.notifier).state = apiKey;
      }
      
      if (apiKey == null || apiKey.isEmpty) throw Exception('OpenAI API anahtarı hatalı');
      if (compressedImage == null) throw Exception('Görüntü işlenemedi (null)');

      logs.writeln("[${stopwatch.elapsedMilliseconds}ms] OpenAI İsteği...");
      // No username anymore
      final openAI = OpenAIService(apiKey);
      AiResponse? result;
      try {
        result = await openAI.analyzeBlackjackImage(
          compressedImage, 
          timeout: const Duration(seconds: 10),
          log: (m) => logs.writeln("[${stopwatch.elapsedMilliseconds}ms] OPENAI: $m"),
        ).timeout(const Duration(seconds: 12));
      } on TimeoutException {
        logs.writeln("[${stopwatch.elapsedMilliseconds}ms] OPENAI: GLOBAL TIMEOUT (12s)");
        result = AiResponse(
          content: '{"status":"NOT_FOUND","dealer_score":0,"player_score":0,"confidence":0,"raw_dealer":"","raw_player":""}',
          promptTokens: 0, 
          completionTokens: 0, 
          totalTokens: 0, 
          debugImageBytes: compressedImage,
        );
      } finally {
        openAI.close();
      }
      logs.writeln("[${stopwatch.elapsedMilliseconds}ms] Yanıt: ${result?.content ?? 'BOŞ'}");

      if (result == null) throw Exception('AI Yanıtı Boş');
      
      if (result.debugImageBytes != null) {
         _lastImageBytes = result.debugImageBytes;
      }

      await ref.read(aiUsageProvider.notifier).logAction(
        'gpt-5-mini_analysis',
        result.totalTokens,
        'URL: ${widget.site.url}',
      );

      if (mounted) {
        setState(() => _isAnalyzing = false);
        _showToast(result.content);
      }

    } catch (e) {
      logs.writeln("HATA: $e");
      if (mounted) {
        setState(() => _isAnalyzing = false);
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text("Hata: $e")));
      }
    } finally {
      stopwatch.stop();
      logs.writeln("--- Bitti. Süre: ${stopwatch.elapsedMilliseconds} ms ---");
      _logHistory.writeln(logs.toString());
    }
  }



   void _showToast(String rawJson) {
     try {
       String jsonString = rawJson.replaceAll(RegExp(r'```json\s*'), '').replaceAll(RegExp(r'```'), '');
       final regex = RegExp(r'\{.*\}', dotAll: true);
       final match = regex.firstMatch(jsonString);
       if (match != null) jsonString = match.group(0)!;

       final Map<String, dynamic> data = jsonDecode(jsonString);

       // Optional fields from AI
       final String status = (data['status'] ?? 'OK').toString().toUpperCase();
       final int confidence = (data['confidence'] is int) 
           ? data['confidence'] 
           : int.tryParse('${data['confidence'] ?? ''}') ?? 100;
       
       final bool isSoft = (data['is_soft'] == true) || (data['isSoft'] == true);

       final int? pScore = _parseScore(data['player_score']);
       final int? dScore = _parseScore(data['dealer_score']);
       
       String action = "ALGILANMADI";
       String display = "";
       
       final bool okScores = _validScore(pScore) && _validScore(dScore);

       if (status != "OK" || confidence < 70 || !okScores) {
          action = "ALGILANMADI";
          display = "Bulunamadı";
       } else {
          display = "$pScore vs $dScore";
          // Service returns: BEKLE / KART ÇEK / ALGILANMADI
          action = calculateBasicStrategy(
            pScore!,
            dScore!,
            isPlayerSoft: isSoft
          );
       }

       Color actionColor = AppColors.emerald;
       if (action == "BEKLE") {
          actionColor = Colors.redAccent;
       } else if (action == "ALGILANMADI") {
          actionColor = Colors.grey;
       }

       final overlay = Overlay.of(context);
       if (overlay == null) return;

       late OverlayEntry entry;
       entry = OverlayEntry(
         builder: (context) => Positioned(
           top: 60, right: 20,
           child: Material(
             color: Colors.transparent,
             child: TweenAnimationBuilder<double>(
               tween: Tween(begin: 0.0, end: 1.0),
               duration: const Duration(milliseconds: 300),
               builder: (context, value, _) {
                 return Opacity(
                   opacity: value,
                   child: Transform.translate(
                     offset: Offset(0, -20 * (1 - value)),
                     child: Container(
                       constraints: const BoxConstraints(maxWidth: 220),
                       padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 16),
                       decoration: BoxDecoration(
                         color: Colors.black.withOpacity(0.95),
                         borderRadius: BorderRadius.circular(16),
                         border: Border.all(color: actionColor, width: 3),
                         boxShadow: [BoxShadow(color: actionColor.withOpacity(0.4), blurRadius: 20)],
                       ),
                       child: Column(
                         mainAxisSize: MainAxisSize.min,
                         children: [
                           if (display.isNotEmpty) ...[
                             Text(display, style: const TextStyle(color: Colors.white, fontSize: 18, fontWeight: FontWeight.bold), textAlign: TextAlign.center),
                             const SizedBox(height: 8),
                           ],
                           Text(action, style: TextStyle(color: actionColor, fontSize: 26, fontWeight: FontWeight.w900), textAlign: TextAlign.center),
                         ],
                       ),
                     ),
                   ),
                 );
               },
             ),
           ),
         ),
       );
       
       overlay.insert(entry);
       Future.delayed(const Duration(seconds: 4), () => entry.remove());

     } catch (e) {
       ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(rawJson), backgroundColor: Colors.red));
     }
  }

  // --- BUILD UI ---

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.black,
      body: SafeArea(
        child: Stack(
          key: _stackKey,
          children: [
            // 1. WebView
            Screenshot(
              controller: _screenshotController,
              child: WebViewWidget(controller: _controller),
            ),

            // 2. Calibration Overlay (Moved below controls)
            _buildCalibrationOverlay(),

            // 3. Controls (Clean, minimal)
            Positioned(
              right: _position.dx.clamp(0.0, MediaQuery.of(context).size.width - 50).toDouble(), 
              top: _position.dy.clamp(0.0, MediaQuery.of(context).size.height - 80).toDouble(),  
              child: GestureDetector(
                onPanUpdate: (d) => setState(() => _position += Offset(-d.delta.dx, d.delta.dy)),
                child: Container(
                  padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                  decoration: BoxDecoration(
                    color: Colors.black.withOpacity(0.8),
                    borderRadius: BorderRadius.circular(30),
                    border: Border.all(color: AppColors.emerald.withOpacity(0.5)),
                  ),
                  child: Row(
                    mainAxisSize: MainAxisSize.min, 
                    children: [

                      if (_isMenuExpanded) ...[
                        IconButton(icon: const Icon(Icons.arrow_back, color: Colors.white), onPressed: () async { if(await _controller.canGoBack()) _controller.goBack(); }),
                        IconButton(icon: const Icon(Icons.home, color: Colors.white70), onPressed: () => Navigator.pop(context)),
                        Container(width: 1, height: 24, color: Colors.grey),
                        IconButton(
                           icon: Icon(Icons.aspect_ratio, color: _isCalibrationMode ? AppColors.emerald : Colors.white70),
                           onPressed: () => setState(() => _isCalibrationMode = !_isCalibrationMode),
                        ),
                        Container(width: 1, height: 24, color: Colors.grey),
                        IconButton(icon: const Icon(Icons.list_alt, color: Colors.white70), onPressed: _showLogs),
                        Container(width: 1, height: 24, color: Colors.grey),
                      ],

                      IconButton(
                        icon: Icon(_isMenuExpanded ? Icons.arrow_forward_ios : Icons.arrow_back_ios_new, color: Colors.white, size: 20),
                        onPressed: () => setState(() => _isMenuExpanded = !_isMenuExpanded),
                      ),
                      
                      Container(width: 1, height: 24, color: Colors.grey),
                      IconButton(
                        icon: _isAnalyzing 
                           ? const SizedBox(width: 20, height: 20, child: CircularProgressIndicator(color: Colors.white)) 
                           : const Icon(Icons.camera_alt, color: Colors.white),
                        onPressed: _isAnalyzing ? null : _triggerAnalysis,
                      ),
                    ],
                  ),
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Future<void> _saveCalibration() async {
    final updatedSite = widget.site.copyWith(
      dealerArea: _dealerRoi,
      playerArea: _playerRoi,
    );
    await ref.read(sitesProvider.notifier).updateSite(updatedSite);
  }

  Widget _buildCalibrationOverlay() {
    if (!_isCalibrationMode) return const SizedBox.shrink();
    return Stack(
      children: [
        _buildResizableBox(
          "DEALER", 
          "Kurpiyer Alanı",
          _dealerRoi, 
          Colors.redAccent, 
          (rect) => setState(() => _dealerRoi = rect),
        ),

        _buildResizableBox(
          "PLAYER", 
          "Oyuncu Alanı",
          _playerRoi, 
          Colors.blueAccent, 
          (rect) => setState(() => _playerRoi = rect),
        ),
      ],
    );
  }

  Widget _buildResizableBox(
    String id, 
    String label,
    Map<String, double> roi, 
    Color color, 
    Function(Map<String, double>) onUpdate
  ) {
    // Current state values are fetched dynamically in callbacks to avoid closure staleness
    // But we use 'roi' here just for initial build position
    double x = roi['x']!;
    double y = roi['y']!;
    double w = roi['w']!;
    double h = roi['h']!;
    
    final screenSize = MediaQuery.of(context).size;

    return Positioned(
      left: x, top: y,
      child: GestureDetector(
        behavior: HitTestBehavior.translucent, 
        onPanUpdate: (details) {
            _selectedRoiId = id; // Update selection without immediate setState (onUpdate will trigger it)
            
            // Fix: Read current ROI from state
            final currentRoi = (id == "DEALER") ? _dealerRoi : _playerRoi;
            final cw = currentRoi['w']!;
            final ch = currentRoi['h']!;
            
            double newX = currentRoi['x']! + details.delta.dx;
            double newY = currentRoi['y']! + details.delta.dy;
            
            // Safe Range for Clamping
            final maxX = (screenSize.width - cw);
            final maxY = (screenSize.height - ch);
            
            // Clamp Position (Ensure upper bound is not negative)
            newX = newX.clamp(0.0, (maxX < 0) ? 0.0 : maxX);
            newY = newY.clamp(0.0, (maxY < 0) ? 0.0 : maxY);

            onUpdate({'x': newX, 'y': newY, 'w': cw, 'h': ch});
        },
        onPanEnd: (_) => _saveCalibration(),
        onTap: () => setState(() => _selectedRoiId = id),
        child: Column( 
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Container(
              padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 4),
              decoration: BoxDecoration(
                color: color,
                borderRadius: const BorderRadius.only(topLeft: Radius.circular(4), topRight: Radius.circular(4)),
              ),
              child: Text(label, style: const TextStyle(color: Colors.white, fontSize: 12, fontWeight: FontWeight.bold)),
            ),
            Container(
              width: w, height: h,
              decoration: BoxDecoration(
                border: Border.all(color: color, width: 2),
                color: color.withOpacity(0.1), 
              ),
              child: Stack(
                children: [
                   // Resize Handle (Bottom Right)
                  Positioned(
                    right: -10, bottom: -10, 
                    child: GestureDetector(
                      behavior: HitTestBehavior.translucent,
                      onPanUpdate: (details) {
                          // Fix 1: Read current ROI from state
                          final currentRoi = (id == "DEALER") ? _dealerRoi : _playerRoi;
                          final cx = currentRoi['x']!;
                          final cy = currentRoi['y']!;
                          final cw = currentRoi['w']!;
                          final ch = currentRoi['h']!;

                          double newW = cw + details.delta.dx;
                          double newH = ch + details.delta.dy;
                          
                          // Min Size 40x30
                          if (newW < 40) newW = 40;
                          if (newH < 30) newH = 30;
                          
                          // Safe Clamp Resize to Screen
                          final maxW = (screenSize.width - cx);
                          final maxH = (screenSize.height - cy);

                          if (newW > maxW) newW = (maxW > 0) ? maxW : newW; // Just limit if positive
                          if (newH > maxH) newH = (maxH > 0) ? maxH : newH;

                          onUpdate({'x': cx, 'y': cy, 'w': newW, 'h': newH});
                      },
                      onPanEnd: (_) => _saveCalibration(), 
                      child: Container(
                        width: 40, height: 40, // Large touch target
                        color: Colors.transparent, 
                        alignment: Alignment.center,
                        child: Container(
                          width: 20, height: 20,
                          decoration: BoxDecoration(
                            color: color,
                            shape: BoxShape.circle,
                          ),
                          child: const Icon(Icons.crop_free, size: 12, color: Colors.white),
                        ),
                      ),
                    ),
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }

  void _showLogs() {
     showDialog(
       context: context,
       builder: (context) => AlertDialog(
         backgroundColor: Colors.black87,
         title: const Text("Performans Logları", style: TextStyle(color: Colors.white)),
         content: SizedBox(
           height: 400, width: double.maxFinite,
           child: SingleChildScrollView(
             child: Column(
               children: [
                 Text(_logHistory.toString(), style: const TextStyle(color: Colors.white70, fontSize: 10, fontFamily: 'monospace')),
                 if (_lastImageBytes != null) ...[
                   const Divider(color: Colors.white24),
                   const Text("Son (Snapshot):", style: TextStyle(color: AppColors.emerald)),
                   Image.memory(_lastImageBytes!),
                 ]
               ],
             ),
           ),
         ),
          actions: [
            TextButton(
              child: const Text("Kopyala", style: TextStyle(color: AppColors.emerald)),
              onPressed: () async {
                await Clipboard.setData(ClipboardData(text: _logHistory.toString()));
                if (!mounted) return;
                ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text("Loglar kopyalandı ✅")));
              },
            ),
            TextButton(child: const Text("Temizle", style: TextStyle(color: Colors.red)), onPressed: () { setState(() { _logHistory.clear(); _lastImageBytes = null; }); Navigator.pop(context); }),
            TextButton(child: const Text("Kapat"), onPressed: () => Navigator.pop(context)),
          ],
       )
     );
  }
}

// --- ISOLATE FUNCTION ---

Future<Map<String, dynamic>> _processImageInBackground(Map<String, dynamic> params) async {
  Uint8List imageBytes = params['imageBytes'];
  final logs = <String>[];
  void l(String m) => logs.add(m);

  final double screenWidth = params['screenWidth'];
  final double screenHeight = params['screenHeight'];
  
  if (screenWidth <= 0 || screenHeight <= 0) return {'bytes': imageBytes, 'logs': logs};

  final Map<String, double> dealerRoi = Map<String, double>.from(params['dealerRoi']);
  final Map<String, double> playerRoi = Map<String, double>.from(params['playerRoi']);

  try {
    img.Image? decoded = img.decodeImage(imageBytes);
    l("iso decode: ${decoded?.width}x${decoded?.height}");
    if (decoded == null) return {'bytes': imageBytes, 'logs': logs};

    // Helper: Clamp
    int clampInt(int v, int min, int max) => v < min ? min : (v > max ? max : v);

    // Helper: Preprocess ROI (Upscale -> Invert -> Contrast)
    img.Image preprocessRoi(Map<String, double> roi) {
        final double scaleX = decoded.width / screenWidth;
        final double scaleY = decoded.height / screenHeight;
        
        int x = (roi['x']! * scaleX).round();
        int y = (roi['y']! * scaleY).round();
        int w = (roi['w']! * scaleX).round();
        int h = (roi['h']! * scaleY).round();
        
        // Min Size Safety
        w = w < 10 ? 10 : w;
        h = h < 10 ? 10 : h;

        // Clamp to Bounds
        x = clampInt(x, 0, decoded.width - 1);
        y = clampInt(y, 0, decoded.height - 1);
        w = clampInt(w, 1, decoded.width - x);
        h = clampInt(h, 1, decoded.height - y);
        
        img.Image crop = img.copyCrop(decoded, x: x, y: y, width: w, height: h);

        // 1. Conditional Upscale (Only if small)
        if (crop.width < 250) {
           crop = img.copyResize(crop, width: crop.width * 2, height: crop.height * 2, interpolation: img.Interpolation.cubic);
        }

        // 2. Grayscale
        crop = img.grayscale(crop);

        // 3. ROI-Based Smart Invert
        int totalLum = 0;
        int count = 0;
        for (int py = 0; py < crop.height; py += 5) {
           for (int px = 0; px < crop.width; px += 5) {
              totalLum += img.getLuminance(crop.getPixel(px, py)).toInt();
              count++;
           }
        }
        if (count > 0 && (totalLum / count) < 128) {
           img.invert(crop);
        }

        // 4. Moderate Contrast & Gamma
        crop = img.adjustColor(crop, contrast: 1.3, gamma: 0.9);

        // 5. Mild Sharpen (Optional)
        // Leaving out to prevent 2->4 errors as per feedback
        
        return crop;
    }

    final dealerImg = preprocessRoi(dealerRoi);
    final playerImg = preprocessRoi(playerRoi);
    
    // Stitch (Vertical)
    int maxWidth = dealerImg.width > playerImg.width ? dealerImg.width : playerImg.width;
    int totalHeight = dealerImg.height + playerImg.height + 20;
    
    img.Image stitched = img.Image(width: maxWidth, height: totalHeight);
    // Fill with moderate gray to avoid skewing histogram if we did global invert (but we do local now)
    img.fill(stitched, color: img.ColorRgb8(128, 128, 128)); 
    
    // Composite
    img.compositeImage(stitched, dealerImg, dstX: (maxWidth - dealerImg.width) ~/ 2, dstY: 0);
    img.compositeImage(stitched, playerImg, dstX: (maxWidth - playerImg.width) ~/ 2, dstY: dealerImg.height + 20);
    // 4. Contrast & Gamma (Already applied per ROI)
    // 5. Sharpen (Skipped)
    
    // hard cap size (çok fark eder)
    const int maxW = 800;
    const int maxH = 800;

    if (stitched.width > maxW || stitched.height > maxH) {
      final sx = maxW / stitched.width;
      final sy = maxH / stitched.height;
      final s = sx < sy ? sx : sy;

      final newW = (stitched.width * s).round();
      final newH = (stitched.height * s).round();

      stitched = img.copyResize(
        stitched,
        width: newW,
        height: newH,
        interpolation: img.Interpolation.linear, // Faster than cubic
      );
      l("iso resized: ${stitched.width}x${stitched.height}");
    }
    
    // Quality 65 is enough for OCR/AI, much faster
    return {'bytes': Uint8List.fromList(img.encodeJpg(stitched, quality: 65)), 'logs': logs};
  } catch (e, st) {
    l("iso error: $e");
    l("iso stack: $st");
    return {'bytes': imageBytes, 'logs': logs};
  }
}
