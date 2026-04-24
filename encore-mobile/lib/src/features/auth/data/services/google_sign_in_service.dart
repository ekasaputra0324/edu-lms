import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:google_sign_in/google_sign_in.dart';
import '../../../../core/config/app_config.dart';

class GoogleSignInService {
  final GoogleSignIn _googleSignIn;

  GoogleSignInService()
      : _googleSignIn = GoogleSignIn(
          serverClientId: AppConfig.googleWebClientId,
          scopes: ['email', 'profile'],
        );

  Future<String?> signIn() async {
    try {
      // Sign out first to always show account picker
      await _googleSignIn.signOut();

      final account = await _googleSignIn.signIn();
      if (account == null) return null; // User cancelled

      final auth = await account.authentication;
      return auth.idToken;
    } catch (e) {
      throw Exception('Google Sign-In gagal: $e');
    }
  }

  Future<void> signOut() async {
    try {
      await _googleSignIn.signOut();
    } catch (_) {
      // Ignore sign-out errors
    }
  }
}

final googleSignInServiceProvider = Provider<GoogleSignInService>((ref) {
  return GoogleSignInService();
});
