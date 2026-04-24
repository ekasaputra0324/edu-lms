import 'package:flutter/foundation.dart' show kIsWeb, debugPrint;
import 'package:flutter/material.dart';

/// Widget untuk menampilkan network image dengan handling khusus untuk web platform
/// Mengatasi CORS issue di Flutter Web dengan fallback yang lebih baik
class NetworkImageWidget extends StatelessWidget {
  final String? imageUrl;
  final BoxFit fit;
  final double? width;
  final double? height;
  final Widget Function(BuildContext)? placeholder;
  final Widget Function(BuildContext)? errorWidget;
  final BorderRadius? borderRadius;

  const NetworkImageWidget({
    super.key,
    required this.imageUrl,
    this.fit = BoxFit.cover,
    this.width,
    this.height,
    this.placeholder,
    this.errorWidget,
    this.borderRadius,
  });

  @override
  Widget build(BuildContext context) {
    // Jika imageUrl null atau kosong, langsung tampilkan error widget
    if (imageUrl == null || imageUrl!.isEmpty) {
      return _buildErrorWidget(context);
    }

    Widget imageWidget;

    if (kIsWeb) {
      // Untuk Web: Gunakan Image.network dengan headers khusus
      // CATATAN: Ini masih memerlukan CORS header yang benar dari server
      imageWidget = Image.network(
        imageUrl!,
        fit: fit,
        width: width,
        height: height,
        errorBuilder: (context, error, stackTrace) {
          debugPrint('Error loading image on web: $error');
          return _buildErrorWidget(context);
        },
        loadingBuilder: (context, child, loadingProgress) {
          if (loadingProgress == null) return child;
          if (placeholder != null) return placeholder!(context);
          return _buildLoadingWidget(loadingProgress);
        },
        // Tambahkan cache buster untuk menghindari CORS cache issue
        cacheWidth: width?.toInt(),
        cacheHeight: height?.toInt(),
      );
    } else {
      // Untuk Mobile/Desktop: Gunakan Image.network normal
      imageWidget = Image.network(
        imageUrl!,
        fit: fit,
        width: width,
        height: height,
        errorBuilder: (context, error, stackTrace) {
          debugPrint('Error loading image: $error');
          return _buildErrorWidget(context);
        },
        loadingBuilder: (context, child, loadingProgress) {
          if (loadingProgress == null) return child;
          if (placeholder != null) return placeholder!(context);
          return _buildLoadingWidget(loadingProgress);
        },
      );
    }

    // Wrap dengan ClipRRect jika ada borderRadius
    if (borderRadius != null) {
      return ClipRRect(
        borderRadius: borderRadius!,
        child: imageWidget,
      );
    }

    return imageWidget;
  }

  Widget _buildLoadingWidget(ImageChunkEvent loadingProgress) {
    return Container(
      width: width,
      height: height,
      color: Colors.grey.shade200,
      child: Center(
        child: CircularProgressIndicator(
          strokeWidth: 2,
          value: loadingProgress.expectedTotalBytes != null
              ? loadingProgress.cumulativeBytesLoaded /
                  loadingProgress.expectedTotalBytes!
              : null,
        ),
      ),
    );
  }

  Widget _buildErrorWidget(BuildContext context) {
    if (errorWidget != null) {
      return errorWidget!(context);
    }

    return Container(
      width: width,
      height: height,
      color: const Color(0xFF00BECF).withValues(alpha: 0.1),
      child: const Icon(
        Icons.person,
        color: Color(0xFF00BECF),
        size: 30,
      ),
    );
  }
}

/// Widget khusus untuk avatar instructor (circular)
class InstructorAvatarWidget extends StatelessWidget {
  final String? imageUrl;
  final double size;

  const InstructorAvatarWidget({
    super.key,
    required this.imageUrl,
    this.size = 60,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      width: size,
      height: size,
      decoration: BoxDecoration(
        shape: BoxShape.circle,
        color: Colors.grey.shade200,
      ),
      child: ClipRRect(
        borderRadius: BorderRadius.circular(size / 2),
        child: NetworkImageWidget(
          imageUrl: imageUrl,
          width: size,
          height: size,
          fit: BoxFit.cover,
          errorWidget: (context) => Container(
            decoration: const BoxDecoration(
              color: Color(0xFF00BECF),
              shape: BoxShape.circle,
            ),
            child: Icon(
              Icons.person,
              color: Colors.white,
              size: size * 0.5,
            ),
          ),
        ),
      ),
    );
  }
}

/// Widget khusus untuk profile image instructor (rectangular)
class InstructorProfileImageWidget extends StatelessWidget {
  final String? imageUrl;
  final double height;

  const InstructorProfileImageWidget({
    super.key,
    required this.imageUrl,
    this.height = 220,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      width: double.infinity,
      height: height,
      decoration: BoxDecoration(
        borderRadius: BorderRadius.circular(8),
        color: Colors.grey.shade100,
      ),
      child: NetworkImageWidget(
        imageUrl: imageUrl,
        fit: BoxFit.cover,
        borderRadius: BorderRadius.circular(8),
        errorWidget: (context) => Container(
          decoration: BoxDecoration(
            color: const Color(0xFF00BECF).withValues(alpha: 0.1),
            borderRadius: BorderRadius.circular(8),
          ),
          child: const Icon(
            Icons.person,
            color: Color(0xFF00BECF),
            size: 80,
          ),
        ),
      ),
    );
  }
}
