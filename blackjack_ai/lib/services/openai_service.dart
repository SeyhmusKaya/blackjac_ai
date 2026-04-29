import 'dart:convert';
import 'dart:typed_data';
import 'package:http/http.dart' as http;
import 'dart:io';
import 'package:http/io_client.dart';
import 'dart:async'; // For TimeoutException
import 'package:path_provider/path_provider.dart';
import 'package:image/image.dart' as img;
import '../models/ai_response.dart';

class OpenAIService {
  final String apiKey;
  late final http.Client _client;

  OpenAIService(this.apiKey) {
    final io = HttpClient()
      ..connectionTimeout = const Duration(seconds: 6)
      ..idleTimeout = const Duration(seconds: 10);
    _client = IOClient(io);
  }

  void close() {
    _client.close();
  }

  Future<AiResponse?> analyzeBlackjackImage(
    Uint8List imageBytes, {
    void Function(String msg)? log,
    Duration timeout = const Duration(seconds: 10),
    String model = "gpt-5.2",
  }) async {
    final sw = Stopwatch()..start();
    try {
      log?.call("OpenAI -> model=$model bytes=${imageBytes.length}");

      final base64Image = base64Encode(imageBytes);

      final prompt = """
You are a strict OCR extractor for Blackjack score bubbles.
The image is stitched:
- TOP = dealer score bubble only
- BOTTOM = player score bubble only
Read ONLY the bubble totals. Ignore cards, table text, buttons.

Return NOT_FOUND if you are not confident.
""";

      final schema = {
        "name": "blackjack_scores",
        "strict": true,
        "schema": {
          "type": "object",
          "additionalProperties": false,
          "properties": {
            "status": {"type": "string", "enum": ["OK", "NOT_FOUND"]},
            "dealer_score": {"type": "integer", "minimum": 0, "maximum": 21},
            "player_score": {"type": "integer", "minimum": 0, "maximum": 21},
            "is_soft": {"type": "boolean"},
            "confidence": {"type": "integer", "minimum": 0, "maximum": 100},
            "raw_dealer": {"type": "string"},
            "raw_player": {"type": "string"}
          },
          "required": ["status","dealer_score","player_score","is_soft","confidence","raw_dealer","raw_player"]
        }
      };

      final body = {
        "model": model,
        "temperature": 0,
        "max_completion_tokens": 200, 
        "response_format": {
          "type": "json_schema",
          "json_schema": schema,
        },
        "messages": [
          {
            "role": "user",
            "content": [
              {"type": "text", "text": prompt},
              {
                "type": "image_url",
                "image_url": {
                  "url": "data:image/jpeg;base64,$base64Image",
                  "detail": "high"
                }
              }
            ]
          }
        ]
      };

      final resp = await _client
          .post(Uri.parse("https://api.openai.com/v1/chat/completions"),
                headers: {
                  "Content-Type": "application/json",
                  "Authorization": "Bearer $apiKey",
                },
                body: jsonEncode(body))
          .timeout(timeout);

      log?.call("OpenAI HTTP=${resp.statusCode} in ${sw.elapsedMilliseconds}ms");

      if (resp.statusCode != 200) {
        throw Exception("OpenAI HTTP=${resp.statusCode}: ${resp.body}");
      }

      final data = jsonDecode(utf8.decode(resp.bodyBytes));
      final usage = data["usage"] ?? {};
      
      String outText = "";
      if (data["choices"] != null && data["choices"].isNotEmpty) {
         outText = data["choices"][0]["message"]["content"] ?? "";
      }

      final inputTokens = (usage["prompt_tokens"] ?? 0) as int;
      final outputTokens = (usage["completion_tokens"] ?? 0) as int;
      final totalTokens = (usage["total_tokens"] ?? (inputTokens + outputTokens)) as int;

      log?.call("OpenAI parse OK tokens=$totalTokens");

      return AiResponse(
        content: outText,
        promptTokens: inputTokens,
        completionTokens: outputTokens,
        totalTokens: totalTokens,
        debugImageBytes: imageBytes,
      );

    } catch (e) {
      log?.call("OpenAI Error: $e");
      rethrow;
    } finally {
      sw.stop();
    }
  }
}
