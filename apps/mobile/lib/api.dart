import 'dart:convert';
import 'dart:io';
import 'dart:math';

import 'package:flutter/foundation.dart';

typedef Json = Map<String, dynamic>;

class ApiFailure implements Exception {
  const ApiFailure(this.message, [this.status]);
  final String message;
  final int? status;

  @override
  String toString() => message;
}

class AvenziaApi {
  AvenziaApi(String instance)
    : origin = parseInstance(instance),
      _client = HttpClient()..connectionTimeout = const Duration(seconds: 8);

  final Uri origin;
  final HttpClient _client;
  String? token;

  static bool get supportsEmulatorHttp => kDebugMode && Platform.isAndroid;

  static Uri parseInstance(String value) {
    final uri = Uri.tryParse(value.trim());
    final emulatorHttp =
        supportsEmulatorHttp &&
        uri?.scheme == 'http' &&
        uri?.host == '10.0.2.2';
    if (uri == null ||
        (uri.scheme != 'https' && !emulatorHttp) ||
        uri.host.isEmpty ||
        uri.userInfo.isNotEmpty ||
        (uri.path.isNotEmpty && uri.path != '/') ||
        uri.hasQuery ||
        uri.hasFragment) {
      throw ApiFailure(
        supportsEmulatorHttp
            ? 'Indiquez l’origine HTTPS de l’instance ou l’adresse locale http://10.0.2.2.'
            : 'Indiquez l’origine HTTPS de l’instance.',
      );
    }
    return uri;
  }

  static String clientId() {
    final secure = Random.secure();
    final bytes = List.generate(16, (_) => secure.nextInt(256));
    bytes[6] = (bytes[6] & 15) | 64;
    bytes[8] = (bytes[8] & 63) | 128;
    final value = bytes
        .map((byte) => byte.toRadixString(16).padLeft(2, '0'))
        .join();
    return '${value.substring(0, 8)}-${value.substring(8, 12)}-${value.substring(12, 16)}-${value.substring(16, 20)}-${value.substring(20)}';
  }

  Future<Json> discover() => _call('/.well-known/avenzia-socials');

  Future<Json> request(String path, {String method = 'GET', Json? body}) =>
      _call('/api/v1$path', method: method, body: body);

  Future<Json> _call(String path, {String method = 'GET', Json? body}) async {
    try {
      return await _send(
        path,
        method,
        body,
      ).timeout(const Duration(seconds: 18));
    } on ApiFailure {
      rethrow;
    } catch (_) {
      throw const ApiFailure('Connexion à l’instance impossible.');
    }
  }

  Future<Json> _send(String path, String method, Json? body) async {
    final uri = origin.resolve(path);
    if (uri.origin != origin.origin) throw const ApiFailure('Route invalide.');
    final request = await _client.openUrl(method, uri);
    request.followRedirects = false;
    request.headers.set(HttpHeaders.acceptHeader, 'application/json');
    if (token case final value?) {
      request.headers.set(HttpHeaders.authorizationHeader, 'Bearer $value');
    }
    if (body != null) {
      request.headers.contentType = ContentType.json;
      request.write(jsonEncode(body));
    }
    final response = await request.close();
    if (response.statusCode == 204) {
      await response.drain<void>();
      return {};
    }
    final bytes = <int>[];
    await for (final chunk in response) {
      if (bytes.length + chunk.length > 4 * 1024 * 1024) {
        throw const ApiFailure('Réponse trop volumineuse.');
      }
      bytes.addAll(chunk);
    }
    final decoded = jsonDecode(utf8.decode(bytes)) as Json;
    if (response.statusCode < 200 || response.statusCode >= 300) {
      final errors = decoded['errors'] as Json?;
      final validation = errors == null || errors.isEmpty
          ? null
          : (errors.values.first as List).first;
      throw ApiFailure(
        (validation ?? decoded['message'] ?? 'La requête a échoué.').toString(),
        response.statusCode,
      );
    }
    return decoded;
  }

  void close() => _client.close(force: true);
}

List<Json> rows(Json payload) => (payload['data'] as List).cast<Json>();
