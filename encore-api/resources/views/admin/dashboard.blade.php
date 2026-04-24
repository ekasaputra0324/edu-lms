@extends('admin.layouts.app')
@section('title', 'Dashboard')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #userMap { height: 400px; border-radius: 8px; }
    @keyframes pulse-green {
        0% { box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.7); }
        70% { box-shadow: 0 0 0 8px rgba(40, 167, 69, 0); }
        100% { box-shadow: 0 0 0 0 rgba(40, 167, 69, 0); }
    }
    .pulse-dot {
        display: inline-block;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background-color: #28a745;
        animation: pulse-green 1.5s infinite;
    }
</style>
@endpush

@section('content')
<div class="row page-titles mx-0">
    <div class="col-sm-6 p-md-0">
        <div class="welcome-text">
            <h4>Dashboard</h4>
        </div>
    </div>
</div>

<!-- Stat Cards -->
<div class="row">
    <div class="col-xl col-lg-6 col-sm-6">
        <div class="card">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <p class="mb-1 text-muted">Total Siswa</p>
                    <h3 class="mb-0">{{ number_format($stats['total_users']) }}</h3>
                </div>
                <div class="text-primary" style="font-size:36px;opacity:0.3;"><i class="fa fa-users"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl col-lg-6 col-sm-6">
        <div class="card">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <p class="mb-1 text-muted">Total Courses</p>
                    <h3 class="mb-0">{{ number_format($stats['total_courses']) }}</h3>
                </div>
                <div style="font-size:36px;opacity:0.3;color:#17a2b8;"><i class="fa fa-book"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl col-lg-6 col-sm-6">
        <div class="card">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <p class="mb-1 text-muted">Total Transaksi</p>
                    <h3 class="mb-0">{{ number_format($stats['total_transactions']) }}</h3>
                </div>
                <div style="font-size:36px;opacity:0.3;color:#ffc107;"><i class="fa fa-shopping-cart"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl col-lg-6 col-sm-6">
        <div class="card">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <p class="mb-1 text-muted">Total Revenue</p>
                    <h3 class="mb-0 text-success">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</h3>
                </div>
                <div class="text-success" style="font-size:36px;opacity:0.3;"><i class="fa fa-money"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl col-lg-6 col-sm-6">
        <div class="card">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <p class="mb-1 text-muted">User Online <span class="pulse-dot ml-1"></span></p>
                    <h3 class="mb-0" id="onlineCount">-</h3>
                </div>
                <div style="font-size:36px;opacity:0.3;color:#28a745;"><i class="fa fa-signal"></i></div>
            </div>
        </div>
    </div>
</div>

<!-- Extra Stat Cards -->
<div class="row">
    <div class="col-xl-4 col-lg-4 col-sm-6">
        <div class="card">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <p class="mb-1 text-muted">Sertifikat Diterbitkan</p>
                    <h3 class="mb-0">{{ number_format($stats['total_certificates']) }}</h3>
                </div>
                <div style="font-size:36px;opacity:0.3;color:#6f42c1;"><i class="fa fa-certificate"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-lg-4 col-sm-6">
        <div class="card">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <p class="mb-1 text-muted">Total Reviews</p>
                    <h3 class="mb-0">{{ number_format($stats['total_reviews']) }}</h3>
                </div>
                <div style="font-size:36px;opacity:0.3;color:#fd7e14;"><i class="fa fa-comments"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-lg-4 col-sm-6">
        <div class="card">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <p class="mb-1 text-muted">Rata-rata Rating</p>
                    <h3 class="mb-0">
                        <i class="fa fa-star" style="color:#f5a623;font-size:20px;"></i>
                        {{ $stats['avg_rating'] }}
                    </h3>
                </div>
                <div style="font-size:36px;opacity:0.3;color:#f5a623;"><i class="fa fa-star"></i></div>
            </div>
        </div>
    </div>
</div>

<!-- Chart Row -->
<div class="row">
    <div class="col-xl-8 col-lg-8">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Revenue Bulanan {{ now()->year }}</h4>
            </div>
            <div class="card-body">
                <canvas id="revenueChart" height="120"></canvas>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-lg-4">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Status Transaksi</h4>
            </div>
            <div class="card-body">
                <canvas id="statusChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- User Map -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Peta Sebaran User</h4>
            </div>
            <div class="card-body">
                <div id="userMap"></div>
            </div>
        </div>
    </div>
</div>

