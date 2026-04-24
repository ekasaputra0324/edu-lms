@extends('admin.layouts.app')
@section('title', 'Review: ' . $course->title)

@push('styles')
<style>
    .material-review-card { border: 1px solid #dee2e6; border-radius: 8px; margin-bottom: 12px; overflow: hidden; }
    .material-review-header { padding: 14px 16px; display: flex; align-items: center; justify-content: space-between; background: #f8f9fa; }
    .material-review-header .mat-info { display: flex; align-items: center; gap: 10px; }
    .material-review-header .mat-info .mat-name { font-weight: 600; }
    .material-review-body { padding: 14px 16px; border-top: 1px solid #dee2e6; }
    .status-approved { border-left: 4px solid #28a745; }
    .status-rejected { border-left: 4px solid #dc3545; }
    .status-pending_review { border-left: 4px solid #ffc107; }
    .status-draft { border-left: 4px solid #6c757d; }
</style>
@endpush

@section('content')
<div class="row page-titles mx-0">
    <div class="col-sm-6 p-md-0">
        <div class="welcome-text">
            <h4>Review: {{ $course->title }}</h4>
            <p class="text-muted mb-0">Instructor: {{ $course->instructors->pluck('name')->join(', ') ?: '-' }}</p>
        </div>
    </div>
    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
        <a href="{{ route('reviewer.index') }}" class="btn btn-dark btn-sm"><i class="fa fa-arrow-left"></i> Kembali</a>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h5 class="mb-3">Materials ({{ $course->materials->count() }})</h5>

                @foreach($course->materials as $mat)
                <div class="material-review-card status-{{ $mat->review_status }}">
                    <div class="material-review-header">
                        <div class="mat-info">
                            <span class="mat-name">{{ $mat->name }}</span>
                            <span class="badge {{ $mat->type === 'quiz' ? 'badge-info' : 'badge-primary' }}">{{ ucfirst($mat->type) }}</span>

                            @if($mat->type === 'video' && $mat->video)
                                <small class="text-muted">{{ $mat->video->duration ?? 0 }} min</small>
                            @endif

                            @if($mat->review_status === 'approved')
                                <span class="badge badge-success"><i class="fa fa-check"></i> Approved</span>
                            @elseif($mat->review_status === 'rejected')
                                <span class="badge badge-danger"><i class="fa fa-times"></i> Rejected</span>
                            @elseif($mat->review_status === 'pending_review')
                                <span class="badge badge-warning"><i class="fa fa-clock-o"></i> Pending</span>
                            @else
                                <span class="badge badge-secondary">Draft</span>
                            @endif
                        </div>

                        <div>
                            @if($mat->isPendingReview())
                                <form action="{{ route('reviewer.approve', $mat->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-xs"><i class="fa fa-check"></i> Approve</button>
                                </form>
                                <button type="button" class="btn btn-danger btn-xs" data-toggle="modal" data-target="#rejectModal{{ $mat->id }}"><i class="fa fa-times"></i> Reject</button>
                            @endif
                        </div>
                    </div>

                    @if($mat->type === 'video' && $mat->video)
                    <div class="material-review-body">
                        <div class="row">
                            <div class="col-md-6">
                                <small class="text-muted">Video:</small>
                                <p class="mb-1"><strong>{{ $mat->video->name }}</strong></p>
                                @if($mat->video->link)
                                    <a href="{{ $mat->video->link }}" target="_blank" class="btn btn-outline-primary btn-xs"><i class="fa fa-play"></i> Lihat Video</a>
                                @endif
                            </div>
                            <div class="col-md-6">
                                @if($mat->reviewer)
                                    <small class="text-muted">Reviewed by:</small>
                                    <p class="mb-1">{{ $mat->reviewer->name }} <small class="text-muted">{{ $mat->reviewed_at?->format('d M Y H:i') }}</small></p>
                                @endif
                                @if($mat->review_notes)
                                    <small class="text-muted">Notes:</small>
                                    <p class="mb-0">{{ $mat->review_notes }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    @elseif($mat->type === 'quiz' && $mat->quiz)
                    <div class="material-review-body">
                        <small class="text-muted">Quiz:</small>
                        <p class="mb-1"><strong>{{ $mat->quiz->title }}</strong></p>
                        @if($mat->reviewer)
                            <small class="text-muted">Reviewed by: {{ $mat->reviewer->name }} ({{ $mat->reviewed_at?->format('d M Y H:i') }})</small>
                        @endif
                        @if($mat->review_notes)
                            <p class="mt-1 mb-0"><small class="text-muted">Notes:</small> {{ $mat->review_notes }}</p>
                        @endif
                    </div>
                    @endif
                </div>

                {{-- Reject Modal --}}
                @if($mat->isPendingReview())
                <div class="modal fade" id="rejectModal{{ $mat->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form action="{{ route('reviewer.reject', $mat->id) }}" method="POST">
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title">Reject: {{ $mat->name }}</h5>
                                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label>Catatan / Alasan Reject <span class="text-danger">*</span></label>
                                        <textarea name="review_notes" class="form-control" rows="4" required placeholder="Jelaskan apa yang perlu diperbaiki..."></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-danger"><i class="fa fa-times"></i> Reject</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @endif
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
