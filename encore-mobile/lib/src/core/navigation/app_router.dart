import 'package:flutter/foundation.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import '../../features/auth/presentation/pages/login_view.dart';
import '../../features/auth/presentation/pages/register_view.dart';
import '../../features/auth/presentation/pages/forgot_password_request_view.dart';
import '../../features/auth/presentation/pages/forgot_password_view.dart';
import '../../features/auth/presentation/pages/email_verification_view.dart';
import '../../features/auth/presentation/providers/auth_provider.dart';
import '../../features/home/presentation/pages/checkout_view.dart';
import '../../features/home/presentation/pages/course_detail_view.dart';
import '../../features/home/presentation/pages/news_event_detail_view.dart';
import '../../features/home/presentation/pages/all_courses_view.dart';
import '../../features/home/presentation/pages/all_news_events_view.dart';
import '../../features/home/presentation/pages/quiz_view.dart';
import '../../features/home/presentation/pages/quiz_result_view.dart';
import '../../features/my_courses/presentation/pages/video_player_view.dart';
import '../../features/my_courses/presentation/pages/all_certificates_view.dart';
import '../../features/my_courses/presentation/pages/all_my_courses_view.dart';
import '../../shared/models/material_model.dart';
import '../../features/transaction/presentation/pages/transaction_view.dart';
import '../../features/transaction/presentation/pages/transaction_detail_view.dart';
import '../../features/my_courses/presentation/pages/certificate_detail_view.dart';
import '../../features/profile/presentation/pages/profile_information_view.dart';
import '../../features/profile/presentation/pages/profile_edit_view.dart';
import '../../features/profile/presentation/pages/my_vouchers_view.dart';
import '../../features/notification/presentation/pages/notification_view.dart';
import '../../shared/widgets/bottom_navbar_widget.dart';
import '../../features/splash/splash_screen.dart';
import '../network/session_monitor.dart';
import 'navigation_service.dart';

