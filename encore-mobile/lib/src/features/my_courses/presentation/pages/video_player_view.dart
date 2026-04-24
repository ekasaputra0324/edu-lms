import 'dart:async';
import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import 'package:media_kit/media_kit.dart';
import 'package:media_kit_video/media_kit_video.dart';
import 'package:url_launcher/url_launcher.dart';
import '../../../../shared/models/material_model.dart';
import '../../../../shared/models/teaching_material_model.dart';
import '../../../../shared/models/video_model.dart';
import '../../../home/presentation/providers/course_provider.dart';
import '../../data/services/material_service.dart';
import '../providers/my_courses_provider.dart';

final videoDetailProvider =
    FutureProvider.family<VideoModel, String>((ref, videoId) async {
  final service = ref.watch(materialServiceProvider);
  return await service.getVideoDetail(videoId);
});

class VideoPlayerView extends ConsumerStatefulWidget {
  final String videoId;
  final String? courseId;
  final List<MaterialModel>? materials;
  final int? currentIndex;

  const VideoPlayerView({
    super.key,
    required this.videoId,
    this.courseId,
    this.materials,
    this.currentIndex,
  });

  @override
  ConsumerState<VideoPlayerView> createState() => _VideoPlayerViewState();
}

class _VideoPlayerViewState extends ConsumerState<VideoPlayerView> {
  Player? _player;
  VideoController? _videoController;
  final List<StreamSubscription> _subscriptions = [];

  static const _accent = Color(0xFF00BECF);
  static const _darkText = Color(0xFF1F2937);
  static const _greyText = Color(0xFF9CA3AF);

  late String _currentVideoId;
  late int? _currentIndex;

  bool _playerInitialized = false;
  bool _markedWatched = false;
  bool _videoFinished = false;
  bool _isPlaying = false;
  int _selectedTab = 0; // 0 = Tools, 1 = Bahan Ajar

  // Save container reference for safe use in dispose()
  ProviderContainer? _container;

  bool _playerError = false;

  @override
  void initState() {
    super.initState();
    _currentVideoId = widget.videoId;
    _currentIndex = widget.currentIndex;
    _markedWatched = _isCurrentMaterialWatched();
  }

  @override
  void didChangeDependencies() {
    super.didChangeDependencies();
    _container = ProviderScope.containerOf(context, listen: false);
  }

  bool _isCurrentMaterialWatched() {
    if (widget.materials == null || _currentIndex == null) return false;
    if (_currentIndex! < 0 || _currentIndex! >= widget.materials!.length) {
      return false;
    }
    return widget.materials![_currentIndex!].isWatched == true;
  }

  void _initPlayer(String url) {
    debugPrint('[VideoPlayer] Opening URL: $url');

    final player = Player();
    final controller = VideoController(player);

    _player = player;
    _videoController = controller;

    // Listen to playing state
    _subscriptions.add(player.stream.playing.listen((playing) {
      if (mounted) setState(() => _isPlaying = playing);
    }));

    // Listen to position for progress tracking (90% mark)
    _subscriptions.add(player.stream.position.listen((position) {
      final duration = player.state.duration;
      if (duration.inSeconds > 0) {
        final progress = position.inSeconds / duration.inSeconds;
        if (progress >= 0.9 && !_markedWatched) {
          _markedWatched = true;
          if (mounted) setState(() {});
          ref
              .read(materialServiceProvider)
              .markVideoWatched(_currentVideoId)
              .then((_) {
                if (widget.courseId != null) {
                  ref.invalidate(courseMaterialsProvider(widget.courseId!));
                  ref.invalidate(courseDetailProvider(widget.courseId!));
                }
              })
              .catchError((_) {});
        }
      }
    }));

    // Listen to completed state
    _subscriptions.add(player.stream.completed.listen((completed) {
      if (completed && !_videoFinished && mounted) {
        setState(() => _videoFinished = true);
      }
    }));

    // Listen to errors — ignore non-fatal audio device errors (iOS Simulator)
    _subscriptions.add(player.stream.error.listen((error) {
      debugPrint('[VideoPlayer] Error: $error');
      if (error.contains('audio device') || error.contains('no sound')) return;
      if (mounted) setState(() => _playerError = true);
    }));

    // Open the media — media_kit auto-detects HLS/MP4
    player.open(Media(url)).catchError((e) {
      debugPrint('[VideoPlayer] Open failed: $e');
      if (mounted) setState(() => _playerError = true);
    });

    if (mounted) setState(() {});
  }

