@extends('layouts.admin')

@section('title', 'Data Siswa - E-Rapot SMK')
@section('page-title', 'Data Siswa')
@section('page-description', 'Kelola data siswa SMK Nusantara Teknologi')

@section('content')
<!-- Action Buttons -->
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div class="flex flex-wrap gap-3">
        <button class="bg-gradient-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl">
            <i class="fas fa-plus mr-2"></i>Tambah Siswa
        </button>
        <button class="bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl">
            <i class="fas fa-file-excel mr-2"></i>Import Excel
        </button>
        <button class="bg-gradient-to-r from-orange-500 to-red-600 hover:from-orange-600 hover:to-red-700 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl">
            <i class="fas fa-download mr-2"></i>Export Data
        </button>
    </div>
    
    <!-- Search and Filter -->
    <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
        <select class="px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">Semua Jurusan</option>
            <option value="RPL">RPL</option>
            <option value="MP">MP</option>
            <option value="TSM">TSM</option>
            <option value="AKL">AKL</option>
        </select>
        <select class="px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">Semua Kelas</option>
            <option value="X">Kelas X</option>
            <option value="XI">Kelas XI</option>
            <option value="XII">Kelas XII</option>
        </select>
        <div class="relative">
            <input type="text" placeholder="Cari siswa..." 
                   class="px-4 py-3 pl-12 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 w-full sm:w-64">
            <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-400"></i>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-2xl p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-blue-100 text-sm font-medium">Total Siswa</p>
                <p class="text-3xl font-bold">847</p>
            </div>
            <i class="fas fa-user-graduate text-2xl opacity-80"></i>
        </div>
    </div>
    
    <div class="bg-gradient-to-r from-green-500 to-emerald-600 rounded-2xl p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-green-100 text-sm font-medium">Siswa Aktif</p>
                <p class="text-3xl font-bold">832</p>
            </div>
            <i class="fas fa-user-check text-2xl opacity-80"></i>
        </div>
    </div>
    
    <div class="bg-gradient-to-r from-orange-500 to-red-600 rounded-2xl p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-orange-100 text-sm font-medium">Siswa PKL</p>
                <p class="text-3xl font-bold">156</p>
            </div>
            <i class="fas fa-briefcase text-2xl opacity-80"></i>
        </div>
    </div>
    
    <div class="bg-gradient-to-r from-purple-500 to-violet-600 rounded-2xl p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-purple-100 text-sm font-medium">Lulusan 2024</p>
                <p class="text-3xl font-bold">234</p>
            </div>
            <i class="fas fa-graduation-cap text-2xl opacity-80"></i>
        </div>
    </div>
</div>

