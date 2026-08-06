class ApiConfig {
  // Change this to your server's IP/domain before building the release APK.
  static const String baseUrl = 'http://localhost/api/v1/agent';
  static const Duration connectTimeout = Duration(seconds: 15);
  static const Duration receiveTimeout = Duration(seconds: 30);
}
