import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import '../../../../shared/models/news_event_model.dart';
import '../../../../core/config/app_config.dart';
import '../providers/news_event_provider.dart';

class AllNewsEventsView extends ConsumerWidget {
  const AllNewsEventsView({super.key});

  static const _accent = Color(0xFF00BECF);
  static const _darkText = Color(0xFF1F2937);
  static const _greyText = Color(0xFF9CA3AF);

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final newsAsync = ref.watch(newsEventsProvider);

    return Scaffold(
      backgroundColor: const Color(0xFFF9FAFB),
      appBar: AppBar(
        backgroundColor: Colors.white,
        elevation: 0,
        leading: IconButton(
          icon: const Icon(Icons.arrow_back, color: _darkText),
          onPressed: () => context.pop(),
        ),
        title: const Text(
          'Berita & Event',
          style: TextStyle(
            fontSize: 18,
            fontWeight: FontWeight.w700,
            color: _darkText,
            fontFamily: 'Poppins',
          ),
        ),
        centerTitle: true,
      ),
      body: newsAsync.when(
        data: (items) {
          if (items.isEmpty) {
            return Center(
              child: Column(
                mainAxisAlignment: MainAxisAlignment.center,
                children: const [
                  Icon(Icons.newspaper_outlined, size: 48, color: _greyText),
                  SizedBox(height: 12),
                  Text('Belum ada berita & event',
                      style: TextStyle(color: _greyText, fontFamily: 'Poppins')),
                ],
              ),
            );
          }
          return RefreshIndicator(
            color: _accent,
            onRefresh: () async => ref.invalidate(newsEventsProvider),
            child: ListView.builder(
              padding: const EdgeInsets.all(20),
              itemCount: items.length,
              itemBuilder: (context, index) {
                return _NewsEventListItem(
                  item: items[index],
                  onTap: () => context.push('/news-event/${items[index].id}'),
                );
              },
            ),
          );
        },
        loading: () => const Center(child: CircularProgressIndicator()),
        error: (_, __) => Center(
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              const Icon(Icons.error_outline, size: 48, color: Colors.red),
              const SizedBox(height: 12),
              const Text('Gagal memuat', style: TextStyle(fontFamily: 'Poppins')),
              const SizedBox(height: 8),
              TextButton(
                onPressed: () => ref.invalidate(newsEventsProvider),
                child: const Text('Coba Lagi', style: TextStyle(color: _accent)),
              ),
            ],
          ),
        ),
      ),
    );
  }
}

class _NewsEventListItem extends StatelessWidget {
  final NewsEventModel item;
  final VoidCallback? onTap;

  const _NewsEventListItem({required this.item, this.onTap});

  static const _darkText = Color(0xFF1F2937);
  static const _greyText = Color(0xFF9CA3AF);
  static const _accent = Color(0xFF00BECF);

  @override
  Widget build(BuildContext context) {
    return GestureDetector(
      onTap: onTap,
      child: Container(
        margin: const EdgeInsets.only(bottom: 16),
        decoration: BoxDecoration(
          color: Colors.white,
          borderRadius: BorderRadius.circular(14),
          boxShadow: [
            BoxShadow(
              color: Colors.black.withValues(alpha: 0.05),
              blurRadius: 8,
              offset: const Offset(0, 2),
            ),
          ],
        ),
        child: Row(
          children: [
            // Thumbnail
            ClipRRect(
              borderRadius: const BorderRadius.horizontal(left: Radius.circular(14)),
              child: item.thumbnail != null
                  ? Image.network(
                      item.thumbnail!.startsWith('http')
                          ? item.thumbnail!
                          : '${AppConfig.baseUrl}/storage/${item.thumbnail}',
                      width: 110,
                      height: 100,
                      fit: BoxFit.cover,
                      errorBuilder: (_, __, ___) => _placeholder(),
                    )
                  : _placeholder(),
            ),
            // Content
            Expanded(
              child: Padding(
                padding: const EdgeInsets.all(12),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    // Badge
                    Container(
                      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
                      decoration: BoxDecoration(
                        color: item.isEvent
                            ? const Color(0xFFFF6B6B)
                            : _accent,
                        borderRadius: BorderRadius.circular(6),
                      ),
                      child: Text(
                        item.displayCategory,
                        style: const TextStyle(
                          color: Colors.white,
                          fontSize: 10,
                          fontWeight: FontWeight.w600,
                          fontFamily: 'Poppins',
                        ),
                      ),
                    ),
                    const SizedBox(height: 6),
                    // Title
                    Text(
                      item.title,
                      maxLines: 2,
                      overflow: TextOverflow.ellipsis,
                      style: const TextStyle(
                        fontSize: 14,
                        fontWeight: FontWeight.w600,
                        color: _darkText,
                        fontFamily: 'Poppins',
                        height: 1.3,
                      ),
                    ),
                    if (item.displayDate.isNotEmpty) ...[
                      const SizedBox(height: 6),
                      Row(
                        children: [
                          const Icon(Icons.calendar_today_outlined,
                              size: 13, color: _greyText),
                          const SizedBox(width: 4),
                          Text(
                            item.displayDate,
                            style: const TextStyle(
                              fontSize: 11,
                              color: _greyText,
                              fontFamily: 'Poppins',
                            ),
                          ),
                        ],
                      ),
                    ],
                  ],
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _placeholder() {
    return Container(
      width: 110,
      height: 100,
      color: const Color(0xFFE5E7EB),
      child: const Center(
        child: Icon(Icons.image_outlined, size: 28, color: Color(0xFF9CA3AF)),
      ),
    );
  }
}