<!-- Students Table -->
<div class="bg-white rounded-2xl shadow-lg border border-slate-100">
    <div class="p-6 border-b border-slate-200">
        <h3 class="text-xl font-semibold text-slate-800">Daftar Siswa</h3>
        <p class="text-slate-600 mt-1">Kelola data siswa SMK Nusantara Teknologi</p>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">
                        <input type="checkbox" class="rounded border-slate-300">
                    </th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Siswa</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">NIS/NISN</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Kelas</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Program</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Kontak</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @foreach($siswaData as $siswa)
                <tr class="hover:bg-slate-50 transition-colors duration-200">
                    <td class="px-6 py-4">
                        <input type="checkbox" class="rounded border-slate-300">
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-gradient-to-r from-blue-400 to-indigo-500 rounded-full flex items-center justify-center">
                                <span class="text-white font-semibold text-sm">
                                    {{ substr($siswa['nama'], 0, 1) }}{{ substr(explode(' ', $siswa['nama'])[1] ?? '', 0, 1) }}
                                </span>
                            </div>
                            <div>
                                <p class="font-semibold text-slate-800">{{ $siswa['nama'] }}</p>
                                <p class="text-sm text-slate-600">{{ $siswa['jenis_kelamin'] }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm">
                            <p class="font-medium text-slate-800">{{ $siswa['nis'] }}</p>
                            <p class="text-slate-600">{{ $siswa['nisn'] }}</p>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">
                            {{ $siswa['kelas'] }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="bg-gradient-to-r from-purple-100 to-violet-100 text-purple-800 px-3 py-1 rounded-full text-sm font-medium">
                            {{ $siswa['jurusan'] }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm">
                            <p class="text-slate-800">{{ $siswa['no_hp'] }}</p>
                            <p class="text-slate-600">{{ $siswa['email'] }}</p>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">
                            {{ $siswa['status'] }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-2">
                            <button class="text-blue-600 hover:text-blue-700 p-2 hover:bg-blue-50 rounded-lg transition-colors" title="Lihat Detail">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="text-emerald-600 hover:text-emerald-700 p-2 hover:bg-emerald-50 rounded-lg transition-colors" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="text-orange-600 hover:text-orange-700 p-2 hover:bg-orange-50 rounded-lg transition-colors" title="Nilai">
                                <i class="fas fa-clipboard-list"></i>
                            </button>
                            <button class="text-red-600 hover:text-red-700 p-2 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div class="px-6 py-4 border-t border-slate-200">
        <div class="flex items-center justify-between">
            <div class="text-sm text-slate-600">
                Menampilkan 1-4 dari 847 siswa
            </div>
            <div class="flex items-center space-x-2">
                <button class="px-3 py-2 border border-slate-300 rounded-lg text-sm hover:bg-slate-50 transition-colors">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="px-3 py-2 bg-blue-600 text-white rounded-lg text-sm">1</button>
                <button class="px-3 py-2 border border-slate-300 rounded-lg text-sm hover:bg-slate-50 transition-colors">2</button>
                <button class="px-3 py-2 border border-slate-300 rounded-lg text-sm hover:bg-slate-50 transition-colors">3</button>
                <button class="px-3 py-2 border border-slate-300 rounded-lg text-sm hover:bg-slate-50 transition-colors">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Student Detail Modal (Hidden by default) -->
<div id="studentModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6 border-b border-slate-200">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-semibold text-slate-800">Detail Siswa</h3>
                <button id="closeModal" class="text-slate-400 hover:text-slate-600 p-2">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Student photo placeholder -->
                <div class="text-center">
                    <div class="w-32 h-32 bg-gradient-to-r from-blue-400 to-indigo-500 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-user text-white text-4xl"></i>
                    </div>
                    <h4 class="text-lg font-semibold text-slate-800">Ahmad Rizki Pratama</h4>
                    <p class="text-slate-600">XI RPL 1</p>
                </div>
                
                <!-- Student details -->
                <div class="space-y-4">
                    <div>
                        <label class="text-sm font-medium text-slate-600">NIS / NISN</label>
                        <p class="text-slate-800">2024001 / 1234567890</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-slate-600">Program Keahlian</label>
                        <p class="text-slate-800">Rekayasa Perangkat Lunak</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-slate-600">Tempat, Tanggal Lahir</label>
                        <p class="text-slate-800">Jakarta, 15 Mei 2007</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-slate-600">Alamat</label>
                        <p class="text-slate-800">Jl. Merdeka No. 123, Jakarta Selatan</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-slate-600">Nama Orang Tua</label>
                        <p class="text-slate-800">Budi Pratama</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Show modal when view button is clicked
    $('.fa-eye').closest('button').click(function() {
        $('#studentModal').removeClass('hidden');
    });
    
    // Hide modal when close button or backdrop is clicked
    $('#closeModal, #studentModal').click(function(e) {
        if (e.target === this) {
            $('#studentModal').addClass('hidden');
        }
    });
    
    // Select all checkbox functionality
    $('thead input[type="checkbox"]').change(function() {
        $('tbody input[type="checkbox"]').prop('checked', $(this).prop('checked'));
    });
    
    // Search functionality (placeholder)
    $('input[placeholder="Cari siswa..."]').on('input', function() {
        const searchTerm = $(this).val().toLowerCase();
        // In real implementation, this would filter the table rows
        console.log('Searching for:', searchTerm);
    });
});
</script>
@endsection