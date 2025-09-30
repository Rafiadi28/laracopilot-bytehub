@extends('layouts.admin')

@section('title', 'Dashboard - E-Rapot SMK')
@section('page-title', 'Dashboard')
@section('page-description', 'Ringkasan data dan aktivitas sistem E-Rapot SMK')

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Siswa -->
    <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-2xl p-6 text-white shadow-lg hover:shadow-xl transition-all duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-blue-100 text-sm font-medium">Total Siswa</p>
                <p class="text-3xl font-bold">{{ number_format($stats['total_siswa']) }}</p>
                <p class="text-blue-100 text-sm mt-1">
                    <i class="fas fa-arrow-up mr-1"></i>+5.2% dari bulan lalu
                </p>
            </div>
            <div class="w-16 h-16 bg-white/20 rounded-xl flex items-center justify-center">
                <i class="fas fa-user-graduate text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Total Guru -->
    <div class="bg-gradient-to-r from-emerald-500 to-emerald-600 rounded-2xl p-6 text-white shadow-lg hover:shadow-xl transition-all duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-emerald-100 text-sm font-medium">Total Guru</p>
                <p class="text-3xl font-bold">{{ $stats['total_guru'] }}</p>
                <p class="text-emerald-100 text-sm mt-1">
                    <i class="fas fa-users mr-1"></i>Tenaga Pendidik
                </p>
            </div>
            <div class="w-16 h-16 bg-white/20 rounded-xl flex items-center justify-center">
                <i class="fas fa-chalkboard-teacher text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Total Kelas -->
    <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-2xl p-6 text-white shadow-lg hover:shadow-xl transition-all duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-purple-100 text-sm font-medium">Total Kelas</p>
                <p class="text-3xl font-bold">{{ $stats['total_kelas'] }}</p>
                <p class="text-purple-100 text-sm mt-1">
                    <i class="fas fa-door-open mr-1"></i>4 Program Keahlian
                </p>
            </div>
            <div class="w-16 h-16 bg-white/20 rounded-xl flex items-center justify-center">
                <i class="fas fa-school text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Mata Pelajaran -->
    <div class="bg-gradient-to-r from-orange-500 to-orange-600 rounded-2xl p-6 text-white shadow-lg hover:shadow-xl transition-all duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-orange-100 text-sm font-medium">Mata Pelajaran</p>
                <p class="text-3xl font-bold">{{ $stats['total_mapel'] }}</p>
                <p class="text-orange-100 text-sm mt-1">
                    <i class="fas fa-book mr-1"></i>Aktif Semester Ini
                </p>
            </div>
            <div class="w-16 h-16 bg-white/20 rounded-xl flex items-center justify-center">
                <i class="fas fa-books text-2xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Academic Performance Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Siswa Lulus -->
    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-slate-600 text-sm font-medium">Siswa Lulus</p>
                <p class="text-3xl font-bold text-slate-800">{{ $stats['siswa_lulus'] }}</p>
                <p class="text-green-600 text-sm mt-1">
                    <i class="fas fa-graduation-cap mr-1"></i>Tahun 2024
                </p>
            </div>
            <div class="w-16 h-16 bg-green-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-certificate text-green-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Tingkat Kelulusan -->
    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-slate-600 text-sm font-medium">Tingkat Kelulusan</p>
                <p class="text-3xl font-bold text-slate-800">{{ $stats['tingkat_kelulusan'] }}%</p>
                <p class="text-green-600 text-sm mt-1">
                    <i class="fas fa-arrow-up mr-1"></i>Excellent
                </p>
            </div>
            <div class="w-16 h-16 bg-blue-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-chart-line text-blue-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Nilai Rata-rata -->
    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-slate-600 text-sm font-medium">Nilai Rata-rata</p>
                <p class="text-3xl font-bold text-slate-800">{{ $stats['nilai_rata_rata'] }}</p>
                <p class="text-blue-600 text-sm mt-1">
                    <i class="fas fa-star mr-1"></i>Semua Jurusan
                </p>
            </div>
            <div class="w-16 h-16 bg-yellow-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-medal text-yellow-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Siswa PKL -->
    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-slate-600 text-sm font-medium">Siswa PKL</p>
                <p class="text-3xl font-bold text-slate-800">{{ $stats['siswa_pkl'] }}</p>
                <p class="text-purple-600 text-sm mt-1">
                    <i class="fas fa-briefcase mr-1"></i>Sedang Aktif
                </p>
            </div>
            <div class="w-16 h-16 bg-purple-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-industry text-purple-600 text-2xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
    <!-- Nilai per Jurusan Chart -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
        <h3 class="text-lg font-semibold text-slate-800 mb-4">Rata-rata Nilai per Program Keahlian</h3>
        <div class="w-full overflow-x-auto">
            <div style="width: 500px; height: 300px; min-width: 500px;">
                <canvas id="nilaiJurusanChart" width="500" height="300"></canvas>
            </div>
        </div>
        <p class="text-sm text-slate-500 mt-4">*Grafik menampilkan rata-rata nilai semester ganjil 2024/2025</p>
    </div>

    <!-- Kehadiran Bulanan Chart -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
        <h3 class="text-lg font-semibold text-slate-800 mb-4">Tingkat Kehadiran Bulanan</h3>
        <div class="w-full overflow-x-auto">
            <div style="width: 500px; height: 300px; min-width: 500px;">
                <canvas id="kehadiranChart" width="500" height="300"></canvas>
            </div>
        </div>
        <p class="text-sm text-slate-500 mt-4">*Data kehadiran siswa dalam 6 bulan terakhir</p>
    </div>
