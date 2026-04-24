@extends('admin.layouts.app')
@section('title', 'Instructor Dashboard')
@section('content')
<div class="row page-titles mx-0">
    <div class="col-sm-6 p-md-0">
        <div class="welcome-text">
            <h4>Selamat Datang, {{ auth()->user()->name }}</h4>
        </div>
    </div>
</div>

{{-- Stats Cards --}}
<div class="row">
    <div class="col-xl-3 col-sm-6">
        <div class="card gradient_one">
            <div class="card-body" style="color:#fff">
                <h3 class="card-title" style="color:#fff">{{ $stats['total_courses'] }}</h3>
                <p class="mb-0">Total Courses</p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="card" style="border-left:4px solid #6c757d">
            <div class="card-body">
                <h3 class="card-title">{{ $stats['draft'] }}</h3>
                <p class="mb-0"><span class="badge badge-secondary">Draft</span> Materials</p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="card" style="border-left:4px solid #ffc107">
            <div class="card-body">
                <h3 class="card-title">{{ $stats['pending_review'] }}</h3>
                <p class="mb-0"><span class="badge badge-warning">Pending</span> Review</p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="card" style="border-left:4px solid #28a745">
            <div class="card-body">
                <h3 class="card-title">{{ $stats['approved'] }}</h3>
                <p class="mb-0"><span class="badge badge-success">Approved</span> Materials</p>
            </div>
        </div>
    </div>
</div>

{{-- Panduan --}}
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0"><i class="fa fa-info-circle text-primary"></i> Panduan Instructor</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 text-center mb-3">
                        <div style="width:50px;height:50px;border-radius:50%;background:var(--primary);color:#fff;display:inline-flex;align-items:center;justify-content:center;font-size:20px;font-weight:700">1</div>
                        <h6 class="mt-2 mb-1">Buat Course</h6>
                        <small class="text-muted">Klik <strong>"Tambah Course"</strong>, isi informasi course dan tambahkan materi (video/quiz).</small>
                    </div>
                    <div class="col-md-3 text-center mb-3">
                        <div style="width:50px;height:50px;border-radius:50%;background:#ffc107;color:#fff;display:inline-flex;align-items:center;justify-content:center;font-size:20px;font-weight:700">2</div>
                        <h6 class="mt-2 mb-1">Submit for Review</h6>
                        <small class="text-muted">Setelah materi siap, klik tombol <strong><i class="fa fa-paper-plane"></i></strong> untuk mengirim ke reviewer. Status berubah menjadi <span class="badge badge-warning">Pending</span>.</small>
                    </div>
                    <div class="col-md-3 text-center mb-3">
                        <div style="width:50px;height:50px;border-radius:50%;background:#28a745;color:#fff;display:inline-flex;align-items:center;justify-content:center;font-size:20px;font-weight:700">3</div>
                        <h6 class="mt-2 mb-1">Review & Approve</h6>
                        <small class="text-muted">Reviewer akan memeriksa setiap materi. Jika disetujui, status menjadi <span class="badge badge-success">Approved</span> dan materi terkunci.</small>
                    </div>
                    <div class="col-md-3 text-center mb-3">
                        <div style="width:50px;height:50px;border-radius:50%;background:#dc3545;color:#fff;display:inline-flex;align-items:center;justify-content:center;font-size:20px;font-weight:700">!</div>
                        <h6 class="mt-2 mb-1">Jika Ditolak</h6>
                        <small class="text-muted">Materi yang <span class="badge badge-danger">Rejected</span> bisa diedit ulang. Baca catatan reviewer, perbaiki, lalu submit ulang.</small>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-12">
                        <small class="text-muted"><strong>Keterangan Status:</strong></small>
                        <span class="badge badge-secondary ml-2">Draft</span> <small class="text-muted mr-3">Belum disubmit</small>
                        <span class="badge badge-warning ml-2">Pending</span> <small class="text-muted mr-3">Menunggu review</small>
                        <span class="badge badge-success ml-2">Approved</span> <small class="text-muted mr-3">Disetujui (terkunci)</small>
                        <span class="badge badge-danger ml-2">Rejected</span> <small class="text-muted">Ditolak, perlu perbaikan</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if($stats['rejected'] > 0)
<div class="row">
    <div class="col-12">
        <div class="alert alert-danger d-flex align-items-center">
            <i class="fa fa-exclamation-triangle mr-2" style="font-size:20px"></i>
            <span><strong>{{ $stats['rejected'] }} material</strong> ditolak reviewer dan perlu diperbaiki.</span>
        </div>
    </div>
</div>
@endif

{{-- Recent Courses --}}
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Courses Saya</h4>
                <a href="{{ route('instructor.courses.create') }}" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i> Tambah Course</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Materials</th>
                                <th>Review Progress</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($courses as $course)
                            <tr>
                                <td><strong>{{ $course->title }}</strong></td>
                                <td>{{ $course->materials_count }}</td>
                                <td>
                                    @if($course->materials_count > 0)
                                        <div class="d-flex align-items-center gap-1">
                                            @if($course->approved_count > 0)<span class="badge badge-success mr-1">{{ $course->approved_count }} approved</span>@endif
                                            @if($course->pending_count > 0)<span class="badge badge-warning mr-1">{{ $course->pending_count }} pending</span>@endif
                                            @if($course->rejected_count > 0)<span class="badge badge-danger mr-1">{{ $course->rejected_count }} rejected</span>@endif
                                            @if($course->draft_count > 0)<span class="badge badge-secondary mr-1">{{ $course->draft_count }} draft</span>@endif
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($course->status === 'published')
                                        <span class="badge badge-success">Published</span>
                                    @else
                                        <span class="badge badge-warning">Draft</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('instructor.courses.edit', $course->id) }}" class="btn btn-primary btn-xs"><i class="fa fa-pencil"></i></a>
                                    <form action="{{ route('instructor.courses.submit-review', $course->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-info btn-xs" title="Submit for Review"><i class="fa fa-paper-plane"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">Belum ada course. <a href="{{ route('instructor.courses.create') }}">Buat sekarang</a></td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
