import 'dart:typed_data';

class AiResponse {
  final String content;
  final int promptTokens;
  final int completionTokens;
  final int totalTokens;
  final Uint8List? debugImageBytes;

  AiResponse({
    required this.content,
    required this.promptTokens,
    required this.completionTokens,
    required this.totalTokens,
    this.debugImageBytes,
  });
}
