@extends('admin.layouts.app')
@section('title', 'Reviewer Dashboard')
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
                <p class="mb-0"><span class="badge badge-success">Approved</span></p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="card" style="border-left:4px solid #dc3545">
            <div class="card-body">
                <h3 class="card-title">{{ $stats['rejected'] }}</h3>
                <p class="mb-0"><span class="badge badge-danger">Rejected</span></p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="card gradient_one">
            <div class="card-body" style="color:#fff">
                <h3 class="card-title" style="color:#fff">{{ $stats['courses_pending'] }}</h3>
                <p class="mb-0">Courses Perlu Review</p>
            </div>
        </div>
    </div>
</div>

{{-- Courses Pending Review --}}
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Courses Menunggu Review</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Course</th>
                                <th>Instructor</th>
                                <th>Pending Materials</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($courses as $course)
                            <tr>
                                <td><strong>{{ $course->title }}</strong></td>
                                <td>{{ $course->instructors->pluck('name')->join(', ') ?: '-' }}</td>
                                <td><span class="badge badge-warning">{{ $course->pending_count }}</span></td>
                                <td>
                                    <a href="{{ route('reviewer.show', $course->id) }}" class="btn btn-primary btn-xs"><i class="fa fa-eye"></i> Review</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">Tidak ada material yang perlu di-review.</td>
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
