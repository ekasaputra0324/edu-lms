import 'package:flutter/material.dart';
import 'package:cached_network_image/cached_network_image.dart';
import 'package:intl/intl.dart';
import '../models/course_model.dart';

class CourseCardWidget extends StatelessWidget {
  final CourseModel course;
  final VoidCallback? onTap;

  const CourseCardWidget({super.key, required this.course, this.onTap});

  static const _accent = Color(0xFF00BECF);
  static const _darkText = Color(0xFF1F2937);
  static const _greyText = Color(0xFF9CA3AF);

  String _formatPrice(double price) {
    final formatter = NumberFormat.currency(locale: 'id_ID', symbol: 'Rp ', decimalDigits: 0);
    return formatter.format(price);
  }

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
              blurRadius: 10,
              offset: const Offset(0, 2),
            ),
          ],
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Thumbnail
            ClipRRect(
              borderRadius: const BorderRadius.vertical(top: Radius.circular(14)),
              child: AspectRatio(
                aspectRatio: 16 / 9,
                child: course.thumbnail != null
                    ? CachedNetworkImage(
                        imageUrl: course.thumbnail!,
                        fit: BoxFit.cover,
                        placeholder: (_, __) => Container(color: const Color(0xFFF3F4F6)),
                        errorWidget: (_, __, ___) => Container(
                          color: const Color(0xFFF3F4F6),
                          child: const Icon(Icons.image_outlined, size: 40, color: _greyText),
                        ),
                      )
                    : Container(
                        color: const Color(0xFFF3F4F6),
                        child: const Icon(Icons.school_outlined, size: 40, color: _greyText),
                      ),
              ),
            ),

            Padding(
              padding: const EdgeInsets.all(14),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  // Type badge
                  if (course.typeCourse != null)
                    Container(
                      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                      decoration: BoxDecoration(
                        color: _accent.withValues(alpha: 0.1),
                        borderRadius: BorderRadius.circular(6),
                      ),
                      child: Text(
                        course.typeCourse!.name,
                        style: const TextStyle(fontSize: 11, color: _accent, fontWeight: FontWeight.w600, fontFamily: 'Poppins'),
                      ),
                    ),

                  const SizedBox(height: 8),

                  // Title
                  Text(
                    course.title,
                    maxLines: 2,
                    overflow: TextOverflow.ellipsis,
                    style: const TextStyle(fontSize: 15, fontWeight: FontWeight.w600, color: _darkText, fontFamily: 'Poppins'),
                  ),

                  if (course.allInstructorNames != null) ...[
                    const SizedBox(height: 4),
                    Text(
                      course.allInstructorNames!,
                      maxLines: 1,
                      overflow: TextOverflow.ellipsis,
                      style: const TextStyle(fontSize: 13, color: _greyText, fontFamily: 'Poppins'),
                    ),
                  ],

                  const SizedBox(height: 10),

                  // Price + Rating row
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Text(
                        _formatPrice(course.priceValue),
                        style: const TextStyle(fontSize: 15, fontWeight: FontWeight.w700, color: _accent, fontFamily: 'Poppins'),
                      ),
                      if (course.reviewsCount != null && course.reviewsCount! > 0)
                        Row(
                          children: [
                            const Icon(Icons.star_rounded, size: 16, color: Color(0xFFF59E0B)),
                            const SizedBox(width: 3),
                            Text(
                              '${course.rating.toStringAsFixed(1)} (${course.reviewsCount})',
                              style: const TextStyle(fontSize: 12, color: _greyText, fontFamily: 'Poppins'),
                            ),
                          ],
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
