enum Environment { local, domain }

class AppConfig {
  static const String appName = 'EduGaeni';
  static const String appVersion = '1.0.0';

  static const Environment currentEnvironment = Environment.local;

  // API Configuration
  static const String _localBaseUrl = 'http://127.0.0.1:8000';
  static const String _domainBaseUrl = 'https://seaculinary.com';

  static String get baseUrl {
    switch (currentEnvironment) {
      case Environment.local:
        return _localBaseUrl;
      case Environment.domain:
        return _domainBaseUrl;
    }
  }

  static const int connectTimeout = 30000;
  static const int receiveTimeout = 30000;

  static const bool enableDebugMode = true;

  // Google Sign-In
  static const String googleWebClientId = '242886822196-4jq0a9ll5hb8o9svjto6evrl5gu6lrkd.apps.googleusercontent.com';

  // Customer Service
  static const String csWhatsAppNumber = '6281234567890';
}
