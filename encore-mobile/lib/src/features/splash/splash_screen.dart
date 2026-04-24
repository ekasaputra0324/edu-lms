import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../../core/storage/token_storage.dart';

class SplashScreen extends StatefulWidget {
  const SplashScreen({super.key});

  @override
  State<SplashScreen> createState() => _SplashScreenState();
}

class _SplashScreenState extends State<SplashScreen>
    with TickerProviderStateMixin {
  bool _showOnboarding = false;
  int _currentPage = 0;
  late PageController _pageController;
  late AnimationController _logoController;

  static const _onboardingSeenKey = 'onboarding_seen';
  static const _lightBg = Color(0xFFF8FAFE);
  static const _darkText = Color(0xFF1F2937);
  static const _accent = Color(0xFF00BECF);
  static const _indigo = Color(0xFF6366F1);
  static const _amber = Color(0xFFF59E0B);

  @override
  void initState() {
    super.initState();
    _pageController = PageController();

    _logoController = AnimationController(
      duration: const Duration(milliseconds: 1200),
      vsync: this,
    )..forward();

    _checkFirstLaunch();
  }

  Future<void> _checkFirstLaunch() async {
    final tokenStorage = TokenStorageImpl();
    final token = await tokenStorage.getToken();

    // Already logged in → go to home
    if (token != null) {
      await Future.delayed(const Duration(milliseconds: 1500));
      if (mounted) context.go('/home');
      return;
    }

    // Check if onboarding was already seen
    final prefs = await SharedPreferences.getInstance();
    final onboardingSeen = prefs.getBool(_onboardingSeenKey) ?? false;

    if (onboardingSeen) {
      // Already seen onboarding → go to login
      await Future.delayed(const Duration(milliseconds: 1500));
      if (mounted) context.go('/');
      return;
    }

    // First time → show onboarding after splash animation
    await Future.delayed(const Duration(milliseconds: 2800));
    if (mounted) setState(() => _showOnboarding = true);
  }

  @override
  void dispose() {
    _pageController.dispose();
    _logoController.dispose();
    super.dispose();
  }

  void _nextPage() {
    if (_currentPage < 1) {
      _pageController.nextPage(
        duration: const Duration(milliseconds: 400),
        curve: Curves.easeInOut,
      );
    } else {
      _finishOnboarding();
    }
  }

  void _skip() => _finishOnboarding();

  Future<void> _finishOnboarding() async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.setBool(_onboardingSeenKey, true);
    if (mounted) context.go('/');
  }

  @override
  Widget build(BuildContext context) {
    return AnimatedSwitcher(
      duration: const Duration(milliseconds: 800),
      switchInCurve: Curves.easeOut,
      switchOutCurve: Curves.easeIn,
      child: _showOnboarding
          ? _buildOnboarding(key: const ValueKey('onboarding'))
          : _buildSplash(key: const ValueKey('splash')),
    );
  }

  // =============================================
  // SPLASH — Light background with logo
  // =============================================
  Widget _buildSplash({Key? key}) {
    final scale = Tween<double>(begin: 0.5, end: 1.0).animate(
      CurvedAnimation(parent: _logoController, curve: Curves.elasticOut),
    );
    final fade = Tween<double>(begin: 0.0, end: 1.0).animate(
      CurvedAnimation(
        parent: _logoController,
        curve: const Interval(0.3, 0.7, curve: Curves.easeIn),
      ),
    );

    return AnimatedBuilder(
      key: key,
      animation: _logoController,
      builder: (context, _) {
        return Scaffold(
          backgroundColor: _lightBg,
          body: Stack(
            children: [
              // Subtle radial glow
              Center(
                child: Container(
                  width: 400,
                  height: 400,
                  decoration: BoxDecoration(
                    shape: BoxShape.circle,
                    gradient: RadialGradient(
                      colors: [
                        _accent.withValues(alpha: 0.08),
                        Colors.transparent,
                      ],
                    ),
                  ),
                ),
              ),

              // Floating decorative circles
              Positioned(
                top: -50,
                right: -30,
                child: Container(
                  width: 160,
                  height: 160,
                  decoration: BoxDecoration(
                    shape: BoxShape.circle,
                    border: Border.all(
                      color: _accent.withValues(alpha: 0.15),
                      width: 1.5,
                    ),
                  ),
                ),
              ),
              Positioned(
                bottom: -60,
                left: -40,
                child: Container(
                  width: 200,
                  height: 200,
                  decoration: BoxDecoration(
                    shape: BoxShape.circle,
                    border: Border.all(
                      color: _indigo.withValues(alpha: 0.15),
                      width: 1.5,
                    ),
                  ),
                ),
              ),
              Positioned(
                top: MediaQuery.of(context).size.height * 0.25,
                left: -20,
                child: Container(
                  width: 80,
                  height: 80,
                  decoration: BoxDecoration(
                    shape: BoxShape.circle,
                    color: _accent.withValues(alpha: 0.10),
                  ),
                ),
              ),

              // Logo + tagline
              Center(
                child: Column(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    Transform.scale(
                      scale: scale.value.clamp(0.0, 1.5),
                      child: Image.asset(
                        'assets/images/logo-app.png',
                        width: 200,
                        height: 90,
                        fit: BoxFit.contain,
                        filterQuality: FilterQuality.high,
                      ),
                    ),
                    const SizedBox(height: 20),
                    FadeTransition(
                      opacity: fade,
                      child: const Text(
                        'Educate to Elevate',
                        style: TextStyle(
                          fontSize: 16,
                          fontWeight: FontWeight.w400,
                          color: Color(0xFF9CA3AF),
                          letterSpacing: 3,
                          fontFamily: 'Poppins',
                        ),
                      ),
                    ),
                  ],
                ),
              ),
            ],
          ),
        );
      },
    );
  }

  // =============================================
  // ONBOARDING — 2 illustrated pages
  // =============================================
  Widget _buildOnboarding({Key? key}) {
    return Scaffold(
      key: key,
      backgroundColor: Colors.white,
      body: SafeArea(
        child: Column(
          children: [
            // Skip button
            Align(
              alignment: Alignment.topRight,
              child: Padding(
                padding: const EdgeInsets.only(top: 8, right: 8),
                child: TextButton(
                  onPressed: _skip,
                  child: Text(
                    'SKIP',
                    style: TextStyle(
                      color: Colors.grey[500],
                      fontSize: 14,
                      fontWeight: FontWeight.w600,
                      letterSpacing: 0.5,
                      fontFamily: 'Poppins',
                    ),
                  ),
                ),
              ),
            ),

            // Pages
            Expanded(
              child: PageView(
                controller: _pageController,
                onPageChanged: (p) => setState(() => _currentPage = p),
                physics: const BouncingScrollPhysics(),
                children: [
                  _onboardingPage(
                    illustration: _illustration1(),
                    headline:
                        'Selamat Datang di EduGaeni!\nDimana belajar bertemu inovasi',
                    subtitle:
                        'Tingkatkan kemampuanmu melalui pendidikan\nteknologi & bisnis terkini',
                  ),
                  _onboardingPage(
                    illustration: _illustration2(),
                    headline:
                        'Mulai perjalanan belajarmu\ndan raih potensi terbaikmu',
                    subtitle:
                        'Jelajahi kursus lengkap yang dirancang\nuntuk mengembangkan skill & kariermu',
                  ),
                ],
              ),
            ),

            // Page indicator dots
            Row(
              mainAxisAlignment: MainAxisAlignment.center,
              children: List.generate(2, (i) {
                return AnimatedContainer(
                  duration: const Duration(milliseconds: 300),
                  margin: const EdgeInsets.symmetric(horizontal: 4),
                  width: _currentPage == i ? 24 : 8,
                  height: 8,
                  decoration: BoxDecoration(
                    borderRadius: BorderRadius.circular(4),
                    color: _currentPage == i
                        ? _accent
                        : const Color(0xFFD1D5DB),
                  ),
                );
              }),
            ),

            const SizedBox(height: 32),

            // Continue / Mulai Sekarang button
            Padding(
              padding: const EdgeInsets.symmetric(horizontal: 40),
              child: SizedBox(
                width: double.infinity,
                height: 56,
                child: ElevatedButton(
                  onPressed: _nextPage,
                  style: ElevatedButton.styleFrom(
                    backgroundColor: _accent,
                    foregroundColor: Colors.white,
                    shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(16),
                    ),
                    elevation: 0,
                  ),
                  child: Text(
                    _currentPage == 1 ? 'MULAI SEKARANG' : 'LANJUTKAN',
                    style: const TextStyle(
                      fontSize: 16,
                      fontWeight: FontWeight.w700,
                      letterSpacing: 1.5,
                      fontFamily: 'Poppins',
                    ),
                  ),
                ),
              ),
            ),

            const SizedBox(height: 40),
          ],
        ),
      ),
    );
  }

  Widget _onboardingPage({
    required Widget illustration,
    required String headline,
    required String subtitle,
  }) {
    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 32),
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          illustration,
          const SizedBox(height: 48),
          Text(
            headline,
            textAlign: TextAlign.center,
            style: const TextStyle(
              fontSize: 22,
              fontWeight: FontWeight.w700,
              color: Color(0xFF1F2937),
              height: 1.35,
              fontFamily: 'Poppins',
            ),
          ),
          const SizedBox(height: 16),
          Text(
            subtitle,
            textAlign: TextAlign.center,
            style: const TextStyle(
              fontSize: 14,
              fontWeight: FontWeight.w400,
              color: Color(0xFF9CA3AF),
              height: 1.6,
              fontFamily: 'Poppins',
            ),
          ),
        ],
      ),
    );
  }

  // =============================================
  // ILLUSTRATION 1 — Tech collaboration scene
  // =============================================
  Widget _illustration1() {
    return SizedBox(
      height: 300,
      width: 300,
      child: Stack(
        alignment: Alignment.center,
        children: [
          // Background circle
          Container(
            width: 260,
            height: 260,
            decoration: BoxDecoration(
              shape: BoxShape.circle,
              gradient: LinearGradient(
                begin: Alignment.topLeft,
                end: Alignment.bottomRight,
                colors: [
                  const Color(0xFFEEF2FF),
                  const Color(0xFFE0E7FF),
                ],
              ),
            ),
          ),

          // Secondary ring
          Container(
            width: 220,
            height: 220,
            decoration: BoxDecoration(
              shape: BoxShape.circle,
              border: Border.all(
                color: _indigo.withValues(alpha: 0.08),
                width: 1.5,
              ),
            ),
          ),

          // Whiteboard / Screen
          Positioned(
            top: 40,
            child: Container(
              width: 140,
              height: 95,
              decoration: BoxDecoration(
                color: Colors.white,
                borderRadius: BorderRadius.circular(12),
                boxShadow: [
                  BoxShadow(
                    color: _indigo.withValues(alpha: 0.1),
                    blurRadius: 24,
                    offset: const Offset(0, 8),
                  ),
                ],
              ),
              child: Column(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  Row(
                    mainAxisAlignment: MainAxisAlignment.center,
                    children: [
                      Icon(Icons.code_rounded, size: 20, color: _darkText),
                      const SizedBox(width: 6),
                      Icon(Icons.bar_chart_rounded, size: 20, color: _accent),
                    ],
                  ),
                  const SizedBox(height: 10),
                  _codeLine(90, _accent.withValues(alpha: 0.5)),
                  const SizedBox(height: 4),
                  _codeLine(70, _indigo.withValues(alpha: 0.35)),
                  const SizedBox(height: 4),
                  _codeLine(80, _accent.withValues(alpha: 0.3)),
                ],
              ),
            ),
          ),

          // Floating trend icon
          Positioned(
            top: 20,
            right: 20,
            child: _iconBubble(
              Icons.trending_up_rounded,
              _accent,
              44,
            ),
          ),

          // Floating lightbulb
          Positioned(
            top: 30,
            left: 20,
            child: _iconBubble(
              Icons.lightbulb_outline_rounded,
              _amber,
              40,
            ),
          ),

          // Person 1 — left
          Positioned(
            bottom: 30,
            left: 35,
            child: _personAvatar(_indigo, Icons.person_rounded),
          ),

          // Person 2 — right
          Positioned(
            bottom: 40,
            right: 35,
            child: _personAvatar(_accent, Icons.person_outline_rounded),
          ),

          // Laptop center bottom
          Positioned(
            bottom: 45,
            child: Container(
              padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 8),
              decoration: BoxDecoration(
                color: Colors.white,
                borderRadius: BorderRadius.circular(8),
                boxShadow: [
                  BoxShadow(
                    color: Colors.black.withValues(alpha: 0.06),
                    blurRadius: 12,
                    offset: const Offset(0, 4),
                  ),
                ],
              ),
              child: Icon(
                Icons.laptop_mac_rounded,
                size: 28,
                color: _darkText.withValues(alpha: 0.7),
              ),
            ),
          ),

          // Decorative dots
          Positioned(top: 12, right: 60, child: _dot(8, _accent)),
          Positioned(bottom: 18, left: 25, child: _dot(6, _indigo)),
          Positioned(top: 75, left: 8, child: _dot(5, _amber)),
          Positioned(bottom: 65, right: 15, child: _dot(7, _accent)),

          // Small floating plus
          Positioned(
            top: 65,
            right: 8,
            child: Icon(
              Icons.add_rounded,
              size: 14,
              color: _indigo.withValues(alpha: 0.3),
            ),
          ),
        ],
      ),
    );
  }

  // =============================================
  // ILLUSTRATION 2 — Knowledge journey scene
  // =============================================
  Widget _illustration2() {
    return SizedBox(
      height: 300,
      width: 300,
      child: Stack(
        alignment: Alignment.center,
        children: [
          // Background circle
          Container(
            width: 260,
            height: 260,
            decoration: BoxDecoration(
              shape: BoxShape.circle,
              gradient: LinearGradient(
                begin: Alignment.topLeft,
                end: Alignment.bottomRight,
                colors: [
                  const Color(0xFFE0F7FA),
                  const Color(0xFFCCFBF1),
                ],
              ),
            ),
          ),

          // Secondary ring
          Container(
            width: 220,
            height: 220,
            decoration: BoxDecoration(
              shape: BoxShape.circle,
              border: Border.all(
                color: _accent.withValues(alpha: 0.08),
                width: 1.5,
              ),
            ),
          ),

          // Person card center
          Positioned(
            top: 35,
            child: Container(
              width: 110,
              height: 110,
              decoration: BoxDecoration(
                color: Colors.white,
                shape: BoxShape.circle,
                boxShadow: [
                  BoxShadow(
                    color: _accent.withValues(alpha: 0.12),
                    blurRadius: 24,
                    offset: const Offset(0, 8),
                  ),
                ],
              ),
              child: Stack(
                alignment: Alignment.center,
                children: [
                  Icon(
                    Icons.person_rounded,
                    size: 50,
                    color: _darkText.withValues(alpha: 0.65),
                  ),
                  // Laptop overlay
                  Positioned(
                    bottom: 18,
                    child: Icon(
                      Icons.laptop_chromebook_rounded,
                      size: 22,
                      color: _accent,
                    ),
                  ),
                ],
              ),
            ),
          ),

          // Stack of books — right
          Positioned(
            bottom: 40,
            right: 30,
            child: Transform.rotate(
              angle: 0.05,
              child: Column(
                children: [
                  _book(52, 10, _indigo),
                  _book(48, 9, _accent),
                  _book(54, 10, _amber),
                ],
              ),
            ),
          ),

          // Floating rocket
          Positioned(
            top: 25,
            left: 20,
            child: _iconBubble(
              Icons.rocket_launch_rounded,
              _indigo,
              42,
            ),
          ),

          // Floating globe
          Positioned(
            top: 30,
            right: 20,
            child: _iconBubble(
              Icons.public_rounded,
              _accent,
              40,
            ),
          ),

          // Achievement badge — bottom left
          Positioned(
            bottom: 35,
            left: 30,
            child: _iconBubble(
              Icons.workspace_premium_rounded,
              _amber,
              42,
            ),
          ),

          // Progress bar card
          Positioned(
            bottom: 80,
            child: Container(
              width: 100,
              padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 10),
              decoration: BoxDecoration(
                color: Colors.white,
                borderRadius: BorderRadius.circular(10),
                boxShadow: [
                  BoxShadow(
                    color: Colors.black.withValues(alpha: 0.06),
                    blurRadius: 12,
                    offset: const Offset(0, 4),
                  ),
                ],
              ),
              child: Column(
                children: [
                  Row(
                    children: [
                      Icon(Icons.school_rounded, size: 14, color: _accent),
                      const SizedBox(width: 4),
                      Expanded(
                        child: Text(
                          '85%',
                          style: TextStyle(
                            fontSize: 11,
                            fontWeight: FontWeight.w700,
                            color: _darkText,
                            fontFamily: 'Poppins',
                          ),
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 6),
                  ClipRRect(
                    borderRadius: BorderRadius.circular(3),
                    child: LinearProgressIndicator(
                      value: 0.85,
                      minHeight: 5,
                      backgroundColor: const Color(0xFFE5E7EB),
                      valueColor:
                          const AlwaysStoppedAnimation<Color>(_accent),
                    ),
                  ),
                ],
              ),
            ),
          ),

          // Decorative dots
          Positioned(top: 15, left: 60, child: _dot(7, _accent)),
          Positioned(bottom: 20, right: 55, child: _dot(6, _indigo)),
          Positioned(top: 80, right: 5, child: _dot(5, _amber)),
          Positioned(bottom: 60, left: 15, child: _dot(7, _accent)),

          // Star sparkle
          Positioned(
            top: 55,
            right: 10,
            child: Icon(
              Icons.auto_awesome_rounded,
              size: 16,
              color: _amber.withValues(alpha: 0.5),
            ),
          ),
        ],
      ),
    );
  }

  // =============================================
  // SHARED ILLUSTRATION HELPERS
  // =============================================

  Widget _iconBubble(IconData icon, Color color, double size) {
    return Container(
      padding: EdgeInsets.all(size * 0.28),
      decoration: BoxDecoration(
        color: color.withValues(alpha: 0.12),
        borderRadius: BorderRadius.circular(size * 0.32),
      ),
      child: Icon(icon, size: size * 0.5, color: color),
    );
  }

  Widget _personAvatar(Color color, IconData icon) {
    return Container(
      width: 48,
      height: 48,
      decoration: BoxDecoration(
        shape: BoxShape.circle,
        color: color.withValues(alpha: 0.14),
        border: Border.all(
          color: color.withValues(alpha: 0.25),
          width: 1.5,
        ),
      ),
      child: Icon(icon, size: 26, color: color),
    );
  }

  Widget _dot(double size, Color color) {
    return Container(
      width: size,
      height: size,
      decoration: BoxDecoration(
        shape: BoxShape.circle,
        color: color.withValues(alpha: 0.4),
      ),
    );
  }

  Widget _codeLine(double width, Color color) {
    return Container(
      margin: const EdgeInsets.symmetric(horizontal: 20),
      width: width,
      height: 4,
      decoration: BoxDecoration(
        borderRadius: BorderRadius.circular(2),
        color: color,
      ),
    );
  }

  Widget _book(double width, double height, Color color) {
    return Container(
      width: width,
      height: height,
      margin: const EdgeInsets.only(bottom: 3),
      decoration: BoxDecoration(
        color: color.withValues(alpha: 0.65),
        borderRadius: BorderRadius.circular(3),
        boxShadow: [
          BoxShadow(
            color: color.withValues(alpha: 0.15),
            blurRadius: 4,
            offset: const Offset(0, 2),
          ),
        ],
      ),
    );
  }
}
