import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import 'package:cached_network_image/cached_network_image.dart';
import 'package:url_launcher/url_launcher.dart';
import '../../../../shared/models/news_event_model.dart';
import '../providers/news_event_provider.dart';

class NewsEventDetailView extends ConsumerWidget {
  final String newsEventId;

  const NewsEventDetailView({super.key, required this.newsEventId});

  static const _accent = Color(0xFF00BECF);
  static const _darkText = Color(0xFF1F2937);
  static const _greyText = Color(0xFF9CA3AF);

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final detailAsync = ref.watch(newsEventDetailProvider(newsEventId));

    return Scaffold(
      backgroundColor: Colors.white,
      body: detailAsync.when(
        data: (item) => _buildContent(context, ref, item),
        loading: () => const Center(child: CircularProgressIndicator()),
        error: (error, _) => Center(
          child: Padding(
            padding: const EdgeInsets.all(24),
            child: Column(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                const Icon(Icons.error_outline, size: 48, color: Colors.grey),
                const SizedBox(height: 16),
                const Text('Gagal memuat detail',
                    style: TextStyle(fontFamily: 'Poppins')),
                const SizedBox(height: 16),
                ElevatedButton(
                  onPressed: () =>
                      ref.invalidate(newsEventDetailProvider(newsEventId)),
                  child: const Text('Coba Lagi'),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }

  Widget _buildContent(
      BuildContext context, WidgetRef ref, NewsEventModel item) {
    return CustomScrollView(
      slivers: [
        // Hero image
        SliverAppBar(
          expandedHeight: 240,
          pinned: true,
          backgroundColor: Colors.white,
          elevation: 0,
          leading: Padding(
            padding: const EdgeInsets.all(8),
            child: CircleAvatar(
              backgroundColor: Colors.black.withValues(alpha: 0.3),
              child: IconButton(
                icon: const Icon(Icons.arrow_back, color: Colors.white, size: 20),
                onPressed: () => context.pop(),
              ),
            ),
          ),
          flexibleSpace: FlexibleSpaceBar(
            background: item.thumbnail != null
                ? CachedNetworkImage(
                    imageUrl: item.thumbnail!,
                    width: double.infinity,
                    height: 240,
                    fit: BoxFit.cover,
                    placeholder: (_, __) => Container(
                      color: Colors.grey[200],
                      child:
                          const Center(child: CircularProgressIndicator()),
                    ),
                    errorWidget: (_, __, ___) => Container(
                      color: Colors.grey[200],
                      child: const Icon(Icons.image_not_supported,
                          size: 48, color: Colors.grey),
                    ),
                  )
                : Container(
                    color: Colors.grey[200],
                    child: const Icon(Icons.image, size: 48, color: Colors.grey),
                  ),
          ),
        ),

        // Body content
        SliverToBoxAdapter(
          child: Transform.translate(
            offset: const Offset(0, -20),
            child: Container(
              decoration: const BoxDecoration(
                color: Colors.white,
                borderRadius: BorderRadius.vertical(top: Radius.circular(24)),
              ),
              padding: const EdgeInsets.fromLTRB(20, 28, 20, 40),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  // Category badge
                  Container(
                    padding:
                        const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                    decoration: BoxDecoration(
                      color: item.isEvent
                          ? const Color(0xFFFF6B6B)
                          : _accent,
                      borderRadius: BorderRadius.circular(8),
                    ),
                    child: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        Icon(
                          item.isEvent ? Icons.event : Icons.newspaper,
                          color: Colors.white,
                          size: 16,
                        ),
                        const SizedBox(width: 6),
                        Text(
                          item.displayCategory,
                          style: const TextStyle(
                            color: Colors.white,
                            fontSize: 12,
                            fontWeight: FontWeight.w600,
                            fontFamily: 'Poppins',
                          ),
                        ),
                      ],
                    ),
                  ),

                  const SizedBox(height: 16),

                  // Title
                  Text(
                    item.title,
                    style: const TextStyle(
                      fontSize: 22,
                      fontWeight: FontWeight.w700,
                      color: _darkText,
                      fontFamily: 'Poppins',
                      height: 1.3,
                    ),
                  ),

                  const SizedBox(height: 16),

                  // Meta info row
                  _buildMetaRow(item),

                  const SizedBox(height: 24),

                  // Divider
                  const Divider(height: 1, color: Color(0xFFE5E7EB)),

                  const SizedBox(height: 24),

                  // Description
                  if (item.description != null && item.description!.isNotEmpty)
                    Text(
                      item.description!,
                      style: const TextStyle(
                        fontSize: 15,
                        color: Color(0xFF4B5563),
                        fontFamily: 'Poppins',
                        height: 1.7,
                      ),
                    )
                  else
                    const Center(
                      child: Padding(
                        padding: EdgeInsets.symmetric(vertical: 32),
                        child: Text(
                          'Belum ada deskripsi',
                          style: TextStyle(
                            color: _greyText,
                            fontFamily: 'Poppins',
                          ),
                        ),
                      ),
                    ),

                  // Link & File buttons
                  if (item.link != null || item.file != null) ...[
                    const SizedBox(height: 24),
                    const Divider(height: 1, color: Color(0xFFE5E7EB)),
                    const SizedBox(height: 20),
                    Wrap(
                      spacing: 12,
                      runSpacing: 12,
                      children: [
                        if (item.link != null)
                          _actionButton(
                            icon: Icons.link,
                            label: item.linkName ?? 'Buka Link',
                            color: _accent,
                            onTap: () => launchUrl(
                              Uri.parse(item.link!),
                              mode: LaunchMode.externalApplication,
                            ),
                          ),
                        if (item.file != null)
                          _actionButton(
                            icon: Icons.picture_as_pdf,
                            label: item.fileName ?? 'Download File',
                            color: const Color(0xFFEF4444),
                            onTap: () => launchUrl(
                              Uri.parse(item.file!),
                              mode: LaunchMode.externalApplication,
                            ),
                          ),
                      ],
                    ),
                  ],
                ],
              ),
            ),
          ),
        ),
      ],
    );
  }

  Widget _buildMetaRow(NewsEventModel item) {
    return Wrap(
      spacing: 20,
      runSpacing: 10,
      children: [
        if (item.formattedEventDate.isNotEmpty)
          _metaItem(
            Icons.event_outlined,
            item.formattedEventDate,
          ),
        if (item.formattedCreatedAt.isNotEmpty)
          _metaItem(
            Icons.access_time_outlined,
            item.formattedCreatedAt,
          ),
      ],
    );
  }

  Widget _actionButton({
    required IconData icon,
    required String label,
    required Color color,
    required VoidCallback onTap,
  }) {
    return Material(
      color: color.withValues(alpha: 0.1),
      borderRadius: BorderRadius.circular(12),
      child: InkWell(
        onTap: onTap,
        borderRadius: BorderRadius.circular(12),
        child: Padding(
          padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
          child: Row(
            mainAxisSize: MainAxisSize.min,
            children: [
              Icon(icon, size: 20, color: color),
              const SizedBox(width: 8),
              Text(
                label,
                style: TextStyle(
                  fontSize: 14,
                  fontWeight: FontWeight.w600,
                  color: color,
                  fontFamily: 'Poppins',
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _metaItem(IconData icon, String text) {
    return Row(
      mainAxisSize: MainAxisSize.min,
      children: [
        Icon(icon, size: 18, color: _greyText),
        const SizedBox(width: 6),
        Text(
          text,
          style: const TextStyle(
            fontSize: 13,
            color: _greyText,
            fontFamily: 'Poppins',
          ),
        ),
      ],
    );
  }
}
