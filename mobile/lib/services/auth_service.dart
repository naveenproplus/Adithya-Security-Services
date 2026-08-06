import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'api_service.dart';

class AuthService {
  final _api = ApiService();
  final _storage = const FlutterSecureStorage();

  Future<Map<String, dynamic>> login(String mobile, String password) async {
    final response = await _api.post('/login', {
      'mobile': mobile,
      'password': password,
    });
    final data = response.data as Map<String, dynamic>;
    if (data['success'] == true) {
      await _storage.write(key: 'token', value: data['token']);
      await _storage.write(key: 'agent_name', value: data['agent']['name']);
      await _storage.write(key: 'agent_id', value: data['agent']['id'].toString());
    }
    return data;
  }

  Future<void> logout() async {
    try {
      await _api.post('/logout', {});
    } catch (_) {
      // silently fail if token already invalid
    }
    await _storage.deleteAll();
  }

  Future<bool> isLoggedIn() async {
    final token = await _storage.read(key: 'token');
    return token != null;
  }

  Future<String?> getAgentName() => _storage.read(key: 'agent_name');
}
