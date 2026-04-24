import 'package:flutter/material.dart';
import '../../../../shared/models/news_event_model.dart';
import '../../../../core/config/app_config.dart';

class NewsEventCardWidget extends StatelessWidget {
  final NewsEventModel newsEvent;
  final VoidCallback? onTap;

  const NewsEventCardWidget({
    super.key,
    required this.newsEvent,
    this.onTap,
  });

  static const _accent = Color(0xFF00BECF);
  static const _darkText = Color(0xFF1F2937);
  static const _greyText = Color(0xFF9CA3AF);

  @override
  Widget build(BuildContext context) {
    final screenWidth = MediaQuery.of(context).size.width;
    final cardWidth = screenWidth * 0.7;
    final imageHeight = cardWidth * 0.5;

    return GestureDetector(
      onTap: onTap,
      child: Container(
        width: cardWidth,
        margin: const EdgeInsets.only(right: 16),
        decoration: BoxDecoration(
          color: Colors.white,
          borderRadius: BorderRadius.circular(16),
          boxShadow: [
            BoxShadow(
              color: Colors.black.withValues(alpha: 0.06),
              blurRadius: 12,
              offset: const Offset(0, 4),
            ),
          ],
        ),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Thumbnail
            ClipRRect(
              borderRadius: const BorderRadius.vertical(top: Radius.circular(16)),
              child: Stack(
                children: [
                  newsEvent.thumbnail != null
                      ? Image.network(
                          newsEvent.thumbnail!.startsWith('http')
                              ? newsEvent.thumbnail!
                              : '${AppConfig.baseUrl}/storage/${newsEvent.thumbnail}',
                          height: imageHeight,
                          width: double.infinity,
                          fit: BoxFit.cover,
                          errorBuilder: (_, __, ___) => _imagePlaceholder(imageHeight),
                        )
                      : _imagePlaceholder(imageHeight),
                  // Category badge
                  Positioned(
                    top: 10,
                    left: 10,
                    child: Container(
                      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                      decoration: BoxDecoration(
                        color: newsEvent.isEvent
                            ? const Color(0xFFFF6B6B)
                            : _accent,
                        borderRadius: BorderRadius.circular(8),
                      ),
                      child: Row(
                        mainAxisSize: MainAxisSize.min,
                        children: [
                          Icon(
                            newsEvent.isEvent ? Icons.event : Icons.newspaper,
                            color: Colors.white,
                            size: 14,
                          ),
                          const SizedBox(width: 4),
                          Text(
                            newsEvent.displayCategory,
                            style: const TextStyle(
                              color: Colors.white,
                              fontSize: 11,
                              fontWeight: FontWeight.w600,
                              fontFamily: 'Poppins',
                            ),
                          ),
                        ],
                      ),
                    ),
                  ),
                ],
              ),
            ),
            // Content
            Padding(
              padding: const EdgeInsets.all(12),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    newsEvent.title,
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
                  if (newsEvent.displayDate.isNotEmpty) ...[
                    const SizedBox(height: 8),
                    Row(
                      children: [
                        const Icon(Icons.calendar_today_outlined, size: 14, color: _greyText),
                        const SizedBox(width: 4),
                        Flexible(
                          child: Text(
                            newsEvent.displayDate,
                            overflow: TextOverflow.ellipsis,
                            style: const TextStyle(
                              fontSize: 12,
                              color: _greyText,
                              fontFamily: 'Poppins',
                            ),
                          ),
                        ),
                      ],
                    ),
                  ],
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _imagePlaceholder(double height) {
    return Container(
      height: height,
      color: const Color(0xFFE5E7EB),
      child: const Center(
        child: Icon(Icons.image_outlined, size: 40, color: Color(0xFF9CA3AF)),
      ),
    );
  }
}
