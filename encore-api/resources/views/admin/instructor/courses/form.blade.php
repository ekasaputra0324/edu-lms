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
    .step-section { display: none; }
    .step-section.active { display: block; }

    .material-card { border: 1px solid #dee2e6; border-radius: 8px; margin-bottom: 16px; overflow: hidden; background: #fff; }
    .material-card.deleted { opacity: 0.4; pointer-events: none; }
    .material-card.locked { border-color: #28a745; background: #f8fff8; }
    .material-header { background: #f8f9fa; padding: 12px 16px; cursor: pointer; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #dee2e6; user-select: none; }
    .material-header:hover { background: #e9ecef; }
    .material-header .mat-title { font-weight: 600; font-size: 14px; display: flex; align-items: center; gap: 8px; }
    .material-header .mat-actions { display: flex; gap: 6px; }
    .material-body { padding: 16px; display: none; }
    .material-body.show { display: block; }

    .review-badge { font-size: 11px; }
    .review-notes-box { background: #fff3cd; border: 1px solid #ffc107; border-radius: 6px; padding: 10px; margin-top: 8px; font-size: 13px; }
</style>
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs4.min.css" rel="stylesheet">
@endpush

@section('content')
<div class="row page-titles mx-0">
    <div class="col-sm-6 p-md-0">
        <div class="welcome-text">
            <h4>{{ isset($course) ? 'Edit Course' : 'Tambah Course Baru' }}</h4>
        </div>
    </div>
    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
        <a href="{{ route('instructor.courses.index') }}" class="btn btn-dark btn-sm"><i class="fa fa-arrow-left"></i> Kembali</a>
    </div>
</div>

<form action="{{ isset($course) ? route('instructor.courses.update', $course->id) : route('instructor.courses.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if(isset($course)) @method('PUT') @endif

    {{-- Step Indicator --}}
    <div class="step-indicator">
        <div class="step-item active" data-step="1"><span class="step-num">1</span> Info Course</div>
        <div class="step-item" data-step="2"><span class="step-num">2</span> Materials</div>
    </div>

    {{-- Step 1: Course Info --}}
    <div class="step-section active" id="step-1">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label>Judul Course <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" value="{{ old('title', $course->title ?? '') }}" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Kategori <span class="text-danger">*</span></label>
                            <select name="type_courses_id" class="form-control" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($types as $type)
                                    <option value="{{ $type->id }}" {{ old('type_courses_id', $course->type_courses_id ?? '') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="desc" id="summernote-desc" class="form-control" rows="4">{{ old('desc', $course->desc ?? '') }}</textarea>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Harga <span class="text-danger">*</span></label>
                            <input type="text" name="price" class="form-control" data-rupiah value="{{ old('price', isset($course) ? $course->getRawOriginal('price') : 0) }}" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Harga Diskon</label>
                            <input type="text" name="discount_price" class="form-control" data-rupiah value="{{ old('discount_price', isset($course) ? $course->getRawOriginal('discount_price') : '') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Level</label>
                            <select name="level" class="form-control">
                                <option value="">-- Pilih --</option>
                                @foreach(['beginner','intermediate','advanced'] as $lv)
                                    <option value="{{ $lv }}" {{ old('level', $course->level ?? '') == $lv ? 'selected' : '' }}>{{ ucfirst($lv) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-control" required>
                                <option value="draft" {{ old('status', $course->status ?? 'draft') == 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="published" {{ old('status', $course->status ?? '') == 'published' ? 'selected' : '' }}>Published</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Tanggal Publish</label>
                            <input type="date" name="date_publish" class="form-control" value="{{ old('date_publish', isset($course) && $course->date_publish ? $course->date_publish->format('Y-m-d') : '') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Passing Score</label>
                            <input type="number" name="passing_score" class="form-control" min="0" max="100" value="{{ old('passing_score', $course->passing_score ?? 70) }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Sertifikat</label>
                            <select name="certificate" class="form-control">
                                <option value="0" {{ old('certificate', $course->certificate ?? false) ? '' : 'selected' }}>Tidak</option>
                                <option value="1" {{ old('certificate', $course->certificate ?? false) ? 'selected' : '' }}>Ya</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Thumbnail</label>
                            <input type="file" name="thumbnail" class="form-control" accept="image/*">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Instructor</label>
                    <select name="instructor_ids[]" class="form-control" multiple>
                        @foreach($instructors as $inst)
                            <option value="{{ $inst->id }}" {{ in_array($inst->id, old('instructor_ids', isset($course) ? $course->instructors->pluck('id')->toArray() : [])) ? 'selected' : '' }}>{{ $inst->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        <div class="text-right mb-3">
            <button type="button" class="btn btn-primary btn-step" onclick="goStep(2)">Selanjutnya &rarr;</button>
        </div>
    </div>

    {{-- Step 2: Materials --}}
    <div class="step-section" id="step-2">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Materials</h5>
                    <button type="button" class="btn btn-primary btn-sm" id="addMaterial"><i class="fa fa-plus"></i> Tambah Material</button>
                </div>

                {{-- Existing materials --}}
                <div id="existingMaterials">
                    @if(isset($course))
                        @foreach($course->materials as $mat)
                        <div class="material-card {{ $mat->isApproved() ? 'locked' : '' }}" data-id="{{ $mat->id }}">
                            <div class="material-header" onclick="toggleBody(this)">
                                <div class="mat-title">
                                    <i class="fa fa-bars drag-handle"></i>
                                    <span>{{ $mat->name }}</span>
                                    <span class="badge {{ $mat->type === 'quiz' ? 'badge-info' : 'badge-primary' }}">{{ ucfirst($mat->type) }}</span>
                                    @if($mat->isApproved())
                                        <span class="badge badge-success review-badge"><i class="fa fa-check"></i> Approved</span>
                                    @elseif($mat->isPendingReview())
                                        <span class="badge badge-warning review-badge"><i class="fa fa-clock-o"></i> Pending Review</span>
                                    @elseif($mat->isRejected())
                                        <span class="badge badge-danger review-badge"><i class="fa fa-times"></i> Rejected</span>
                                    @else
                                        <span class="badge badge-secondary review-badge">Draft</span>
                                    @endif
                                </div>
                                <div class="mat-actions">
                                    @if(!$mat->isApproved())
                                        <button type="button" class="btn btn-danger btn-xs" onclick="event.stopPropagation(); markDelete('{{ $mat->id }}', this)"><i class="fa fa-trash"></i></button>
                                    @endif
                                </div>
                            </div>
                            <div class="material-body">
                                @if($mat->isApproved())
                                    <div class="alert alert-success mb-2"><i class="fa fa-lock"></i> Material ini sudah di-approve dan tidak bisa di-edit.</div>
                                @endif

                                @if($mat->isRejected() && $mat->review_notes)
                                    <div class="review-notes-box mb-3">
                                        <strong><i class="fa fa-comment"></i> Catatan Reviewer:</strong><br>
                                        {{ $mat->review_notes }}
                                    </div>
                                @endif

                                @if(!$mat->isApproved())
                                    <input type="hidden" name="existing_materials[{{ $mat->id }}][video_id]" value="{{ $mat->video_id }}">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Nama Material</label>
                                                <input type="text" name="existing_materials[{{ $mat->id }}][name]" class="form-control" value="{{ $mat->name }}" required>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Type</label>
                                                <select name="existing_materials[{{ $mat->id }}][type]" class="form-control">
                                                    <option value="video" {{ $mat->type === 'video' ? 'selected' : '' }}>Video</option>
                                                    <option value="quiz" {{ $mat->type === 'quiz' ? 'selected' : '' }}>Quiz</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Order</label>
                                                <input type="number" name="existing_materials[{{ $mat->id }}][order]" class="form-control" value="{{ $mat->order }}" min="0">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Section</label>
                                        <input type="text" name="existing_materials[{{ $mat->id }}][section]" class="form-control" value="{{ $mat->section }}">
                                    </div>

                                    @if($mat->type === 'video' && $mat->video)
                                    <div class="sub-section">
                                        <div class="sub-section-title"><i class="fa fa-play-circle text-primary"></i> Video</div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Video Name</label>
                                                    <input type="text" name="existing_materials[{{ $mat->id }}][video_name]" class="form-control" value="{{ $mat->video->name }}">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Video Link (YouTube)</label>
                                                    <input type="url" name="existing_materials[{{ $mat->id }}][video_link]" class="form-control" value="{{ $mat->video->link }}">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Durasi (menit)</label>
                                                    <input type="number" name="existing_materials[{{ $mat->id }}][video_duration]" class="form-control" value="{{ $mat->video->duration }}" min="0">
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <div class="form-group">
                                                    <label>Deskripsi Video</label>
                                                    <textarea name="existing_materials[{{ $mat->id }}][video_desc]" class="form-control" rows="2">{{ $mat->video->desc }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Bahan Ajar --}}
                                    <div class="sub-section">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="sub-section-title mb-0"><i class="fa fa-file-text text-info"></i> Bahan Ajar</div>
                                            <button type="button" class="btn btn-info btn-xs" onclick="addTmToExisting('{{ $mat->id }}')"><i class="fa fa-plus"></i> Tambah</button>
                                        </div>
                                        <div id="tm-container-existing-{{ $mat->id }}">
                                            @foreach($mat->video->teachingMaterials ?? [] as $tmIdx => $tm)
                                            <div class="tm-row" id="etm-{{ $mat->id }}-{{ $tmIdx }}">
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <small><strong>Bahan Ajar #{{ $tmIdx + 1 }}</strong></small>
                                                    <button type="button" class="btn btn-danger btn-xs" onclick="removeTmRow('etm-{{ $mat->id }}-{{ $tmIdx }}', 'tm-container-existing-{{ $mat->id }}', 'tm-empty-existing-{{ $mat->id }}')">&times;</button>
                                                </div>
                                                <input type="hidden" name="existing_materials[{{ $mat->id }}][existing_tm_ids][]" value="{{ $tm->id }}">
                                                <div class="row">
                                                    <div class="col-md-4"><input type="text" name="existing_materials[{{ $mat->id }}][tm_names][]" value="{{ $tm->name }}" class="form-control form-control-sm" placeholder="Nama bahan ajar"></div>
                                                    <div class="col-md-3">
                                                        <select name="existing_materials[{{ $mat->id }}][tm_types][]" class="form-control form-control-sm" onchange="toggleTmFields(this)">
                                                            <option value="link" {{ $tm->type === 'link' ? 'selected' : '' }}>Link</option>
                                                            <option value="file" {{ $tm->type === 'file' ? 'selected' : '' }}>File</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-5">
                                                        <div class="tm-link-field" style="{{ $tm->type === 'file' ? 'display:none' : '' }}">
                                                            <input type="url" name="existing_materials[{{ $mat->id }}][tm_urls][]" value="{{ $tm->url }}" class="form-control form-control-sm" placeholder="URL">
                                                        </div>
                                                        <div class="tm-file-field" style="{{ $tm->type === 'link' ? 'display:none' : '' }}">
                                                            <input type="file" name="existing_materials[{{ $mat->id }}][tm_files][{{ $tmIdx }}]" class="form-control form-control-sm">
                                                            @if($tm->file)<small class="text-muted">File: {{ basename($tm->file) }}</small>@endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                        <div id="tm-empty-existing-{{ $mat->id }}" class="text-center text-muted py-2" style="{{ ($mat->video->teachingMaterials ?? collect())->count() > 0 ? 'display:none' : '' }}"><small>Belum ada bahan ajar.</small></div>
                                    </div>
                                    @endif
                                @endif
                            </div>
                        </div>
                        @endforeach
                    @endif
                </div>

                {{-- New materials container --}}
                <div id="newMaterials"></div>
            </div>
        </div>
        <div class="d-flex justify-content-between mb-3">
            <button type="button" class="btn btn-dark btn-step" onclick="goStep(1)">&larr; Sebelumnya</button>
            <div>
                @if(isset($course))
                    <form action="{{ route('instructor.courses.submit-review', $course->id) }}" method="POST" class="d-inline mr-2">
                        @csrf
                        <button type="submit" class="btn btn-info"><i class="fa fa-paper-plane"></i> Submit for Review</button>
                    </form>
                @endif
                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan</button>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs4.min.js"></script>
<script>
$(document).ready(function(){
    $('#summernote-desc').summernote({
        height: 200,
        placeholder: 'Tulis deskripsi course...',
        toolbar: [
            ['style', ['bold', 'italic', 'underline', 'strikethrough']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['insert', ['link', 'picture']],
            ['view', ['codeview']],
        ],
    });
});

var matIdx = 0;
function goStep(n) {
    document.querySelectorAll('.step-section').forEach(s => s.classList.remove('active'));
    document.querySelectorAll('.step-item').forEach(s => s.classList.remove('active'));
    document.getElementById('step-'+n).classList.add('active');
    document.querySelector('.step-item[data-step="'+n+'"]').classList.add('active');
    window.scrollTo(0,0);
}

function toggleBody(el) {
    el.nextElementSibling.classList.toggle('show');
}

function markDelete(id, btn) {
    var card = btn.closest('.material-card');
    card.classList.add('deleted');
    var input = document.createElement('input');
    input.type = 'hidden'; input.name = 'delete_materials[]'; input.value = id;
    card.appendChild(input);
}

function toggleMaterialType(uid, type) {
    var videoSection = document.getElementById('type-video-' + uid);
    var quizSection = document.getElementById('type-quiz-' + uid);
    if (videoSection) videoSection.style.display = type === 'video' ? '' : 'none';
    if (quizSection) quizSection.style.display = type === 'quiz' ? '' : 'none';
}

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
            '<div class="input-group-prepend"><div class="input-group-text">' +
            '<input type="radio" name="' + prefix + '[correct]" value="' + label + '"' + (oIdx === 0 ? ' checked' : '') + '>' +
            '&nbsp;<strong>' + label + '</strong></div></div>' +
            '<input type="text" name="' + prefix + '[options][' + oIdx + '][text]" required placeholder="Opsi ' + label + '" class="form-control form-control-sm">' +
            '</div>';
    });

    var html = '<div class="tm-row" id="' + rowId + '">' +
        '<div class="d-flex justify-content-between align-items-center mb-1">' +
        '<small><strong>Pertanyaan #' + (qIdx + 1) + '</strong></small>' +
        '<button type="button" class="btn btn-danger btn-xs" onclick="removeQuestionRow(\'' + rowId + '\', \'questions-container-new-' + matIdx + '\', \'questions-empty-new-' + matIdx + '\')">&times;</button>' +
        '</div>' +
        '<div class="form-group mb-2"><textarea name="' + prefix + '[question]" required rows="2" placeholder="Tulis pertanyaan..." class="form-control form-control-sm"></textarea></div>' +
        '<div class="mb-1"><small class="text-muted">Pilih radio button untuk jawaban benar:</small></div>' +
        optionsHtml + '</div>';

    container.insertAdjacentHTML('beforeend', html);
}

function removeQuestionRow(rowId, containerId, emptyId) {
    document.getElementById(rowId).remove();
    if (document.getElementById(containerId).children.length === 0) {
        document.getElementById(emptyId).style.display = '';
    }
}

document.getElementById('addMaterial').addEventListener('click', function(){
    var uid = 'new-' + matIdx;
    var prefix = 'materials[' + matIdx + ']';
    var idx = matIdx;

    var html = '<div class="material-card" id="' + uid + '">' +
        '<div class="material-header" onclick="toggleBody(this)">' +
            '<div class="mat-title"><i class="fa fa-bars drag-handle"></i> <span id="label-' + uid + '">Material Baru #' + (matIdx+1) + '</span> <span class="badge badge-secondary review-badge">Draft</span></div>' +
            '<div class="mat-actions"><button type="button" class="btn btn-danger btn-xs" onclick="event.stopPropagation(); this.closest(\'.material-card\').remove()"><i class="fa fa-trash"></i></button></div>' +
        '</div>' +
        '<div class="material-body show">' +
            '<div class="row">' +
                '<div class="col-md-4"><div class="form-group"><label>Nama Material <span class="text-danger">*</span></label>' +
                    '<input type="text" name="' + prefix + '[name]" class="form-control" required onchange="var l=document.getElementById(\'label-' + uid + '\');if(l)l.textContent=this.value||\'Material Baru\'"></div></div>' +
                '<div class="col-md-3"><div class="form-group"><label>Tipe Materi</label>' +
                    '<select name="' + prefix + '[type]" class="form-control" onchange="toggleMaterialType(\'' + uid + '\', this.value)">' +
                    '<option value="video">Video</option><option value="quiz">Quiz / Soal</option></select></div></div>' +
                '<div class="col-md-3"><div class="form-group"><label>Section</label><input type="text" name="' + prefix + '[section]" class="form-control"></div></div>' +
                '<div class="col-md-2"><div class="form-group"><label>Urutan</label><input type="number" name="' + prefix + '[order]" class="form-control" value="0" min="0"></div></div>' +
            '</div>' +

            // Video section
            '<div id="type-video-' + uid + '">' +
                '<div class="sub-section">' +
                    '<div class="sub-section-title"><i class="fa fa-play-circle text-primary"></i> Video</div>' +
                    '<div class="row">' +
                        '<div class="col-md-4"><div class="form-group"><label>Nama Video</label><input type="text" name="' + prefix + '[video_name]" class="form-control"></div></div>' +
                        '<div class="col-md-4"><div class="form-group"><label>YouTube URL</label><input type="url" name="' + prefix + '[video_link]" class="form-control"></div></div>' +
                        '<div class="col-md-4"><div class="form-group"><label>Durasi (menit)</label><input type="number" name="' + prefix + '[video_duration]" min="0" class="form-control"></div></div>' +
                    '</div>' +
                    '<div class="form-group"><label>Deskripsi Video</label><textarea name="' + prefix + '[video_desc]" rows="2" class="form-control"></textarea></div>' +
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
            '<div id="type-quiz-' + uid + '" style="display:none">' +
                '<div class="sub-section">' +
                    '<div class="sub-section-title"><i class="fa fa-question-circle text-primary"></i> Quiz</div>' +
                    '<div class="row">' +
                        '<div class="col-md-4"><div class="form-group"><label>Judul Quiz</label><input type="text" name="' + prefix + '[quiz_title]" class="form-control"></div></div>' +
                        '<div class="col-md-4"><div class="form-group"><label>Deskripsi Quiz</label><input type="text" name="' + prefix + '[quiz_description]" class="form-control"></div></div>' +
                        '<div class="col-md-4"><div class="form-group"><label>Batas Waktu (menit)</label><input type="number" name="' + prefix + '[quiz_time_limit]" min="1" class="form-control" placeholder="Kosongkan = tanpa batas"></div></div>' +
                    '</div>' +
                    '<div class="d-flex justify-content-between align-items-center mb-2">' +
                        '<strong><i class="fa fa-list-ol"></i> Pertanyaan</strong>' +
                        '<button type="button" class="btn btn-primary btn-xs" onclick="addQuestionToNew(' + idx + ')"><i class="fa fa-plus"></i> Tambah Pertanyaan</button>' +
                    '</div>' +
                    '<div id="questions-container-new-' + idx + '"></div>' +
                    '<div id="questions-empty-new-' + idx + '" class="text-center text-muted py-2"><small>Belum ada pertanyaan.</small></div>' +
                '</div>' +
            '</div>' +
        '</div>' +
    '</div>';

    document.getElementById('newMaterials').insertAdjacentHTML('beforeend', html);
    matIdx++;
});

// ===== Teaching Material (Bahan Ajar) Functions =====
function toggleTmFields(selectEl) {
    var row = selectEl.closest('.row') || selectEl.closest('.tm-row');
    var linkField = row.querySelector('.tm-link-field');
    var fileField = row.querySelector('.tm-file-field');
    if (linkField) linkField.style.display = selectEl.value === 'link' ? '' : 'none';
    if (fileField) fileField.style.display = selectEl.value === 'file' ? '' : 'none';
}

function removeTmRow(rowId, containerId, emptyId) {
    document.getElementById(rowId).remove();
    if (document.getElementById(containerId).children.length === 0) {
        document.getElementById(emptyId).style.display = '';
    }
}

// Add bahan ajar to NEW material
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
            '<div class="col-md-3"><select name="' + prefix + '[tm_types][]" class="form-control form-control-sm" onchange="toggleTmFields(this)">' +
                '<option value="link">Link</option><option value="file">File</option></select></div>' +
            '<div class="col-md-5">' +
                '<div class="tm-link-field"><input type="url" name="' + prefix + '[tm_urls][]" placeholder="URL" class="form-control form-control-sm"></div>' +
                '<div class="tm-file-field" style="display:none"><input type="file" name="' + prefix + '[tm_files][' + c + ']" class="form-control form-control-sm"></div>' +
            '</div>' +
        '</div></div>';

    container.insertAdjacentHTML('beforeend', html);
}

// Add bahan ajar to EXISTING material
var existingTmCounters = {};
function addTmToExisting(matId) {
    if (!existingTmCounters[matId]) existingTmCounters[matId] = 100;
    var c = existingTmCounters[matId]++;
    var prefix = 'existing_materials[' + matId + ']';
    var rowId = 'etm-' + matId + '-' + c;

    document.getElementById('tm-empty-existing-' + matId).style.display = 'none';
    var container = document.getElementById('tm-container-existing-' + matId);

    var html = '<div class="tm-row" id="' + rowId + '">' +
        '<div class="d-flex justify-content-between align-items-center mb-1">' +
            '<small><strong>Bahan Ajar Baru</strong></small>' +
            '<button type="button" class="btn btn-danger btn-xs" onclick="removeTmRow(\'' + rowId + '\', \'tm-container-existing-' + matId + '\', \'tm-empty-existing-' + matId + '\')">&times;</button>' +
        '</div>' +
        '<div class="row">' +
            '<div class="col-md-4"><input type="text" name="' + prefix + '[tm_names][]" required placeholder="Nama bahan ajar" class="form-control form-control-sm"></div>' +
            '<div class="col-md-3"><select name="' + prefix + '[tm_types][]" class="form-control form-control-sm" onchange="toggleTmFields(this)">' +
                '<option value="link">Link</option><option value="file">File</option></select></div>' +
            '<div class="col-md-5">' +
                '<div class="tm-link-field"><input type="url" name="' + prefix + '[tm_urls][]" placeholder="URL" class="form-control form-control-sm"></div>' +
                '<div class="tm-file-field" style="display:none"><input type="file" name="' + prefix + '[tm_files][' + c + ']" class="form-control form-control-sm"></div>' +
            '</div>' +
        '</div></div>';

    container.insertAdjacentHTML('beforeend', html);
}

document.querySelectorAll('.step-item').forEach(function(el){
    el.addEventListener('click', function(){ goStep(parseInt(this.dataset.step)); });
});
</script>
@endpush
