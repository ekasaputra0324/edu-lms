@extends('admin.layouts.app')
@section('title', 'Partner & Institusi')
@section('content')
<div class="row page-titles mx-0">
    <div class="col-sm-6 p-md-0">
        <div class="welcome-text">
            <h4>Partner & Institusi</h4>
            <span class="text-muted">Logo yang ditampilkan di landing page</span>
        </div>
    </div>
    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
        <a href="{{ route('admin.partner-logos.create') }}" class="btn btn-primary btn-sm">
            <i class="fa fa-plus mr-1"></i> Tambah Partner
        </a>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                @if($partners->isEmpty())
                    <div class="text-center py-5">
                        <i class="fa fa-handshake-o" style="font-size:48px;color:#ddd;"></i>
                        <p class="text-muted mt-3">Belum ada partner. Tambah partner pertama untuk ditampilkan di landing page.</p>
                        <a href="{{ route('admin.partner-logos.create') }}" class="btn btn-primary btn-sm mt-2">Tambah Partner</a>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th width="60">Urutan</th>
                                    <th width="100">Logo</th>
                                    <th>Nama</th>
                                    <th width="100">Status</th>
                                    <th width="150">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($partners as $partner)
                                <tr>
                                    <td>{{ $partner->order }}</td>
                                    <td>
                                        @if($partner->image)
                                            <img src="{{ asset('storage/' . $partner->image) }}" alt="{{ $partner->name }}" style="max-height:40px;max-width:80px;object-fit:contain;">
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td><strong>{{ $partner->name }}</strong></td>
                                    <td>
                                        @if($partner->is_active)
                                            <span class="badge badge-success">Aktif</span>
                                        @else
                                            <span class="badge badge-secondary">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.partner-logos.edit', $partner->id) }}" class="btn btn-sm btn-outline-primary mr-1">
                                            <i class="fa fa-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.partner-logos.destroy', $partner->id) }}" method="POST" class="d-inline" onsubmit="return confirmDelete(this)">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