  void _retryPlayer() {
    _disposePlayer();
    setState(() {
      _playerInitialized = false;
      _playerError = false;
    });
  }

  void _disposePlayer() {
    for (final sub in _subscriptions) {
      sub.cancel();
    }
    _subscriptions.clear();
    _player?.dispose();
    _player = null;
    _videoController = null;
  }

  void _skip(int seconds) {
    final player = _player;
    if (player == null) return;
    final newPos = player.state.position + Duration(seconds: seconds);
    final duration = player.state.duration;
    player.seek(newPos < Duration.zero
        ? Duration.zero
        : newPos > duration
            ? duration
            : newPos);
  }

  int? _resolveCurrentIndex() {
    if (widget.materials == null) return null;
    if (_currentIndex != null &&
        _currentIndex! >= 0 &&
        _currentIndex! < widget.materials!.length) {
      return _currentIndex;
    }
    final idx =
        widget.materials!.indexWhere((m) => m.video?.id == _currentVideoId);
    return idx == -1 ? null : idx;
  }

  MaterialModel? _getNextMaterial() {
    final currentIdx = _resolveCurrentIndex();
    if (currentIdx == null || widget.materials == null) return null;
    if (currentIdx >= widget.materials!.length - 1) return null;

    for (int i = currentIdx + 1; i < widget.materials!.length; i++) {
      final next = widget.materials![i];
      if (next.isLocked == true) continue;
      if (next.video == null) continue;
      return next;
    }
    return null;
  }

  int? _getNextIndex() {
    final currentIdx = _resolveCurrentIndex();
    if (currentIdx == null || widget.materials == null) return null;
    if (currentIdx >= widget.materials!.length - 1) return null;

    for (int i = currentIdx + 1; i < widget.materials!.length; i++) {
      final next = widget.materials![i];
      if (next.isLocked == true) continue;
      if (next.video == null) continue;
      return i;
    }
    return null;
  }

  void _markComplete() {
    if (_markedWatched) return;
    setState(() => _markedWatched = true);
    ref
        .read(materialServiceProvider)
        .markVideoWatched(_currentVideoId)
        .then((_) {
          if (widget.courseId != null) {
            ref.invalidate(courseMaterialsProvider(widget.courseId!));
            ref.invalidate(courseDetailProvider(widget.courseId!));
          }
        })
        .catchError((_) {});
  }

  void _switchToNext(MaterialModel next) {
    final nextIdx = _getNextIndex();
    _disposePlayer();
    setState(() {
      _currentVideoId = next.video!.id;
      _currentIndex = nextIdx;
      _playerInitialized = false;
      _markedWatched = next.isWatched == true;
      _videoFinished = false;
      _isPlaying = false;
      _playerError = false;
      _selectedTab = 0;
    });
  }

  @override
  void dispose() {
    _disposePlayer();
    // Refresh materials & certificates saat keluar video player
    if (widget.courseId != null && _container != null) {
      final courseId = widget.courseId!;
      final container = _container!;
      WidgetsBinding.instance.addPostFrameCallback((_) {
        container.invalidate(courseMaterialsProvider(courseId));
        container.invalidate(certificatesProvider);
      });
    }
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    final videoAsync = ref.watch(videoDetailProvider(_currentVideoId));

    return Scaffold(
      backgroundColor: Colors.black,
      appBar: AppBar(
        backgroundColor: Colors.black,
        leading: IconButton(
          icon: const Icon(Icons.arrow_back, color: Colors.white),
          onPressed: () {
            if (context.canPop()) {
              context.pop();
            } else {
              context.go('/home');
            }
          },
        ),
        title: videoAsync.when(
          data: (v) => Text(v.name ?? 'Video',
              style: const TextStyle(
                  color: Colors.white, fontFamily: 'Poppins', fontSize: 16)),
          loading: () => const Text('Loading...',
              style: TextStyle(color: Colors.white)),
          error: (_, __) =>
              const Text('Error', style: TextStyle(color: Colors.white)),
        ),
      ),
      body: videoAsync.when(
        data: (video) => _buildVideoPlayer(video),
        loading: () =>
            const Center(child: CircularProgressIndicator(color: _accent)),
        error: (_, __) => const Center(
          child: Text('Gagal memuat video',
              style:
                  TextStyle(color: Colors.white, fontFamily: 'Poppins')),
        ),
      ),
    );
  }

