import 'package:cached_network_image/cached_network_image.dart';
import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import 'package:image_picker/image_picker.dart';
import 'package:intl/intl.dart';
import '../../../../core/utils/snackbar_utils.dart';
import '../../../auth/presentation/providers/auth_provider.dart';
import '../../data/services/profile_service.dart';

class ProfileEditView extends ConsumerStatefulWidget {
  const ProfileEditView({super.key});

  @override
  ConsumerState<ProfileEditView> createState() => _ProfileEditViewState();
}

class _ProfileEditViewState extends ConsumerState<ProfileEditView> {
  final _nameController = TextEditingController();
  final _phoneController = TextEditingController();
  final _addressController = TextEditingController();
  final _occupationController = TextEditingController();
  DateTime? _birthDate;
  bool _isLoading = false;
  bool _isUploadingPhoto = false;

  static const _accent = Color(0xFF00BECF);
  static const _darkText = Color(0xFF1F2937);

  @override
  void initState() {
    super.initState();
    final user = ref.read(authProvider).user;
    if (user != null) {
      _nameController.text = user.name;
      _phoneController.text = user.numberPhone ?? '';
      _addressController.text = user.address ?? '';
      _occupationController.text = user.occupation ?? '';
      if (user.birthDate != null) {
        try {
          _birthDate = DateTime.parse(user.birthDate!);
        } catch (_) {}
      }
    }
  }

  @override
  void dispose() {
    _nameController.dispose();
    _phoneController.dispose();
    _addressController.dispose();
    _occupationController.dispose();
    super.dispose();
  }

  Future<void> _handlePickPhoto() async {
    final picker = ImagePicker();
    final picked = await picker.pickImage(source: ImageSource.gallery, maxWidth: 512, maxHeight: 512, imageQuality: 80);
    if (picked == null) return;

    setState(() => _isUploadingPhoto = true);
    try {
      final service = ref.read(profileServiceProvider);
      final updatedUser = await service.updatePhoto(picked.path);
      await ref.read(authProvider.notifier).updateUser(updatedUser);
      if (mounted) {
        SnackbarUtils.showSuccess(context, 'Foto profil berhasil diperbarui');
      }
    } catch (e) {
      if (mounted) {
        SnackbarUtils.showError(context, 'Gagal upload foto');
      }
    } finally {
      if (mounted) setState(() => _isUploadingPhoto = false);
    }
  }