final routerProvider = Provider<GoRouter>((ref) {
  return GoRouter(
    navigatorKey: NavigationService.navigatorKey,
    initialLocation: '/splash',
    redirect: (context, state) {
      final authState = ref.read(authProvider);
      final isAuth = authState.isAuthenticated;
      final location = state.matchedLocation;

      // Public routes that don't need auth
      const publicRoutes = ['/', '/splash', '/login', '/register', '/forgot-password', '/forgot-password/reset', '/verify-email'];
      final isPublicRoute = publicRoutes.contains(location);

      // Not authenticated + trying to access protected route → login
      if (!isAuth && !isPublicRoute) return '/';

      return null;
    },
    routes: [
      GoRoute(
        path: '/splash',
        name: 'splash',
        builder: (context, state) => const SplashScreen(),
      ),
      GoRoute(
        path: '/',
        name: 'login',
        builder: (context, state) => const LoginView(),
      ),
      GoRoute(path: '/login', redirect: (context, state) => '/'),
      GoRoute(
        path: '/register',
        name: 'register',
        builder: (context, state) => const RegisterView(),
      ),
      GoRoute(
        path: '/forgot-password',
        name: 'forgot_password_request',
        builder: (context, state) => const ForgotPasswordRequestView(),
      ),
      GoRoute(
        path: '/forgot-password/reset',
        name: 'forgot_password_reset',
        builder: (context, state) {
          final email = state.extra as String?;
          return ForgotPasswordView(email: email);
        },
      ),
      GoRoute(
        path: '/verify-email',
        name: 'verify_email',
        builder: (context, state) {
          final email = state.extra as String? ?? '';
          return EmailVerificationView(email: email);
        },
      ),
      GoRoute(
        path: '/home',
        name: 'home',
        builder: (context, state) => SessionMonitor(
          child: BottomNavbarWidget(key: bottomNavKey),
        ),
      ),
      GoRoute(
        path: '/course/:courseId',
        name: 'course_detail',
        builder: (context, state) {
          final courseId = state.pathParameters['courseId'] ?? '';
          return CourseDetailView(courseId: courseId);
        },
      ),
      GoRoute(
        path: '/course/:courseId/checkout',
        name: 'checkout',
        builder: (context, state) {
          final courseId = state.pathParameters['courseId'] ?? '';
          return CheckoutView(courseId: courseId);
        },
      ),
      GoRoute(
        path: '/video/:videoId',
        name: 'video_player',
        builder: (context, state) {
          final videoId = state.pathParameters['videoId'] ?? '';
          final extra = state.extra as Map<String, dynamic>?;
          final courseId = extra?['courseId'] as String?;
          final materials = extra?['materials'] as List<MaterialModel>?;
          final currentIndex = extra?['currentIndex'] as int?;
          return VideoPlayerView(
            key: ValueKey('video_$videoId'),
            videoId: videoId,
            courseId: courseId,
            materials: materials,
            currentIndex: currentIndex,
          );
        },
      ),
      GoRoute(
        path: '/quiz/:quizId',
        name: 'quiz',
        builder: (context, state) {
          final quizId = state.pathParameters['quizId'] ?? '';
          final extra = state.extra as Map<String, dynamic>?;
          final courseId = extra?['courseId'] as String?;
          final passingScore = extra?['passingScore'] as int?;
          return QuizView(
            quizId: quizId,
            courseId: courseId,
            passingScore: passingScore,
          );
        },
      ),
      GoRoute(
        path: '/quiz/:quizId/result',
        name: 'quiz_result',
        builder: (context, state) {
          final quizId = state.pathParameters['quizId'] ?? '';
          final extra = state.extra as Map<String, dynamic>?;
          final result = extra?['result'] as Map<String, dynamic>? ?? {};
          final courseId = extra?['courseId'] as String?;
          final passingScore = extra?['passingScore'] as int?;
          return QuizResultView(
            quizId: quizId,
            result: result,
            courseId: courseId,
            passingScore: passingScore,
          );
        },
      ),
      GoRoute(
        path: '/certificate/:id',
        name: 'certificate_detail',
        builder: (context, state) {
          final id = state.pathParameters['id'] ?? '';
          return CertificateDetailView(certificateId: id);
        },
      ),
      GoRoute(
        path: '/transactions',
        name: 'transactions',
        builder: (context, state) => const TransactionView(),
      ),
      GoRoute(
        path: '/transaction/:id',
        name: 'transaction_detail',
        builder: (context, state) {
          final id = state.pathParameters['id'] ?? '';
          return TransactionDetailView(transactionId: id);
        },
      ),
      GoRoute(
        path: '/all-courses',
        name: 'all_courses',
        builder: (context, state) => const AllCoursesView(),
      ),
      GoRoute(
        path: '/all-certificates',
        name: 'all_certificates',
        builder: (context, state) => const AllCertificatesView(),
      ),
      GoRoute(
        path: '/all-my-courses',
        name: 'all_my_courses',
        builder: (context, state) => const AllMyCoursesView(),
      ),
      GoRoute(
        path: '/all-news-events',
        name: 'all_news_events',
        builder: (context, state) => const AllNewsEventsView(),
      ),
      GoRoute(
        path: '/news-event/:id',
        name: 'news_event_detail',
        builder: (context, state) {
          final id = state.pathParameters['id'] ?? '';
          return NewsEventDetailView(newsEventId: id);
        },
      ),
      GoRoute(
        path: '/profile/info',
        name: 'profile_information',
        builder: (context, state) => const ProfileInformationView(),
      ),
      GoRoute(
        path: '/profile/edit',
        name: 'profile_edit',
        builder: (context, state) => const ProfileEditView(),
      ),
      GoRoute(
        path: '/profile/vouchers',
        name: 'my_vouchers',
        builder: (context, state) => const MyVouchersView(),
      ),
      GoRoute(
        path: '/notifications',
        name: 'notifications',
        builder: (context, state) => const NotificationView(),
      ),
    ],
  );
});
