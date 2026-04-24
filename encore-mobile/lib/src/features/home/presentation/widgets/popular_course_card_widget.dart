import 'package:cached_network_image/cached_network_image.dart';
import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import '../../../../shared/models/course_model.dart';

class PopularCourseCardWidget extends StatelessWidget {
  final CourseModel course;
  final VoidCallback? onTap;

  const PopularCourseCardWidget({
    super.key,
    required this.course,
    this.onTap,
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
    return GestureDetector(
      onTap: onTap,
      child: Container(
        margin: const EdgeInsets.only(bottom: 12),
        padding: const EdgeInsets.all(10),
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
              borderRadius: BorderRadius.circular(10),
              child: course.thumbnail != null
                  ? CachedNetworkImage(
                      imageUrl: course.thumbnail!,
                      width: 90,
                      height: 90,
                      fit: BoxFit.cover,
                      placeholder: (_, __) => Container(
                        width: 90,
                        height: 90,
                        color: const Color(0xFFF3F4F6),
                        child: const Center(child: Icon(Icons.image, color: _greyText, size: 24)),
                      ),
                      errorWidget: (_, __, ___) => Container(
                        width: 90,
                        height: 90,
                        color: const Color(0xFFF3F4F6),
                        child: const Center(child: Icon(Icons.broken_image, color: _greyText, size: 24)),
                      ),
                    )
                  : Container(
                      width: 90,
                      height: 90,
                      color: const Color(0xFFF3F4F6),
                      child: const Center(child: Icon(Icons.school, color: _greyText, size: 24)),
                    ),
            ),
            const SizedBox(width: 12),

            // Info
            Expanded(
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
                  const SizedBox(height: 4),

                  // Duration & lessons
                  Row(
                    children: [
                      const Icon(Icons.access_time, size: 12, color: _greyText),
                      const SizedBox(width: 3),
                      Flexible(
                        child: Text(
                          course.displayDuration,
                          overflow: TextOverflow.ellipsis,
                          style: const TextStyle(fontSize: 10, color: _greyText, fontFamily: 'Poppins'),
                        ),
                      ),
                      const SizedBox(width: 10),
                      const Icon(Icons.menu_book, size: 12, color: _greyText),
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
          ],
        ),
      ),
    );
  }
}
