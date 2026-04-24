@extends('admin.layouts.app')
@section('title', isset($course) ? 'Edit Course' : 'Tambah Course')

@push('styles')
<style>
    .step-indicator { display: flex; gap: 0; margin-bottom: 1.5rem; }
    .step-item { flex: 1; text-align: center; padding: 12px 8px; background: #e9ecef; color: #6c757d; font-weight: 600; font-size: 14px; cursor: pointer; transition: all .2s; position: relative; }
    .step-item:first-child { border-radius: 8px 0 0 8px; }
    .step-item:last-child { border-radius: 0 8px 8px 0; }
    .step-item.active { background: var(--primary); color: #fff; }
    .step-item .step-num { display: inline-flex; width: 24px; height: 24px; border-radius: 50%; background: rgba(255,255,255,.3); align-items: center; justify-content: center; margin-right: 6px; font-size: 12px; }
    .step-item.active .step-num { background: rgba(255,255,255,.3); }
    .step-item:not(.active) .step-num { background: #ced4da; color: #fff; }
    .step-section { display: none; }
    .step-section.active { display: block; }

    .material-card { border: 1px solid #dee2e6; border-radius: 8px; margin-bottom: 16px; overflow: hidden; background: #fff; }
    .material-card.deleted { opacity: 0.4; pointer-events: none; }
    .material-header { background: #f8f9fa; padding: 12px 16px; cursor: pointer; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #dee2e6; user-select: none; }
    .material-header:hover { background: #e9ecef; }
    .material-header .mat-title { font-weight: 600; font-size: 14px; display: flex; align-items: center; gap: 8px; }
    .material-header .mat-title .badge { font-size: 11px; }
    .material-header .mat-actions { display: flex; gap: 6px; }
    .material-body { padding: 16px; display: none; }
    .material-body.show { display: block; }

    .sub-section { border: 1px solid #e9ecef; border-radius: 6px; padding: 12px; margin-top: 12px; background: #fafbfc; }
    .sub-section-title { font-weight: 600; font-size: 13px; margin-bottom: 10px; display: flex; align-items: center; gap: 6px; }

    .tm-row { background: #fff; border: 1px solid #e9ecef; border-radius: 4px; padding: 8px 10px; margin-bottom: 8px; }

    .drag-handle { cursor: grab; color: #aaa; font-size: 16px; }
    .drag-handle:active { cursor: grabbing; }

    .btn-step { min-width: 120px; }
</style>
@endpush

@section('content')
<div class="row page-titles mx-0">
    <div class="col-sm-6 p-md-0">
        <div class="welcome-text">
            <h4>{{ isset($course) ? 'Edit Course' : 'Tambah Course Baru' }}</h4>
        </div>
    </div>
    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
        <a href="{{ route('admin.courses.index') }}" class="btn btn-dark btn-sm"><i class="fa fa-arrow-left"></i> Kembali</a>
    </div>
</div>

<!-- Step Indicator -->
<div class="step-indicator">
    <div class="step-item active" onclick="goToStep(1)">
        <span class="step-num">1</span> Informasi Umum
    </div>
    <div class="step-item" onclick="goToStep(2)">
        <span class="step-num">2</span> Materi & Video
    </div>
</div>

<form action="{{ isset($course) ? route('admin.courses.update', $course->id) : route('admin.courses.store') }}" method="POST" enctype="multipart/form-data" id="courseForm">
    @csrf
    @if(isset($course)) @method('PUT') @endif

    <!-- Hidden field for deleted material IDs -->
    <div id="delete-materials-container"></div>

    <!-- ==================== STEP 1: INFO UMUM ==================== -->
    <div class="step-section active" id="step-1">
        <div class="row">
            <div class="col-xl-8">
                <div class="card">
                    <div class="card-header"><h4 class="card-title">Informasi Course</h4></div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" value="{{ old('title', $course->title ?? '') }}" required class="form-control" placeholder="Judul course">
                        </div>

                        <div class="form-group">
                            <label>Deskripsi</label>
                            <textarea name="desc" rows="4" class="form-control" placeholder="Deskripsi course...">{{ old('desc', $course->desc ?? '') }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Kategori <span class="text-danger">*</span></label>
                                    <select name="type_courses_id" required class="form-control">
                                        <option value="">-- Pilih Kategori --</option>
                                        @foreach($types as $type)
                                            <option value="{{ $type->id }}" {{ old('type_courses_id', $course->type_courses_id ?? '') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Instructor</label>
                                    <select name="instructor_ids[]" class="form-control" multiple>
                                        @php $selectedIds = old('instructor_ids', isset($course) ? $course->instructors->pluck('id')->toArray() : []); @endphp
                                        @foreach($instructors as $instructor)
                                            <option value="{{ $instructor->id }}" {{ in_array($instructor->id, $selectedIds) ? 'selected' : '' }}>{{ $instructor->name }}</option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted">Tahan Ctrl/Cmd untuk memilih beberapa instructor</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Harga <span class="text-danger">*</span></label>
                                    <input type="text" inputmode="numeric" name="price" value="{{ old('price', $course->price ?? 0) }}" required data-rupiah class="form-control">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Harga Diskon</label>
                                    <input type="text" inputmode="numeric" name="discount_price" value="{{ old('discount_price', $course->discount_price ?? '') }}" placeholder="Kosongkan jika tidak ada" data-rupiah class="form-control">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Level</label>
                                    <select name="level" class="form-control">
                                        <option value="">-- Pilih Level --</option>
                                        <option value="beginner" {{ old('level', $course->level ?? '') == 'beginner' ? 'selected' : '' }}>Pemula</option>
                                        <option value="intermediate" {{ old('level', $course->level ?? '') == 'intermediate' ? 'selected' : '' }}>Menengah</option>
                                        <option value="advanced" {{ old('level', $course->level ?? '') == 'advanced' ? 'selected' : '' }}>Mahir</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Status <span class="text-danger">*</span></label>
                                    <select name="status" required class="form-control">
                                        <option value="draft" {{ old('status', $course->status ?? 'draft') == 'draft' ? 'selected' : '' }}>Draft</option>
                                        <option value="published" {{ old('status', $course->status ?? '') == 'published' ? 'selected' : '' }}>Published</option>
                                    </select>
                                    <small class="form-text text-muted">Hanya "Published" yang tampil di mobile</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Tanggal Publish</label>
                                    <input type="date" name="date_publish" value="{{ old('date_publish', isset($course) && $course->date_publish ? $course->date_publish->format('Y-m-d') : '') }}" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Thumbnail</label>
                                    @if(isset($course) && $course->getRawOriginal('thumbnail'))
                                        <div class="mb-2">
                                            <img src="{{ $course->thumbnail }}" alt="" class="img-thumbnail" style="height:60px;">
                                        </div>
                                    @endif
                                    <div class="custom-file">
                                        <input type="file" name="thumbnail" accept="image/*" class="custom-file-input" id="thumbnailInput">
                                        <label class="custom-file-label" for="thumbnailInput">Pilih file...</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 d-flex align-items-center pt-4">
                                <div class="form-check">
                                    <input type="hidden" name="certificate" value="0">
                                    <input class="form-check-input" type="checkbox" name="certificate" value="1"
                                        {{ old('certificate', $course->certificate ?? false) ? 'checked' : '' }}>
                                    <label class="form-check-label">Ada Sertifikat</label>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Rata-rata Lulus Quiz (%)</label>
                                    <input type="number" name="passing_score" value="{{ old('passing_score', $course->passing_score ?? 70) }}" min="0" max="100" class="form-control">
                                    <small class="form-text text-muted">Persentase minimum untuk lulus quiz (0-100)</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end mb-4" style="max-width:900px;">
            <button type="button" class="btn btn-primary btn-step" onclick="goToStep(2)">Lanjut ke Materi <i class="fa fa-arrow-right ml-1"></i></button>
        </div>
    </div>

    <!-- ==================== STEP 2: MATERI & VIDEO ==================== -->
    <div class="step-section" id="step-2">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0"><i class="fa fa-list-ol"></i> Daftar Materi</h4>
                        <div>
                            <button type="button" class="btn btn-outline-primary btn-sm mr-1" onclick="toggleAllMaterials()"><i class="fa fa-expand"></i> Buka/Tutup Semua</button>
                            <button type="button" class="btn btn-primary btn-sm" onclick="addNewMaterial()"><i class="fa fa-plus"></i> Tambah Materi</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="materials-container">
                            <!-- Existing materials (edit mode) will be rendered here by JS -->
                            <!-- New materials will be appended here -->
                        </div>

                        <div id="no-materials" class="text-center text-muted py-4" style="{{ (isset($course) && $course->materials->count() > 0) ? 'display:none' : '' }}">
                            <i class="fa fa-inbox fa-2x mb-2 d-block"></i>
                            Belum ada materi. Klik <strong>"Tambah Materi"</strong> untuk mulai menambahkan.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end mb-4">
            <button type="button" class="btn btn-light btn-step mr-2" onclick="goToStep(1)"><i class="fa fa-arrow-left mr-1"></i> Kembali ke Info</button>
            <a href="{{ route('admin.courses.index') }}" class="btn btn-light btn-lg mr-2">Batal</a>
            <button type="submit" id="submitBtn" class="btn btn-primary btn-lg">
                <i class="fa fa-check mr-1"></i> {{ isset($course) ? 'Perbarui Course' : 'Simpan Course' }}
            </button>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
// ===== Step Navigation =====
function goToStep(n) {
    document.querySelectorAll('.step-section').forEach(function(el) { el.classList.remove('active'); });
    document.querySelectorAll('.step-item').forEach(function(el) { el.classList.remove('active'); });
    document.getElementById('step-' + n).classList.add('active');
    document.querySelectorAll('.step-item')[n - 1].classList.add('active');
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// ===== Data =====
var allTools = {!! json_encode($tools ?? []) !!};
var materialCounter = 0;
var allExpanded = false;

// ===== Existing Materials (edit mode) =====
@if(isset($course) && $course->materials->count() > 0)
var existingMaterials = {!! json_encode($course->materials->map(function($m) {
    return [
        'id' => $m->id,
        'name' => $m->name,
        'type' => $m->type ?? 'video',
        'section' => $m->section,
        'order' => $m->order,
        'video' => $m->video ? [
            'id' => $m->video->id,
            'name' => $m->video->name,
            'duration' => $m->video->duration,
            'desc' => $m->video->desc,
            'link' => $m->video->link,
            'tools' => $m->video->tools->pluck('id')->toArray(),
            'teaching_materials' => $m->video->teachingMaterials->map(function($tm) {
                return [
                    'id' => $tm->id,
                    'name' => $tm->name,
                    'type' => $tm->type,
                    'url' => $tm->url,
                    'has_file' => (bool) $tm->getRawOriginal('file'),
                ];
            })->toArray(),
        ] : null,
        'quiz' => $m->quiz ? [
            'id' => $m->quiz->id,
            'title' => $m->quiz->title,
            'description' => $m->quiz->description,
            'time_limit_minutes' => $m->quiz->time_limit_minutes,
            'questions' => $m->quiz->questions->map(function($q) {
                return [
                    'id' => $q->id,
                    'question' => $q->question,
                    'options' => $q->options->map(function($o) {
                        return [
                            'id' => $o->id,
                            'label' => $o->label,
                            'text' => $o->text,
                            'is_correct' => $o->is_correct,
                        ];
                    })->toArray(),
                ];
            })->toArray(),
        ] : null,
    ];
})->toArray()) !!};

document.addEventListener('DOMContentLoaded', function() {
    existingMaterials.forEach(function(mat) {
        renderExistingMaterial(mat);
    });
});
@else
document.addEventListener('DOMContentLoaded', function() {});
@endif

// ===== Render Existing Material =====
function renderExistingMaterial(mat) {
    document.getElementById('no-materials').style.display = 'none';
    var container = document.getElementById('materials-container');
    var prefix = 'existing_materials[' + mat.id + ']';
    var uid = 'existing-' + mat.id;
    var matType = mat.type || 'video';

    var typeInfo = '';
    if (matType === 'quiz') {
        typeInfo = '<span class="badge badge-primary"><i class="fa fa-question-circle"></i> Quiz</span>';
        if (mat.quiz && mat.quiz.questions) {
            typeInfo += ' <span class="badge badge-info">' + mat.quiz.questions.length + ' soal</span>';
        }
    } else {
        if (mat.video) {
            typeInfo = '<span class="badge badge-success"><i class="fa fa-play-circle"></i> ' + escHtml(mat.video.name) + '</span>';
            if (mat.video.teaching_materials.length > 0) {
                typeInfo += ' <span class="badge badge-info">' + mat.video.teaching_materials.length + ' bahan ajar</span>';
            }
        }
    }

    var toolsChecked = mat.video ? mat.video.tools : [];
    var toolsHtml = buildToolsCheckboxes(prefix, toolsChecked);

    var tmHtml = '';
    if (mat.video && mat.video.teaching_materials.length > 0) {
        mat.video.teaching_materials.forEach(function(tm, tmIdx) {
            tmHtml += buildExistingTmRow(mat.id, tm, tmIdx);
        });
    }

    // Build quiz questions HTML for existing quiz
    var quizQuestionsHtml = '';
    if (matType === 'quiz' && mat.quiz && mat.quiz.questions) {
        mat.quiz.questions.forEach(function(q, qIdx) {
            quizQuestionsHtml += buildExistingQuestionRow(mat.id, q, qIdx);
        });
    }

    var videoSectionHtml = '';
    if (matType === 'video') {
        videoSectionHtml =
            '<div class="sub-section">' +
                '<div class="sub-section-title"><i class="fa fa-play-circle text-primary"></i> Video</div>' +
                (mat.video ? (
                    '<input type="hidden" name="' + prefix + '[video_id]" value="' + mat.video.id + '">' +
                    '<div class="row">' +
                        '<div class="col-md-4"><div class="form-group">' +
                            '<label>Nama Video</label>' +
                            '<input type="text" name="' + prefix + '[video_name]" value="' + escAttr(mat.video.name) + '" class="form-control">' +
                        '</div></div>' +
                        '<div class="col-md-4"><div class="form-group">' +
                            '<label>YouTube URL</label>' +
                            '<input type="url" name="' + prefix + '[video_link]" value="' + escAttr(mat.video.link || '') + '" placeholder="https://www.youtube.com/watch?v=..." class="form-control">' +
                        '</div></div>' +
                        '<div class="col-md-4"><div class="form-group">' +
                            '<label>Durasi (menit)</label>' +
                            '<input type="number" name="' + prefix + '[video_duration]" value="' + (mat.video.duration || '') + '" min="0" class="form-control">' +
                        '</div></div>' +
                    '</div>' +
                    '<div class="form-group">' +
                        '<label>Deskripsi Video</label>' +
                        '<textarea name="' + prefix + '[video_desc]" rows="2" class="form-control">' + escHtml(mat.video.desc || '') + '</textarea>' +
                    '</div>'
                ) : (
                    '<div class="row">' +
                        '<div class="col-md-4"><div class="form-group">' +
                            '<label>Nama Video</label>' +
                            '<input type="text" name="' + prefix + '[video_name]" class="form-control" placeholder="Nama video">' +
                        '</div></div>' +
                        '<div class="col-md-4"><div class="form-group">' +
                            '<label>YouTube URL</label>' +
                            '<input type="url" name="' + prefix + '[video_link]" placeholder="https://www.youtube.com/watch?v=..." class="form-control">' +
                        '</div></div>' +
                        '<div class="col-md-4"><div class="form-group">' +
                            '<label>Durasi (menit)</label>' +
                            '<input type="number" name="' + prefix + '[video_duration]" min="0" class="form-control">' +
                        '</div></div>' +
                    '</div>' +
                    '<div class="form-group">' +
                        '<label>Deskripsi Video</label>' +
                        '<textarea name="' + prefix + '[video_desc]" rows="2" class="form-control"></textarea>' +
                    '</div>'
                )) +
                '<div class="form-group mb-0">' +
                    '<label>Tools yang Digunakan</label>' +
                    '<div class="row border rounded p-2 mx-0" style="max-height:120px;overflow-y:auto;">' +
                        toolsHtml +
                    '</div>' +
                '</div>' +
            '</div>' +
            '<div class="sub-section">' +
                '<div class="d-flex justify-content-between align-items-center mb-2">' +
                    '<div class="sub-section-title mb-0"><i class="fa fa-file-text text-info"></i> Bahan Ajar</div>' +
                    '<button type="button" class="btn btn-info btn-xs" onclick="addTmToExisting(' + mat.id + ')"><i class="fa fa-plus"></i> Tambah</button>' +
                '</div>' +
                '<div id="tm-container-existing-' + mat.id + '">' + tmHtml + '</div>' +
                '<div id="tm-empty-existing-' + mat.id + '" class="text-center text-muted py-2" style="' + (tmHtml ? 'display:none' : '') + '">' +
                    '<small>Belum ada bahan ajar.</small>' +
                '</div>' +
            '</div>';
    }

    var quizSectionHtml = '';
    if (matType === 'quiz') {
        quizSectionHtml =
            '<div class="sub-section">' +
                '<div class="sub-section-title"><i class="fa fa-question-circle text-primary"></i> Quiz</div>' +
                '<div class="row">' +
                    '<div class="col-md-4"><div class="form-group">' +
                        '<label>Judul Quiz</label>' +
                        '<input type="text" name="' + prefix + '[quiz_title]" value="' + escAttr(mat.quiz ? mat.quiz.title : '') + '" class="form-control">' +
                    '</div></div>' +
                    '<div class="col-md-4"><div class="form-group">' +
                        '<label>Deskripsi Quiz</label>' +
                        '<input type="text" name="' + prefix + '[quiz_description]" value="' + escAttr(mat.quiz ? (mat.quiz.description || '') : '') + '" class="form-control">' +
                    '</div></div>' +
                    '<div class="col-md-4"><div class="form-group">' +
                        '<label>Batas Waktu (menit)</label>' +
                        '<input type="number" name="' + prefix + '[quiz_time_limit]" value="' + (mat.quiz && mat.quiz.time_limit_minutes ? mat.quiz.time_limit_minutes : '') + '" min="1" class="form-control" placeholder="Kosongkan = tanpa batas">' +
                    '</div></div>' +
                '</div>' +
                '<div class="d-flex justify-content-between align-items-center mb-2">' +
                    '<strong><i class="fa fa-list-ol"></i> Pertanyaan</strong>' +
                    '<button type="button" class="btn btn-primary btn-xs" onclick="addQuestionToExisting(' + mat.id + ')"><i class="fa fa-plus"></i> Tambah Pertanyaan</button>' +
                '</div>' +
                '<div id="questions-container-existing-' + mat.id + '">' + quizQuestionsHtml + '</div>' +
                '<div id="questions-empty-existing-' + mat.id + '" class="text-center text-muted py-2" style="' + (quizQuestionsHtml ? 'display:none' : '') + '">' +
                    '<small>Belum ada pertanyaan.</small>' +
                '</div>' +
            '</div>';
    }

    var html = '<div class="material-card" id="' + uid + '" data-material-id="' + mat.id + '">' +
        '<div class="material-header" onclick="toggleMaterialBody(\'' + uid + '\')">' +
            '<div class="mat-title">' +
                '<i class="fa fa-bars drag-handle"></i>' +
                '<span class="mat-label">Materi: ' + escHtml(mat.name) + '</span> ' +
                typeInfo +
            '</div>' +
            '<div class="mat-actions">' +
                '<button type="button" class="btn btn-danger btn-xs" onclick="event.stopPropagation(); deleteExistingMaterial(' + mat.id + ',\'' + uid + '\')"><i class="fa fa-trash"></i></button>' +
            '</div>' +
        '</div>' +
        '<div class="material-body" id="body-' + uid + '">' +
            '<input type="hidden" name="' + prefix + '[type]" value="' + matType + '">' +
            '<div class="row">' +
                '<div class="col-md-5"><div class="form-group">' +
                    '<label>Nama Materi <span class="text-danger">*</span></label>' +
                    '<input type="text" name="' + prefix + '[name]" value="' + escAttr(mat.name) + '" required class="form-control" onchange="updateMatLabel(\'' + uid + '\', this.value)">' +
                '</div></div>' +
                '<div class="col-md-4"><div class="form-group">' +
                    '<label>Section</label>' +
                    '<input type="text" name="' + prefix + '[section]" value="' + escAttr(mat.section || '') + '" placeholder="cth: Bab 1 - Intro" class="form-control">' +
                '</div></div>' +
                '<div class="col-md-3"><div class="form-group">' +
                    '<label>Urutan</label>' +
                    '<input type="number" name="' + prefix + '[order]" value="' + (mat.order || 0) + '" min="0" class="form-control">' +
                '</div></div>' +
            '</div>' +
            videoSectionHtml +
            quizSectionHtml +
        '</div>' +
    '</div>';

    container.insertAdjacentHTML('beforeend', html);
    bindFileInputLabel('vf-' + uid);
    if (window.initSelect2) initSelect2(document.getElementById(uid));
}

// ===== Build Existing Teaching Material Row =====
function buildExistingTmRow(matId, tm, tmIdx) {
    var prefix = 'existing_materials[' + matId + ']';
    var rowId = 'etm-' + matId + '-' + tm.id;
    return '<div class="tm-row" id="' + rowId + '">' +
        '<input type="hidden" name="' + prefix + '[existing_tm_ids][]" value="' + tm.id + '">' +
        '<div class="d-flex justify-content-between align-items-center mb-1">' +
            '<small><strong>Bahan Ajar #' + (tmIdx + 1) + '</strong></small>' +
            '<button type="button" class="btn btn-danger btn-xs" onclick="removeTmRow(\'' + rowId + '\', \'tm-container-existing-' + matId + '\', \'tm-empty-existing-' + matId + '\')">&times;</button>' +
        '</div>' +
        '<div class="row">' +
            '<div class="col-md-4"><input type="text" name="' + prefix + '[tm_names][]" value="' + escAttr(tm.name) + '" required placeholder="Nama" class="form-control form-control-sm"></div>' +
            '<div class="col-md-2"><select name="' + prefix + '[tm_types][]" class="form-control form-control-sm" onchange="toggleTmFields(this)">' +
                '<option value="link"' + (tm.type === 'link' ? ' selected' : '') + '>Link</option>' +
                '<option value="file"' + (tm.type === 'file' ? ' selected' : '') + '>File</option>' +
            '</select></div>' +
            '<div class="col-md-6">' +
                '<div class="tm-url-field" style="' + (tm.type === 'file' ? 'display:none' : '') + '"><input type="url" name="' + prefix + '[tm_urls][]" value="' + escAttr(tm.url || '') + '" placeholder="https://..." class="form-control form-control-sm"></div>' +
                '<div class="tm-file-field" style="' + (tm.type === 'link' ? 'display:none' : '') + '">' +
                    (tm.has_file ? '<small class="text-success"><i class="fa fa-check"></i> File tersedia</small> ' : '') +
                    '<input type="file" name="' + prefix + '[tm_files][]" class="form-control-file form-control-sm">' +
                '</div>' +
            '</div>' +
        '</div>' +
    '</div>';
}

// ===== Add Teaching Material to Existing =====
var existingTmCounters = {};
function addTmToExisting(matId) {
    if (!existingTmCounters[matId]) existingTmCounters[matId] = 100;
    var c = existingTmCounters[matId]++;
    var prefix = 'existing_materials[' + matId + ']';
    var rowId = 'etm-' + matId + '-new' + c;

    document.getElementById('tm-empty-existing-' + matId).style.display = 'none';
    var container = document.getElementById('tm-container-existing-' + matId);

    var html = '<div class="tm-row" id="' + rowId + '">' +
        '<div class="d-flex justify-content-between align-items-center mb-1">' +
            '<small><strong>Bahan Ajar Baru</strong></small>' +
            '<button type="button" class="btn btn-danger btn-xs" onclick="removeTmRow(\'' + rowId + '\', \'tm-container-existing-' + matId + '\', \'tm-empty-existing-' + matId + '\')">&times;</button>' +
        '</div>' +
        '<div class="row">' +
            '<div class="col-md-4"><input type="text" name="' + prefix + '[tm_names][]" required placeholder="Nama bahan ajar" class="form-control form-control-sm"></div>' +
            '<div class="col-md-2"><select name="' + prefix + '[tm_types][]" class="form-control form-control-sm" onchange="toggleTmFields(this)">' +
                '<option value="link">Link</option><option value="file">File</option></select></div>' +
            '<div class="col-md-6">' +
                '<div class="tm-url-field"><input type="url" name="' + prefix + '[tm_urls][]" placeholder="https://..." class="form-control form-control-sm"></div>' +
                '<div class="tm-file-field" style="display:none"><input type="file" name="' + prefix + '[tm_files][]" class="form-control-file form-control-sm"></div>' +
            '</div>' +
        '</div>' +
    '</div>';

    container.insertAdjacentHTML('beforeend', html);
}

// ===== Add NEW Material =====
function addNewMaterial() {
    document.getElementById('no-materials').style.display = 'none';
    var container = document.getElementById('materials-container');
    var idx = materialCounter++;
    var uid = 'new-' + idx;
    var prefix = 'materials[' + idx + ']';

    var toolsHtml = buildToolsCheckboxes(prefix, []);

    var html = '<div class="material-card" id="' + uid + '">' +
        '<div class="material-header" onclick="toggleMaterialBody(\'' + uid + '\')">' +
            '<div class="mat-title">' +
                '<i class="fa fa-bars drag-handle"></i>' +
                '<span class="mat-label">Materi Baru #' + (idx + 1) + '</span> ' +
                '<span class="badge badge-warning">Baru</span>' +
            '</div>' +
            '<div class="mat-actions">' +
                '<button type="button" class="btn btn-danger btn-xs" onclick="event.stopPropagation(); removeNewMaterial(\'' + uid + '\')"><i class="fa fa-trash"></i></button>' +
            '</div>' +
        '</div>' +
        '<div class="material-body show" id="body-' + uid + '">' +
            // Material info
            '<div class="row">' +
                '<div class="col-md-4"><div class="form-group">' +
                    '<label>Nama Materi <span class="text-danger">*</span></label>' +
                    '<input type="text" name="' + prefix + '[name]" required placeholder="Nama materi" class="form-control" onchange="updateMatLabel(\'' + uid + '\', this.value)">' +
                '</div></div>' +
                '<div class="col-md-3"><div class="form-group">' +
                    '<label>Tipe Materi</label>' +
                    '<select name="' + prefix + '[type]" class="form-control" onchange="toggleMaterialType(\'' + uid + '\', this.value)">' +
                        '<option value="video">Video</option>' +
                        '<option value="quiz">Quiz / Soal</option>' +
                    '</select>' +
                '</div></div>' +
                '<div class="col-md-3"><div class="form-group">' +
                    '<label>Section</label>' +
                    '<input type="text" name="' + prefix + '[section]" placeholder="cth: Bab 1 - Intro" class="form-control">' +
                '</div></div>' +
                '<div class="col-md-2"><div class="form-group">' +
                    '<label>Urutan</label>' +
                    '<input type="number" name="' + prefix + '[order]" value="' + idx + '" min="0" class="form-control">' +
                '</div></div>' +
            '</div>' +

            // Video section
            '<div class="material-type-video" id="type-video-' + uid + '">' +
                '<div class="sub-section">' +
                    '<div class="sub-section-title"><i class="fa fa-play-circle text-primary"></i> Video</div>' +
                    '<div class="row">' +
                        '<div class="col-md-4"><div class="form-group">' +
                            '<label>Nama Video</label>' +
                            '<input type="text" name="' + prefix + '[video_name]" placeholder="Nama video" class="form-control">' +
                        '</div></div>' +
                        '<div class="col-md-4"><div class="form-group">' +
                            '<label>YouTube URL</label>' +
                            '<input type="url" name="' + prefix + '[video_link]" placeholder="https://www.youtube.com/watch?v=..." class="form-control">' +
                        '</div></div>' +
                        '<div class="col-md-4"><div class="form-group">' +
                            '<label>Durasi (menit)</label>' +
                            '<input type="number" name="' + prefix + '[video_duration]" min="0" placeholder="cth: 15" class="form-control">' +
                        '</div></div>' +
                    '</div>' +
                    '<div class="form-group">' +
                        '<label>Deskripsi Video</label>' +
                        '<textarea name="' + prefix + '[video_desc]" rows="2" placeholder="Deskripsi video (opsional)" class="form-control"></textarea>' +
                    '</div>' +
                    '<div class="form-group mb-0">' +
                        '<label>Tools yang Digunakan</label>' +
                        '<div class="row border rounded p-2 mx-0" style="max-height:120px;overflow-y:auto;">' +
                            toolsHtml +
                        '</div>' +
                    '</div>' +
                '</div>' +
                '<div class="sub-section">' +
                    '<div class="d-flex justify-content-between align-items-center mb-2">' +
                        '<div class="sub-section-title mb-0"><i class="fa fa-file-text text-info"></i> Bahan Ajar</div>' +
                        '<button type="button" class="btn btn-info btn-xs" onclick="addTmToNew(' + idx + ')"><i class="fa fa-plus"></i> Tambah</button>' +
                    '</div>' +
                    '<div id="tm-container-new-' + idx + '"></div>' +
                    '<div id="tm-empty-new-' + idx + '" class="text-center text-muted py-2"><small>Belum ada bahan ajar.</small></div>' +
                '</div>' +
            '</div>' +

            // Quiz section (hidden by default)
            '<div class="material-type-quiz" id="type-quiz-' + uid + '" style="display:none">' +
                '<div class="sub-section">' +
                    '<div class="sub-section-title"><i class="fa fa-question-circle text-primary"></i> Quiz</div>' +
                    '<div class="row">' +
                        '<div class="col-md-4"><div class="form-group">' +
                            '<label>Judul Quiz</label>' +
                            '<input type="text" name="' + prefix + '[quiz_title]" placeholder="Judul quiz" class="form-control">' +
                        '</div></div>' +
                        '<div class="col-md-4"><div class="form-group">' +
                            '<label>Deskripsi Quiz</label>' +
                            '<input type="text" name="' + prefix + '[quiz_description]" placeholder="Deskripsi (opsional)" class="form-control">' +
                        '</div></div>' +
                        '<div class="col-md-4"><div class="form-group">' +
                            '<label>Batas Waktu (menit)</label>' +
                            '<input type="number" name="' + prefix + '[quiz_time_limit]" min="1" class="form-control" placeholder="Kosongkan = tanpa batas">' +
                        '</div></div>' +
                    '</div>' +
                    '<div class="d-flex justify-content-between align-items-center mb-2">' +
                        '<strong><i class="fa fa-list-ol"></i> Pertanyaan</strong>' +
                        '<button type="button" class="btn btn-primary btn-xs" onclick="addQuestionToNew(' + idx + ')"><i class="fa fa-plus"></i> Tambah Pertanyaan</button>' +
                    '</div>' +
                    '<div id="questions-container-new-' + idx + '"></div>' +
                    '<div id="questions-empty-new-' + idx + '" class="text-center text-muted py-2"><small>Belum ada pertanyaan. Klik "Tambah Pertanyaan" untuk mulai.</small></div>' +
                '</div>' +
            '</div>' +

        '</div>' +
    '</div>';

    container.insertAdjacentHTML('beforeend', html);
    bindFileInputLabel('vf-' + uid);
    if (window.initSelect2) initSelect2(document.getElementById(uid));
}

// ===== Add Teaching Material to New Material =====
var newTmCounters = {};
function addTmToNew(matIdx) {
    if (!newTmCounters[matIdx]) newTmCounters[matIdx] = 0;
    var c = newTmCounters[matIdx]++;
    var prefix = 'materials[' + matIdx + ']';
    var rowId = 'ntm-' + matIdx + '-' + c;

    document.getElementById('tm-empty-new-' + matIdx).style.display = 'none';
    var container = document.getElementById('tm-container-new-' + matIdx);

    var html = '<div class="tm-row" id="' + rowId + '">' +
        '<div class="d-flex justify-content-between align-items-center mb-1">' +
            '<small><strong>Bahan Ajar #' + (c + 1) + '</strong></small>' +
            '<button type="button" class="btn btn-danger btn-xs" onclick="removeTmRow(\'' + rowId + '\', \'tm-container-new-' + matIdx + '\', \'tm-empty-new-' + matIdx + '\')">&times;</button>' +
        '</div>' +
        '<div class="row">' +
            '<div class="col-md-4"><input type="text" name="' + prefix + '[tm_names][]" required placeholder="Nama bahan ajar" class="form-control form-control-sm"></div>' +
            '<div class="col-md-2"><select name="' + prefix + '[tm_types][]" class="form-control form-control-sm" onchange="toggleTmFields(this)">' +
                '<option value="link">Link</option><option value="file">File</option></select></div>' +
            '<div class="col-md-6">' +
                '<div class="tm-url-field"><input type="url" name="' + prefix + '[tm_urls][]" placeholder="https://..." class="form-control form-control-sm"></div>' +
                '<div class="tm-file-field" style="display:none"><input type="file" name="' + prefix + '[tm_files][' + c + ']" class="form-control-file form-control-sm"></div>' +
            '</div>' +
        '</div>' +
    '</div>';

    container.insertAdjacentHTML('beforeend', html);
}

// ===== Helpers =====
function buildToolsCheckboxes(prefix, checkedIds) {
    if (!allTools.length) return '<div class="col-12"><p class="text-muted mb-0">Belum ada tools.</p></div>';
    var html = '';
    allTools.forEach(function(t) {
        var checked = checkedIds.indexOf(t.id) !== -1 ? ' checked' : '';
        html += '<div class="col-md-4 col-6"><div class="form-check">' +
            '<input class="form-check-input" type="checkbox" name="' + prefix + '[tools][]" value="' + t.id + '"' + checked + '>' +
            '<label class="form-check-label">' + escHtml(t.name) + '</label>' +
        '</div></div>';
    });
    return html;
}

function toggleMaterialBody(uid) {
    var body = document.getElementById('body-' + uid);
    if (body) body.classList.toggle('show');
}

function toggleAllMaterials() {
    allExpanded = !allExpanded;
    document.querySelectorAll('.material-body').forEach(function(el) {
        if (allExpanded) el.classList.add('show');
        else el.classList.remove('show');
    });
}

function updateMatLabel(uid, val) {
    var el = document.querySelector('#' + uid + ' .mat-label');
    if (el) el.textContent = 'Materi: ' + (val || 'Tanpa Nama');
}

function deleteExistingMaterial(id, uid) {
    Swal.fire({
        title: 'Hapus materi ini?',
        text: 'Materi beserta video dan bahan ajar akan dihapus saat disimpan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then(function(result) {
        if (result.isConfirmed) {
            var card = document.getElementById(uid);
            card.classList.add('deleted');
            // Disable all inputs inside so they don't submit
            card.querySelectorAll('input, select, textarea').forEach(function(el) { el.disabled = true; });
            // Add hidden input for deletion
            var dc = document.getElementById('delete-materials-container');
            dc.insertAdjacentHTML('beforeend', '<input type="hidden" name="delete_materials[]" value="' + id + '">');
        }
    });
}

function removeNewMaterial(uid) {
    var el = document.getElementById(uid);
    if (el) el.remove();
    if (document.querySelectorAll('.material-card:not(.deleted)').length === 0) {
        document.getElementById('no-materials').style.display = '';
    }
}

function removeTmRow(rowId, containerId, emptyId) {
    var el = document.getElementById(rowId);
    if (el) el.remove();
    var container = document.getElementById(containerId);
    if (container && container.children.length === 0) {
        document.getElementById(emptyId).style.display = '';
    }
}

function toggleTmFields(selectEl) {
    var row = selectEl.closest('.tm-row') || selectEl.closest('.row').parentElement;
    var urlField = row.querySelector('.tm-url-field');
    var fileField = row.querySelector('.tm-file-field');
    if (selectEl.value === 'link') {
        urlField.style.display = '';
        fileField.style.display = 'none';
    } else {
        urlField.style.display = 'none';
        fileField.style.display = '';
    }
}

function bindFileInputLabel(id) {
    var el = document.getElementById(id);
    if (el) {
        el.addEventListener('change', function() {
            var label = this.nextElementSibling;
            label.textContent = this.files.length > 0 ? this.files[0].name : 'Pilih video...';
        });
    }
}

// ===== Toggle Material Type (Video/Quiz) =====
function toggleMaterialType(uid, type) {
    var videoSection = document.getElementById('type-video-' + uid);
    var quizSection = document.getElementById('type-quiz-' + uid);
    if (videoSection) videoSection.style.display = type === 'video' ? '' : 'none';
    if (quizSection) quizSection.style.display = type === 'quiz' ? '' : 'none';
}

// ===== Quiz Question Management for NEW materials =====
var newQuestionCounters = {};
function addQuestionToNew(matIdx) {
    if (!newQuestionCounters[matIdx]) newQuestionCounters[matIdx] = 0;
    var qIdx = newQuestionCounters[matIdx]++;
    var prefix = 'materials[' + matIdx + '][questions][' + qIdx + ']';
    var rowId = 'nq-' + matIdx + '-' + qIdx;
    var labels = ['A', 'B', 'C', 'D'];

    document.getElementById('questions-empty-new-' + matIdx).style.display = 'none';
    var container = document.getElementById('questions-container-new-' + matIdx);

    var optionsHtml = '';
    labels.forEach(function(label, oIdx) {
        optionsHtml += '<div class="input-group mb-1">' +
            '<div class="input-group-prepend">' +
                '<div class="input-group-text">' +
                    '<input type="radio" name="' + prefix + '[correct]" value="' + label + '"' + (oIdx === 0 ? ' checked' : '') + '>' +
                    '&nbsp;<strong>' + label + '</strong>' +
                '</div>' +
            '</div>' +
            '<input type="text" name="' + prefix + '[options][' + oIdx + '][text]" required placeholder="Opsi ' + label + '" class="form-control form-control-sm">' +
        '</div>';
    });

    var html = '<div class="tm-row" id="' + rowId + '">' +
        '<div class="d-flex justify-content-between align-items-center mb-1">' +
            '<small><strong>Pertanyaan #' + (qIdx + 1) + '</strong></small>' +
            '<button type="button" class="btn btn-danger btn-xs" onclick="removeQuestionRow(\'' + rowId + '\', \'questions-container-new-' + matIdx + '\', \'questions-empty-new-' + matIdx + '\')">&times;</button>' +
        '</div>' +
        '<div class="form-group mb-2">' +
            '<textarea name="' + prefix + '[question]" required rows="2" placeholder="Tulis pertanyaan..." class="form-control form-control-sm"></textarea>' +
        '</div>' +
        '<div class="mb-1"><small class="text-muted">Pilih radio button untuk jawaban benar:</small></div>' +
        optionsHtml +
    '</div>';

    container.insertAdjacentHTML('beforeend', html);
}

// ===== Quiz Question Management for EXISTING materials =====
var existingQuestionCounters = {};
function addQuestionToExisting(matId) {
    if (!existingQuestionCounters[matId]) existingQuestionCounters[matId] = 100;
    var qIdx = existingQuestionCounters[matId]++;
    var prefix = 'existing_materials[' + matId + '][questions][' + qIdx + ']';
    var rowId = 'eq-' + matId + '-' + qIdx;
    var labels = ['A', 'B', 'C', 'D'];

    document.getElementById('questions-empty-existing-' + matId).style.display = 'none';
    var container = document.getElementById('questions-container-existing-' + matId);

    var optionsHtml = '';
    labels.forEach(function(label, oIdx) {
        optionsHtml += '<div class="input-group mb-1">' +
            '<div class="input-group-prepend">' +
                '<div class="input-group-text">' +
                    '<input type="radio" name="' + prefix + '[correct]" value="' + label + '"' + (oIdx === 0 ? ' checked' : '') + '>' +
                    '&nbsp;<strong>' + label + '</strong>' +
                '</div>' +
            '</div>' +
            '<input type="text" name="' + prefix + '[options][' + oIdx + '][text]" required placeholder="Opsi ' + label + '" class="form-control form-control-sm">' +
        '</div>';
    });

    var html = '<div class="tm-row" id="' + rowId + '">' +
        '<div class="d-flex justify-content-between align-items-center mb-1">' +
            '<small><strong>Pertanyaan Baru</strong></small>' +
            '<button type="button" class="btn btn-danger btn-xs" onclick="removeQuestionRow(\'' + rowId + '\', \'questions-container-existing-' + matId + '\', \'questions-empty-existing-' + matId + '\')">&times;</button>' +
        '</div>' +
        '<div class="form-group mb-2">' +
            '<textarea name="' + prefix + '[question]" required rows="2" placeholder="Tulis pertanyaan..." class="form-control form-control-sm"></textarea>' +
        '</div>' +
        '<div class="mb-1"><small class="text-muted">Pilih radio button untuk jawaban benar:</small></div>' +
        optionsHtml +
    '</div>';

    container.insertAdjacentHTML('beforeend', html);
}

// ===== Build Existing Question Row =====
function buildExistingQuestionRow(matId, q, qIdx) {
    var prefix = 'existing_materials[' + matId + '][questions][' + qIdx + ']';
    var rowId = 'eq-' + matId + '-' + q.id;
    var labels = ['A', 'B', 'C', 'D'];

    var correctLabel = '';
    var optionsHtml = '';
    (q.options || []).forEach(function(opt, oIdx) {
        if (opt.is_correct) correctLabel = opt.label;
    });

    labels.forEach(function(label, oIdx) {
        var opt = (q.options || [])[oIdx] || {};
        var isCorrect = (correctLabel === label);
        optionsHtml += '<div class="input-group mb-1">' +
            '<div class="input-group-prepend">' +
                '<div class="input-group-text">' +
                    '<input type="radio" name="' + prefix + '[correct]" value="' + label + '"' + (isCorrect ? ' checked' : '') + '>' +
                    '&nbsp;<strong>' + label + '</strong>' +
                '</div>' +
            '</div>' +
            '<input type="text" name="' + prefix + '[options][' + oIdx + '][text]" required value="' + escAttr(opt.text || '') + '" placeholder="Opsi ' + label + '" class="form-control form-control-sm">' +
        '</div>';
    });

    return '<div class="tm-row" id="' + rowId + '">' +
        '<div class="d-flex justify-content-between align-items-center mb-1">' +
            '<small><strong>Pertanyaan #' + (qIdx + 1) + '</strong></small>' +
            '<button type="button" class="btn btn-danger btn-xs" onclick="removeQuestionRow(\'' + rowId + '\', \'questions-container-existing-' + matId + '\', \'questions-empty-existing-' + matId + '\')">&times;</button>' +
        '</div>' +
        '<div class="form-group mb-2">' +
            '<textarea name="' + prefix + '[question]" required rows="2" class="form-control form-control-sm">' + escHtml(q.question || '') + '</textarea>' +
        '</div>' +
        '<div class="mb-1"><small class="text-muted">Pilih radio button untuk jawaban benar:</small></div>' +
        optionsHtml +
    '</div>';
}

function removeQuestionRow(rowId, containerId, emptyId) {
    var el = document.getElementById(rowId);
    if (el) el.remove();
    var container = document.getElementById(containerId);
    if (container && container.children.length === 0) {
        document.getElementById(emptyId).style.display = '';
    }
}

function escHtml(str) {
    var div = document.createElement('div');
    div.textContent = str || '';
    return div.innerHTML;
}

function escAttr(str) {
    return (str || '').replace(/&/g,'&amp;').replace(/"/g,'&quot;').replace(/'/g,'&#39;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
}

// ===== Thumbnail file label =====
document.addEventListener('DOMContentLoaded', function() {
    var thumbInput = document.getElementById('thumbnailInput');
    if (thumbInput) {
        thumbInput.addEventListener('change', function() {
            this.nextElementSibling.textContent = this.files.length > 0 ? this.files[0].name : 'Pilih file...';
        });
    }
});

// Upload progress handled by global submit-loading in layout
</script>
@endpush