  Widget _buildVideoPlayer(VideoModel video) {
    final videoUrl = video.videoUrl;
    if (videoUrl == null || videoUrl.isEmpty) {
      return const Center(
        child: Text('Video tidak tersedia',
            style: TextStyle(color: Colors.white, fontFamily: 'Poppins')),
      );
    }

    if (!_playerInitialized) {
      _playerInitialized = true;
      WidgetsBinding.instance
          .addPostFrameCallback((_) => _initPlayer(videoUrl));
    }

    final nextMaterial = _getNextMaterial();

    return Column(
      children: [
        // Video player — fixed height, 30% of screen
        SizedBox(
          height: MediaQuery.of(context).size.height * 0.30,
          width: double.infinity,
          child: _playerError
              ? _buildPlayerError(video)
              : _videoController != null
              ? Stack(
                  alignment: Alignment.center,
                  children: [
                    Video(
                      controller: _videoController!,
                      controls: MaterialVideoControls,
                    ),
                    // Finished overlay — tap anywhere to dismiss
                    if (_videoFinished)
                      GestureDetector(
                        onTap: () => setState(() => _videoFinished = false),
                        child: Container(
                          color: Colors.black54,
                          child: Center(
                            child: Column(
                              mainAxisSize: MainAxisSize.min,
                              children: [
                                const Icon(Icons.check_circle,
                                    color: Colors.white, size: 48),
                                const SizedBox(height: 12),
                                const Text('Video Selesai!',
                                    style: TextStyle(
                                        color: Colors.white,
                                        fontSize: 20,
                                        fontWeight: FontWeight.w600,
                                        fontFamily: 'Poppins')),
                                if (nextMaterial != null) ...[
                                  const SizedBox(height: 16),
                                  ElevatedButton.icon(
                                    onPressed: () =>
                                        _switchToNext(nextMaterial),
                                    icon: const Icon(Icons.skip_next),
                                    label: const Text(
                                        'Lanjut ke Video Berikutnya',
                                        style:
                                            TextStyle(fontFamily: 'Poppins')),
                                    style: ElevatedButton.styleFrom(
                                      backgroundColor: _accent,
                                      foregroundColor: Colors.white,
                                      padding: const EdgeInsets.symmetric(
                                          horizontal: 24, vertical: 12),
                                      shape: RoundedRectangleBorder(
                                          borderRadius:
                                              BorderRadius.circular(12)),
                                    ),
                                  ),
                                ],
                                const SizedBox(height: 12),
                                TextButton(
                                  onPressed: () {
                                    _player?.seek(Duration.zero);
                                    _player?.play();
                                    setState(() => _videoFinished = false);
                                  },
                                  child: const Text('Tonton Ulang',
                                      style: TextStyle(
                                          color: Colors.white70,
                                          fontFamily: 'Poppins')),
                                ),
                              ],
                            ),
                          ),
                        ),
                      ),
                  ],
                )
              : const Center(
                  child: CircularProgressIndicator(color: _accent)),
        ),
        // Content area — scrollable
        Expanded(
          child: Container(
            width: double.infinity,
            color: Colors.white,
            child: SingleChildScrollView(
              padding: const EdgeInsets.all(20),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  // Quick controls row: skip back, play/pause, skip forward
                  _buildQuickControls(),
                  const SizedBox(height: 16),
                  _buildVideoInfo(video),
                  const SizedBox(height: 16),
                  // Tombol Selesai — mark watched & lanjut
                  SizedBox(
                    width: double.infinity,
                    child: ElevatedButton.icon(
                      onPressed: _markedWatched ? null : _markComplete,
                      icon: Icon(
                        _markedWatched
                            ? Icons.check_circle
                            : Icons.check_circle_outline,
                      ),
                      label: Text(
                        _markedWatched
                            ? 'Sudah Ditandai Selesai'
                            : 'Tandai Selesai',
                        style: const TextStyle(fontFamily: 'Poppins'),
                      ),
                      style: ElevatedButton.styleFrom(
                        backgroundColor: _markedWatched
                            ? const Color(0xFF10B981)
                            : _accent,
                        foregroundColor: Colors.white,
                        disabledBackgroundColor: const Color(0xFF10B981),
                        disabledForegroundColor: Colors.white,
                        padding: const EdgeInsets.symmetric(vertical: 14),
                        shape: RoundedRectangleBorder(
                            borderRadius: BorderRadius.circular(12)),
                      ),
                    ),
                  ),
                  if (nextMaterial != null) ...[
                    const SizedBox(height: 10),
                    SizedBox(
                      width: double.infinity,
                      child: OutlinedButton.icon(
                        onPressed: () => _switchToNext(nextMaterial),
                        icon: const Icon(Icons.skip_next, color: _accent),
                        label: Text(
                          'Lanjut: ${nextMaterial.name}',
                          style: const TextStyle(
                              color: _accent, fontFamily: 'Poppins'),
                          overflow: TextOverflow.ellipsis,
                        ),
                        style: OutlinedButton.styleFrom(
                          side: const BorderSide(color: _accent),
                          padding: const EdgeInsets.symmetric(
                              horizontal: 16, vertical: 12),
                          shape: RoundedRectangleBorder(
                              borderRadius: BorderRadius.circular(12)),
                        ),
                      ),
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

  Widget _buildPlayerError(VideoModel video) {
    return Container(
      color: Colors.black,
      child: Center(
        child: Padding(
          padding: const EdgeInsets.symmetric(horizontal: 24),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              const Icon(Icons.error_outline, color: Colors.white70, size: 48),
              const SizedBox(height: 12),
              const Text(
                'Gagal memutar video',
                style: TextStyle(
                    color: Colors.white,
                    fontSize: 16,
                    fontWeight: FontWeight.w600,
                    fontFamily: 'Poppins'),
              ),
              const SizedBox(height: 8),
              const Text(
                'Periksa koneksi internet Anda dan coba lagi.',
                style: TextStyle(
                    color: Colors.white70, fontSize: 13, fontFamily: 'Poppins'),
                textAlign: TextAlign.center,
              ),
              const SizedBox(height: 20),
              ElevatedButton.icon(
                onPressed: _retryPlayer,
                icon: const Icon(Icons.refresh),
                label: const Text('Coba Lagi',
                    style: TextStyle(fontFamily: 'Poppins')),
                style: ElevatedButton.styleFrom(
                  backgroundColor: _accent,
                  foregroundColor: Colors.white,
                  padding:
                      const EdgeInsets.symmetric(horizontal: 24, vertical: 12),
                  shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(12)),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildQuickControls() {
    return Container(
      padding: const EdgeInsets.symmetric(vertical: 8),
      decoration: BoxDecoration(
        color: Colors.grey.shade50,
        borderRadius: BorderRadius.circular(12),
      ),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceEvenly,
        children: [
          _buildControlButton(
            icon: Icons.replay_10,
            label: '-10s',
            onTap: () => _skip(-10),
          ),
          _buildControlButton(
            icon: _isPlaying
                ? Icons.pause_circle_filled
                : Icons.play_circle_filled,
            label: _isPlaying ? 'Pause' : 'Play',
            onTap: () {
              if (_player == null) return;
              _isPlaying ? _player!.pause() : _player!.play();
            },
            isPrimary: true,
          ),
          _buildControlButton(
            icon: Icons.forward_10,
            label: '+10s',
            onTap: () => _skip(10),
          ),
        ],
      ),
    );
  }

  Widget _buildControlButton({
    required IconData icon,
    required String label,
    required VoidCallback onTap,
    bool isPrimary = false,
  }) {
    return InkWell(
      onTap: onTap,
      borderRadius: BorderRadius.circular(12),
      child: Padding(
        padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            Icon(
              icon,
              color: isPrimary ? _accent : _darkText,
              size: isPrimary ? 40 : 28,
            ),
            const SizedBox(height: 4),
            Text(
              label,
              style: TextStyle(
                fontSize: 11,
                color: isPrimary ? _accent : _greyText,
                fontFamily: 'Poppins',
                fontWeight: isPrimary ? FontWeight.w600 : FontWeight.w400,
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildVideoInfo(VideoModel video) {
    final hasTools = video.tools != null && video.tools!.isNotEmpty;
    final hasTM = video.teachingMaterials != null &&
        video.teachingMaterials!.isNotEmpty;
    final showTabs = hasTools || hasTM;

    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(video.name ?? '',
            style: const TextStyle(
                fontSize: 18,
                fontWeight: FontWeight.w600,
                color: _darkText,
                fontFamily: 'Poppins')),
        if (video.description != null) ...[
          const SizedBox(height: 8),
          Text(video.description!,
              style: const TextStyle(
                  fontSize: 14,
                  color: _greyText,
                  height: 1.6,
                  fontFamily: 'Poppins')),
        ],
        if (showTabs) ...[
          const SizedBox(height: 16),
          Row(
            children: [
              _buildTabChip('Tools', 0, hasTools),
              const SizedBox(width: 8),
              _buildTabChip('Bahan Ajar', 1, hasTM),
            ],
          ),
          const SizedBox(height: 12),
          if (_selectedTab == 0 && hasTools)
            Wrap(
              spacing: 8,
              runSpacing: 8,
              children: video.tools!
                  .map((tool) => Chip(
                        label: Text(tool.name,
                            style: const TextStyle(
                                fontSize: 13, fontFamily: 'Poppins')),
                        backgroundColor: _accent.withValues(alpha: 0.1),
                        labelStyle: const TextStyle(color: _accent),
                        side: BorderSide.none,
                      ))
                  .toList(),
            ),
          if (_selectedTab == 1 && hasTM)
            ...video.teachingMaterials!
                .map((tm) => _buildTeachingMaterialItem(tm)),
        ],
      ],
    );
  }

  Widget _buildTabChip(String label, int index, bool hasContent) {
    final isSelected = _selectedTab == index;
    return GestureDetector(
      onTap: hasContent ? () => setState(() => _selectedTab = index) : null,
      child: Container(
        padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
        decoration: BoxDecoration(
          color: isSelected ? _accent : Colors.grey.shade100,
          borderRadius: BorderRadius.circular(20),
        ),
        child: Text(
          label,
          style: TextStyle(
            fontSize: 13,
            fontWeight: FontWeight.w600,
            color: isSelected ? Colors.white : _greyText,
            fontFamily: 'Poppins',
          ),
        ),
      ),
    );
  }

  Widget _buildTeachingMaterialItem(TeachingMaterialModel tm) {
    return InkWell(
      onTap: () async {
        final link = tm.downloadUrl;
        if (link != null) {
          final uri = Uri.parse(link);
          if (await canLaunchUrl(uri)) {
            await launchUrl(uri, mode: LaunchMode.externalApplication);
          }
        }
      },
      child: Padding(
        padding: const EdgeInsets.symmetric(vertical: 6),
        child: Row(
          children: [
            Container(
              padding: const EdgeInsets.all(8),
              decoration: BoxDecoration(
                color: _accent.withValues(alpha: 0.1),
                borderRadius: BorderRadius.circular(8),
              ),
              child: Icon(
                tm.type == 'link' ? Icons.link : Icons.file_present,
                color: _accent,
                size: 20,
              ),
            ),
            const SizedBox(width: 12),
            Expanded(
              child: Text(
                tm.name,
                style: const TextStyle(
                  fontSize: 14,
                  color: _darkText,
                  fontFamily: 'Poppins',
                ),
              ),
            ),
            Icon(Icons.open_in_new, size: 16, color: _greyText),
          ],
        ),
      ),
    );
  }
}
