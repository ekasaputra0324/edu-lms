import 'package:cached_network_image/cached_network_image.dart';
import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import '../../../../shared/models/course_model.dart';

class FeaturedCourseCardWidget extends StatelessWidget {
  final CourseModel course;
  final VoidCallback? onTap;
  final double cardWidth;

  const FeaturedCourseCardWidget({
    super.key,
    required this.course,
    this.onTap,
    this.cardWidth = 260,
  });

  static const _accent = Color(0xFF00BECF);
  static const _darkText = Color(0xFF1F2937);
  static const _greyText = Color(0xFF9CA3AF);

  String _formatPrice(double price) {
    final formatter = NumberFormat.currency(
      locale: 'id_ID',
      symbol: 'Rp ',
      decimalDigits: 0,
    );
    return formatter.format(price);
  }

  @override
  Widget build(BuildContext context) {
    final imageHeight = (cardWidth * 0.58).clamp(130.0, 160.0);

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
              color: Colors.black.withValues(alpha: 0.08),
              blurRadius: 12,
              offset: const Offset(0, 4),
            ),
          ],
        ),
        clipBehavior: Clip.hardEdge,
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Thumbnail with bookmark badge
            Stack(
              children: [
                ClipRRect(
                  borderRadius: const BorderRadius.vertical(top: Radius.circular(16)),
                  child: course.thumbnail != null
                      ? CachedNetworkImage(
                          imageUrl: course.thumbnail!,
                          height: imageHeight,
                          width: double.infinity,
                          fit: BoxFit.cover,
                          placeholder: (_, __) => Container(
                            height: imageHeight,
                            color: const Color(0xFFF3F4F6),
                            child: const Center(child: Icon(Icons.image, color: _greyText, size: 40)),
                          ),
                          errorWidget: (_, __, ___) => Container(
                            height: imageHeight,
                            color: const Color(0xFFF3F4F6),
                            child: const Center(child: Icon(Icons.broken_image, color: _greyText, size: 40)),
                          ),
                        )
                      : Container(
                          height: imageHeight,
                          color: const Color(0xFFF3F4F6),
                          child: const Center(child: Icon(Icons.school, color: _greyText, size: 40)),
                        ),
                ),
                if (course.displayBookmarksCount > 0)
                  Positioned(
                    top: 10,
                    right: 10,
                    child: Container(
                      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                      decoration: BoxDecoration(
                        color: Colors.black.withValues(alpha: 0.6),
                        borderRadius: BorderRadius.circular(8),
                      ),
                      child: Row(
                        mainAxisSize: MainAxisSize.min,
                        children: [
                          const Icon(Icons.bookmark, color: Colors.white, size: 14),
                          const SizedBox(width: 4),
                          Text(
                            '${course.displayBookmarksCount}',
                            style: const TextStyle(
                              color: Colors.white,
                              fontSize: 12,
                              fontWeight: FontWeight.w500,
                              fontFamily: 'Poppins',
                            ),
                          ),
                        ],
                      ),
                    ),
                  ),
              ],
            ),

            // Content
            Expanded(
              child: Padding(
                padding: const EdgeInsets.fromLTRB(10, 8, 10, 8),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    // Category tag
                    if (course.typeCourse != null)
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
                        decoration: BoxDecoration(
                          color: _accent.withValues(alpha: 0.1),
                          borderRadius: BorderRadius.circular(6),
                        ),
                        child: Text(
                          course.typeCourse!.name,
                          style: const TextStyle(
                            fontSize: 10,
                            fontWeight: FontWeight.w500,
                            color: _accent,
                            fontFamily: 'Poppins',
                          ),
                        ),
                      ),
                    const SizedBox(height: 4),

                    // Title
                    Text(
                      course.title,
                      maxLines: 2,
                      overflow: TextOverflow.ellipsis,
                      style: const TextStyle(
                        fontSize: 13,
                        fontWeight: FontWeight.w600,
                        color: _darkText,
                        fontFamily: 'Poppins',
                      ),
                    ),

                    const Spacer(),

                    // Duration & lessons row
                    Row(
                      children: [
                        const Icon(Icons.access_time, size: 13, color: _greyText),
                        const SizedBox(width: 3),
                        Flexible(
                          child: Text(
                            course.displayDuration,
                            overflow: TextOverflow.ellipsis,
                            style: const TextStyle(fontSize: 10, color: _greyText, fontFamily: 'Poppins'),
                          ),
                        ),
                        const SizedBox(width: 10),
                        const Icon(Icons.menu_book, size: 13, color: _greyText),
                        const SizedBox(width: 3),
                        Flexible(
                          child: Text(
                            '${course.displayLessonsCount} Pelajaran',
                            overflow: TextOverflow.ellipsis,
                            style: const TextStyle(fontSize: 10, color: _greyText, fontFamily: 'Poppins'),
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 4),

                    // Price row
                    Row(
                      children: [
                        if (course.hasDiscount) ...[
                          Container(
                            padding: const EdgeInsets.symmetric(horizontal: 5, vertical: 1),
                            decoration: BoxDecoration(
                              color: const Color(0xFFFF6B6B).withValues(alpha: 0.1),
                              borderRadius: BorderRadius.circular(4),
                            ),
                            child: Text(
                              '-${course.discountPercent}%',
                              style: const TextStyle(
                                fontSize: 10,
                                fontWeight: FontWeight.w700,
                                color: Color(0xFFFF6B6B),
                                fontFamily: 'Poppins',
                              ),
                            ),
                          ),
                          const SizedBox(width: 6),
                          Flexible(
                            child: Text(
                              _formatPrice(course.priceValue),
                              overflow: TextOverflow.ellipsis,
                              style: const TextStyle(
                                fontSize: 10,
                                color: _greyText,
                                fontFamily: 'Poppins',
                                decoration: TextDecoration.lineThrough,
                                decorationColor: _greyText,
                              ),
                            ),
                          ),
                          const SizedBox(width: 6),
                        ],
                        Flexible(
                          child: Text(
                            _formatPrice(course.finalPrice),
                            overflow: TextOverflow.ellipsis,
                            style: const TextStyle(
                              fontSize: 14,
                              fontWeight: FontWeight.w700,
                              color: _accent,
                              fontFamily: 'Poppins',
                            ),
                          ),
                        ),
                      ],
                    ),
                  ],
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
