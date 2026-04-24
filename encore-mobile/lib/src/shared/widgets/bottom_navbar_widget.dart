import 'package:encore_mobile/src/features/home/presentation/pages/home_view.dart';
import 'package:encore_mobile/src/features/my_courses/presentation/pages/my_courses_view.dart';
import 'package:encore_mobile/src/features/my_courses/presentation/providers/my_courses_provider.dart';
import 'package:encore_mobile/src/features/profile/presentation/pages/profile_view.dart';
import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

/// Global key to control the bottom navbar tab from outside
final bottomNavKey = GlobalKey<BottomNavbarWidgetState>();

class BottomNavbarWidget extends ConsumerStatefulWidget {
  const BottomNavbarWidget({super.key});

  @override
  ConsumerState<BottomNavbarWidget> createState() => BottomNavbarWidgetState();
}

class BottomNavbarWidgetState extends ConsumerState<BottomNavbarWidget> {
  int _currentIndex = 0;

  void switchTab(int index) {
    if (index == 1) {
      ref.invalidate(myCoursesProvider);
      ref.invalidate(courseMaterialsProvider);
      ref.invalidate(certificatesProvider);
    }
    setState(() => _currentIndex = index);
  }

  final List<Widget> _pages = const [
    HomeView(),
    MyCoursesView(),
    ProfileView(),
  ];

  void _onTabTap(int index) {
    // Refresh data when switching to "Kursus Saya" tab
    if (index == 1) {
      ref.invalidate(myCoursesProvider);
      ref.invalidate(courseMaterialsProvider);
      ref.invalidate(certificatesProvider);
    }
    setState(() => _currentIndex = index);
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.white,
      body: IndexedStack(
        index: _currentIndex,
        children: _pages,
      ),
      bottomNavigationBar: BottomNavigationBar(
        currentIndex: _currentIndex,
        onTap: _onTabTap,
        type: BottomNavigationBarType.fixed,
        backgroundColor: Colors.white,
        selectedItemColor: const Color(0xFF00BECF),
        unselectedItemColor: Colors.grey.shade500,
        selectedLabelStyle: const TextStyle(fontFamily: 'Poppins', fontWeight: FontWeight.w600, fontSize: 12),
        unselectedLabelStyle: const TextStyle(fontFamily: 'Poppins', fontWeight: FontWeight.w400, fontSize: 12),
        elevation: 8,
        items: const [
          BottomNavigationBarItem(
            icon: Icon(Icons.home_outlined),
            activeIcon: Icon(Icons.home),
            label: 'Beranda',
          ),
          BottomNavigationBarItem(
            icon: Icon(Icons.menu_book_outlined),
            activeIcon: Icon(Icons.menu_book),
            label: 'Kursus Saya',
          ),
          BottomNavigationBarItem(
            icon: Icon(Icons.person_outline),
            activeIcon: Icon(Icons.person),
            label: 'Profil',
          ),
        ],
      ),
    );
  }
}