<!-- Popular Courses & Recent Transactions -->
<div class="row">
    <div class="col-xl-4 col-lg-5">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Kursus Terpopuler</h4>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Course</th>
                                <th>Pembelian</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($popularCourses as $course)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($course->title, 30) }}</td>
                                <td><span class="badge badge-primary">{{ $course->purchase_count }}</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-center text-muted">Belum ada data.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-8 col-lg-7">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Transaksi Terbaru</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-responsive-sm" id="recentTransactions">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Course</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentTransactions as $trx)
                            <tr>
                                <td>{{ $trx->user->name ?? '-' }}</td>
                                <td>{{ $trx->course->title ?? '-' }}</td>
                                <td>Rp {{ number_format($trx->grand_total, 0, ',', '.') }}</td>
                                <td>
                                    @php
                                        $status = $trx->payment->status ?? '-';
                                        $badgeClass = match($status) {
                                            'success' => 'badge-success',
                                            'pending' => 'badge-warning',
                                            'failed' => 'badge-danger',
                                            default => 'badge-light',
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">{{ $status }}</span>
                                </td>
                                <td>{{ $trx->date->format('d M Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('focus/vendor/chart.js/Chart.bundle.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@0.7.0"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
$(document).ready(function(){
    $('#recentTransactions').DataTable({
        paging: false, searching: false, info: false, ordering: true
    });

    // Revenue Chart (Line)
    var revenueCtx = document.getElementById('revenueChart').getContext('2d');
    var gradient = revenueCtx.createLinearGradient(0, 0, 0, 300);
    gradient.addColorStop(0, 'rgba(0, 190, 207, 0.3)');
    gradient.addColorStop(1, 'rgba(0, 190, 207, 0.02)');

    new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($revenueLabels) !!},
            datasets: [{
                label: 'Revenue (Rp)',
                data: {!! json_encode($revenueData) !!},
                backgroundColor: gradient,
                borderColor: 'rgba(0, 190, 207, 1)',
                borderWidth: 2,
                pointBackgroundColor: 'rgba(0, 190, 207, 1)',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 5,
                pointHoverRadius: 7,
                fill: true,
                lineTension: 0.3
            }]
        },
        options: {
            responsive: true,
            legend: {
                display: true,
                position: 'top',
                labels: { fontColor: '#333', fontSize: 13 }
            },
            plugins: {
                datalabels: {
                    anchor: 'end',
                    align: 'top',
                    color: '#333',
                    font: { size: 11, weight: 'bold' },
                    formatter: function(value) {
                        if (value === 0) return '';
                        if (value >= 1000000) return (value/1000000).toFixed(1) + 'jt';
                        if (value >= 1000) return (value/1000).toFixed(0) + 'rb';
                        return value;
                    }
                }
            },
            scales: {
                yAxes: [{
                    ticks: {
                        beginAtZero: true,
                        callback: function(value) {
                            if (value >= 1000000) return 'Rp ' + (value/1000000).toFixed(1) + 'jt';
                            if (value >= 1000) return 'Rp ' + (value/1000).toFixed(0) + 'rb';
                            return 'Rp ' + value;
                        }
                    }
                }]
            },
            tooltips: {
                callbacks: {
                    label: function(item) {
                        return 'Rp ' + new Intl.NumberFormat('id-ID').format(item.yLabel);
                    }
                }
            }
        }
    });

    // Status Chart (Doughnut)
    var statusCtx = document.getElementById('statusChart').getContext('2d');
    var statusColors = {
        'success': '#2bc155',
        'pending': '#ffbc11',
        'failed': '#f35757',
        'expired': '#6c757d'
    };
    var sLabels = {!! json_encode($statusLabels) !!};
    var sColors = sLabels.map(function(s){ return statusColors[s] || '#aaa'; });
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: sLabels.map(function(s){ return s.charAt(0).toUpperCase() + s.slice(1); }),
            datasets: [{
                data: {!! json_encode($statusData) !!},
                backgroundColor: sColors
            }]
        },
        options: {
            responsive: true,
            legend: { position: 'bottom' },
            plugins: { datalabels: { display: false } }
        }
    });

    // Leaflet Map
    var map = L.map('userMap').setView([-2.5, 118], 5);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 18
    }).addTo(map);

    var cityData = {!! json_encode($usersByCity) !!};
    cityData.forEach(function(city) {
        var marker = L.circleMarker([city.lat, city.lng], {
            radius: Math.min(8 + city.count * 2, 30),
            fillColor: '#00BECF',
            color: '#008a96',
            weight: 2,
            opacity: 1,
            fillOpacity: 0.7
        }).addTo(map);
        marker.bindPopup('<strong>' + city.name + '</strong><br>' + city.count + ' user');
    });

    // Fix map render issue in tab/hidden container
    setTimeout(function(){ map.invalidateSize(); }, 300);

    // Online Users polling
    function fetchOnlineUsers() {
        $.get('/admin/api/online-users', function(data) {
            $('#onlineCount').text(data.count);
        });
    }
    fetchOnlineUsers();
    setInterval(fetchOnlineUsers, 10000);
});
</script>
@endpush