</div>

<!-- Distribusi Nilai Chart -->
<div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6 mb-8">
    <h3 class="text-lg font-semibold text-slate-800 mb-4">Distribusi Nilai Siswa</h3>
    <div class="w-full overflow-x-auto">
        <div style="width: 800px; height: 400px; min-width: 800px;">
            <canvas id="distribusiNilaiChart" width="800" height="400"></canvas>
        </div>
    </div>
    <p class="text-sm text-slate-500 mt-4">*Distribusi nilai berdasarkan rentang predikat A, B, C, D, E</p>
</div>

<!-- Recent Activities -->
<div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-semibold text-slate-800">Aktivitas Terbaru</h3>
        <button class="text-blue-600 hover:text-blue-700 font-medium text-sm">Lihat Semua</button>
    </div>
    
    <div class="space-y-4">
        @foreach($recentActivities as $activity)
        <div class="flex items-start space-x-4 p-4 bg-slate-50 rounded-xl hover:bg-slate-100 transition-colors duration-200">
            <div class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0
                @if($activity['type'] == 'nilai') bg-blue-100 text-blue-600
                @elseif($activity['type'] == 'rapor') bg-green-100 text-green-600
                @elseif($activity['type'] == 'backup') bg-purple-100 text-purple-600
                @else bg-orange-100 text-orange-600 @endif">
                @if($activity['type'] == 'nilai')
                    <i class="fas fa-clipboard-list"></i>
                @elseif($activity['type'] == 'rapor')
                    <i class="fas fa-file-pdf"></i>
                @elseif($activity['type'] == 'backup')
                    <i class="fas fa-database"></i>
                @else
                    <i class="fas fa-user-plus"></i>
                @endif
            </div>
            <div class="flex-1">
                <p class="text-slate-800 font-medium">{{ $activity['description'] }}</p>
                <div class="flex items-center space-x-4 mt-1">
                    <span class="text-sm text-slate-600">{{ $activity['user'] }}</span>
                    <span class="text-sm text-slate-500">{{ $activity['time'] }}</span>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Charts Script -->
<script>
$(document).ready(function() {
    // Nilai per Jurusan Chart
    const nilaiCtx = document.getElementById('nilaiJurusanChart').getContext('2d');
    new Chart(nilaiCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartData['nilai_per_jurusan']['labels']) !!},
            datasets: [{
                label: 'Rata-rata Nilai',
                data: {!! json_encode($chartData['nilai_per_jurusan']['data']) !!},
                backgroundColor: [
                    'rgba(59, 130, 246, 0.8)',
                    'rgba(16, 185, 129, 0.8)',
                    'rgba(139, 92, 246, 0.8)',
                    'rgba(245, 158, 11, 0.8)'
                ],
                borderColor: [
                    'rgb(59, 130, 246)',
                    'rgb(16, 185, 129)',
                    'rgb(139, 92, 246)',
                    'rgb(245, 158, 11)'
                ],
                borderWidth: 2,
                borderRadius: 8
            }]
        },
        options: {
            responsive: false,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    ticks: {
                        callback: function(value) {
                            return value + '%';
                        }
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });

    // Kehadiran Chart
    const kehadiranCtx = document.getElementById('kehadiranChart').getContext('2d');
    new Chart(kehadiranCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartData['kehadiran_bulanan']['labels']) !!},
            datasets: [{
                label: 'Tingkat Kehadiran',
                data: {!! json_encode($chartData['kehadiran_bulanan']['data']) !!},
                borderColor: 'rgb(16, 185, 129)',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: 'rgb(16, 185, 129)',
                pointBorderColor: 'white',
                pointBorderWidth: 2,
                pointRadius: 6
            }]
        },
        options: {
            responsive: false,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    ticks: {
                        callback: function(value) {
                            return value + '%';
                        }
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });

    // Distribusi Nilai Chart
    const distribusiCtx = document.getElementById('distribusiNilaiChart').getContext('2d');
    new Chart(distribusiCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($chartData['distribusi_nilai']['labels']) !!},
            datasets: [{
                data: {!! json_encode($chartData['distribusi_nilai']['data']) !!},
                backgroundColor: [
                    'rgba(34, 197, 94, 0.8)',
                    'rgba(59, 130, 246, 0.8)',
                    'rgba(245, 158, 11, 0.8)',
                    'rgba(239, 68, 68, 0.8)',
                    'rgba(107, 114, 128, 0.8)'
                ],
                borderColor: [
                    'rgb(34, 197, 94)',
                    'rgb(59, 130, 246)',
                    'rgb(245, 158, 11)',
                    'rgb(239, 68, 68)',
                    'rgb(107, 114, 128)'
                ],
                borderWidth: 2
            }]
        },
        options: {
            responsive: false,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right'
                }
            }
        }
    });
});
</script>
@endsection