  Future<void> _handleSave() async {
    if (_nameController.text.trim().isEmpty) {
      SnackbarUtils.showWarning(context, 'Nama tidak boleh kosong');
      return;
    }

    setState(() => _isLoading = true);

    try {
      final service = ref.read(profileServiceProvider);
      final updatedUser = await service.updateProfile(
        name: _nameController.text.trim(),
        numberPhone: _phoneController.text.trim().isNotEmpty ? _phoneController.text.trim() : null,
        address: _addressController.text.trim().isNotEmpty ? _addressController.text.trim() : null,
        occupation: _occupationController.text.trim().isNotEmpty ? _occupationController.text.trim() : null,
        birthDate: _birthDate != null ? DateFormat('yyyy-MM-dd').format(_birthDate!) : null,
      );

      await ref.read(authProvider.notifier).updateUser(updatedUser);

      if (mounted) {
        SnackbarUtils.showSuccess(context, 'Profil berhasil diperbarui');
        context.pop();
      }
    } catch (e) {
      if (mounted) {
        SnackbarUtils.showError(context, 'Gagal memperbarui profil');
      }
    } finally {
      if (mounted) setState(() => _isLoading = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.white,
      appBar: AppBar(
        backgroundColor: Colors.white,
        elevation: 0,
        leading: IconButton(icon: const Icon(Icons.arrow_back, color: _darkText), onPressed: () => context.pop()),
        title: const Text('Edit Profil', style: TextStyle(color: _darkText, fontWeight: FontWeight.w600, fontFamily: 'Poppins', fontSize: 18)),
        centerTitle: true,
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(20),
        child: Column(
          children: [
            // Avatar with photo upload
            _buildAvatarSection(),
            const SizedBox(height: 24),
            _buildField('Nama', _nameController),
            const SizedBox(height: 16),
            _buildField('No. Telepon', _phoneController, keyboardType: TextInputType.phone),
            const SizedBox(height: 16),
            _buildField('Alamat', _addressController, maxLines: 3),
            const SizedBox(height: 16),
            _buildField('Pekerjaan', _occupationController),
            const SizedBox(height: 16),
            _buildDateField(),
            const SizedBox(height: 32),

            SizedBox(
              width: double.infinity,
              height: 50,
              child: ElevatedButton(
                onPressed: _isLoading ? null : _handleSave,
                style: ElevatedButton.styleFrom(
                  backgroundColor: _accent,
                  foregroundColor: Colors.white,
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
                  elevation: 0,
                ),
                child: _isLoading
                    ? const SizedBox(width: 24, height: 24, child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2))
                    : const Text('Simpan', style: TextStyle(fontSize: 16, fontWeight: FontWeight.w600, fontFamily: 'Poppins')),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildAvatarSection() {
    final user = ref.watch(authProvider).user;
    final photoUrl = user?.photoUrl;

    return Column(
      children: [
        Stack(
          children: [
            CircleAvatar(
              radius: 48,
              backgroundColor: _accent.withValues(alpha: 0.15),
              backgroundImage: photoUrl != null ? CachedNetworkImageProvider(photoUrl) : null,
              child: photoUrl == null
                  ? Text(
                      (user?.name ?? 'U')[0].toUpperCase(),
                      style: const TextStyle(fontSize: 36, fontWeight: FontWeight.w700, color: _accent),
                    )
                  : null,
            ),
            Positioned(
              bottom: 0,
              right: 0,
              child: GestureDetector(
                onTap: _isUploadingPhoto ? null : _handlePickPhoto,
                child: Container(
                  padding: const EdgeInsets.all(6),
                  decoration: BoxDecoration(
                    color: _accent,
                    shape: BoxShape.circle,
                    border: Border.all(color: Colors.white, width: 2),
                  ),
                  child: _isUploadingPhoto
                      ? const SizedBox(width: 16, height: 16, child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2))
                      : const Icon(Icons.camera_alt, color: Colors.white, size: 16),
                ),
              ),
            ),
          ],
        ),
        const SizedBox(height: 8),
        GestureDetector(
          onTap: _isUploadingPhoto ? null : _handlePickPhoto,
          child: Text(
            'Ubah Foto',
            style: TextStyle(fontSize: 14, fontWeight: FontWeight.w500, color: _accent, fontFamily: 'Poppins'),
          ),
        ),
      ],
    );
  }

  Widget _buildDateField() {
    final displayText = _birthDate != null
        ? DateFormat('d MMMM yyyy', 'id_ID').format(_birthDate!)
        : '';

    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        const Text('Tanggal Lahir', style: TextStyle(fontSize: 14, fontWeight: FontWeight.w500, color: _darkText, fontFamily: 'Poppins')),
        const SizedBox(height: 6),
        GestureDetector(
          onTap: () async {
            final picked = await showDatePicker(
              context: context,
              initialDate: _birthDate ?? DateTime(2000),
              firstDate: DateTime(1940),
              lastDate: DateTime.now(),
              locale: const Locale('id', 'ID'),
            );
            if (picked != null) {
              setState(() => _birthDate = picked);
            }
          },
          child: Container(
            width: double.infinity,
            padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 14),
            decoration: BoxDecoration(
              border: Border.all(color: const Color(0xFFE5E7EB)),
              borderRadius: BorderRadius.circular(12),
            ),
            child: Row(
              children: [
                Expanded(
                  child: Text(
                    displayText.isNotEmpty ? displayText : 'Pilih tanggal lahir',
                    style: TextStyle(
                      fontFamily: 'Poppins',
                      fontSize: 14,
                      color: displayText.isNotEmpty ? _darkText : const Color(0xFF9CA3AF),
                    ),
                  ),
                ),
                const Icon(Icons.calendar_today, size: 18, color: Color(0xFF9CA3AF)),
              ],
            ),
          ),
        ),
      ],
    );
  }

  Widget _buildField(String label, TextEditingController controller, {TextInputType? keyboardType, int maxLines = 1}) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(label, style: const TextStyle(fontSize: 14, fontWeight: FontWeight.w500, color: _darkText, fontFamily: 'Poppins')),
        const SizedBox(height: 6),
        TextField(
          controller: controller,
          keyboardType: keyboardType,
          maxLines: maxLines,
          decoration: InputDecoration(
            border: OutlineInputBorder(borderRadius: BorderRadius.circular(12), borderSide: const BorderSide(color: Color(0xFFE5E7EB))),
            enabledBorder: OutlineInputBorder(borderRadius: BorderRadius.circular(12), borderSide: const BorderSide(color: Color(0xFFE5E7EB))),
            focusedBorder: OutlineInputBorder(borderRadius: BorderRadius.circular(12), borderSide: const BorderSide(color: _accent)),
            contentPadding: const EdgeInsets.symmetric(horizontal: 14, vertical: 14),
          ),
          style: const TextStyle(fontFamily: 'Poppins', fontSize: 14),
        ),
      ],
    );
  }
}
