import 'package:flutter/material.dart';
import 'package:shimmer/shimmer.dart';

class ShimmerBox extends StatelessWidget {
  final double width;
  final double height;
  final double radius;

  const ShimmerBox({
    super.key,
    required this.width,
    required this.height,
    this.radius = 8,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      width: width,
      height: height,
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(radius),
      ),
    );
  }
}

class ChipsShimmer extends StatelessWidget {
  const ChipsShimmer({super.key});

  @override
  Widget build(BuildContext context) {
    return Shimmer.fromColors(
      baseColor: const Color(0xFFE5E7EB),
      highlightColor: const Color(0xFFF9FAFB),
      child: SizedBox(
        height: 36,
        child: ListView(
          scrollDirection: Axis.horizontal,
          padding: const EdgeInsets.symmetric(horizontal: 20),
          children: List.generate(5, (i) {
            return Padding(
              padding: const EdgeInsets.only(right: 8),
              child: ShimmerBox(width: 70 + (i % 3) * 20, height: 36, radius: 20),
            );
          }),
        ),
      ),
    );
  }
}

class FeaturedCarouselShimmer extends StatelessWidget {
  const FeaturedCarouselShimmer({super.key});

  @override
  Widget build(BuildContext context) {
    final screenWidth = MediaQuery.of(context).size.width;
    final cardWidth = (screenWidth * 0.65).clamp(220.0, 280.0);
    final imageHeight = (cardWidth * 0.58).clamp(130.0, 160.0);
    final totalHeight = cardWidth * 1.35 + 16;

    return Shimmer.fromColors(
      baseColor: const Color(0xFFE5E7EB),
      highlightColor: const Color(0xFFF9FAFB),
      child: SizedBox(
        height: totalHeight,
        child: ListView(
          scrollDirection: Axis.horizontal,
          padding: const EdgeInsets.symmetric(horizontal: 20),
          children: List.generate(3, (_) {
            return Padding(
              padding: const EdgeInsets.only(right: 16),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  ShimmerBox(width: cardWidth, height: imageHeight, radius: 16),
                  const SizedBox(height: 12),
                  const ShimmerBox(width: 80, height: 20, radius: 6),
                  const SizedBox(height: 8),
                  ShimmerBox(width: cardWidth * 0.85, height: 16, radius: 4),
                  const SizedBox(height: 6),
                  ShimmerBox(width: cardWidth * 0.7, height: 14, radius: 4),
                  const SizedBox(height: 10),
                  ShimmerBox(width: cardWidth * 0.55, height: 14, radius: 4),
                  const SizedBox(height: 8),
                  ShimmerBox(width: cardWidth, height: 14, radius: 4),
                ],
              ),
            );
          }),
        ),
      ),
    );
  }
}

class NewsEventShimmer extends StatelessWidget {
  const NewsEventShimmer({super.key});

  @override
  Widget build(BuildContext context) {
    final screenWidth = MediaQuery.of(context).size.width;
    final cardWidth = screenWidth * 0.7;
    final imageHeight = cardWidth * 0.5;

    return Shimmer.fromColors(
      baseColor: const Color(0xFFE5E7EB),
      highlightColor: const Color(0xFFF9FAFB),
      child: SizedBox(
        height: imageHeight + 60,
        child: ListView(
          scrollDirection: Axis.horizontal,
          padding: const EdgeInsets.symmetric(horizontal: 20),
          children: List.generate(3, (_) {
            return Padding(
              padding: const EdgeInsets.only(right: 16),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  ShimmerBox(width: cardWidth, height: imageHeight, radius: 16),
                  const SizedBox(height: 10),
                  ShimmerBox(width: cardWidth * 0.78, height: 14, radius: 4),
                  const SizedBox(height: 6),
                  ShimmerBox(width: cardWidth * 0.57, height: 12, radius: 4),
                ],
              ),
            );
          }),
        ),
      ),
    );
  }
}

class PopularListShimmer extends StatelessWidget {
  const PopularListShimmer({super.key});

  @override
  Widget build(BuildContext context) {
    return Shimmer.fromColors(
      baseColor: const Color(0xFFE5E7EB),
      highlightColor: const Color(0xFFF9FAFB),
      child: Column(
        children: List.generate(4, (_) {
          return Padding(
            padding: const EdgeInsets.fromLTRB(20, 0, 20, 12),
            child: Row(
              children: [
                const ShimmerBox(width: 90, height: 90, radius: 10),
                const SizedBox(width: 12),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: const [
                      ShimmerBox(width: 60, height: 18, radius: 6),
                      SizedBox(height: 6),
                      ShimmerBox(width: double.infinity, height: 14, radius: 4),
                      SizedBox(height: 6),
                      ShimmerBox(width: 120, height: 12, radius: 4),
                      SizedBox(height: 6),
                      ShimmerBox(width: double.infinity, height: 12, radius: 4),
                    ],
                  ),
                ),
              ],
            ),
          );
        }),
      ),
    );
  }
}
