@extends('layouts.app')

@section('title', 'E-Rapot SMK - Sistem Penilaian Digital Terintegrasi')

@section('content')
<!-- Hero Section -->
<section class="relative min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-900 via-indigo-900 to-blue-900 overflow-hidden">
    <!-- Background Elements -->
    <div class="absolute inset-0 bg-black/30"></div>
    <div class="absolute inset-0">
        <div class="absolute top-20 left-10 w-72 h-72 bg-blue-500/10 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-purple-500/10 rounded-full blur-3xl animate-pulse delay-1000"></div>
    </div>

    <div class="relative z-10 text-center text-white max-w-6xl mx-auto px-4">
        <!-- School Logo/Icon -->
        <div class="mb-8">
            <div class="w-24 h-24 bg-gradient-to-r from-yellow-400 to-orange-500 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-2xl">
                <i class="fas fa-graduation-cap text-white text-4xl"></i>
            </div>
        </div>

        <h1 class="text-5xl md:text-7xl font-bold mb-6 bg-clip-text text-transparent bg-gradient-to-r from-white via-blue-100 to-indigo-200">
            {{ $schoolData['name'] }}
        </h1>
        <p class="text-xl md:text-2xl mb-4 text-blue-100">
            Sistem Penilaian Digital E-Rapot SMK
        </p>
        <p class="text-lg mb-8 text-blue-200 max-w-3xl mx-auto">
            Membangun generasi unggul yang siap menghadapi tantangan industri 4.0 dengan pendidikan berkualitas tinggi dan berbasis teknologi terdepan
        </p>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center mb-8">
            <a href="#jurusan" class="bg-gradient-to-r from-orange-500 to-red-600 hover:from-orange-600 hover:to-red-700 text-white px-8 py-4 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                <i class="fas fa-graduation-cap mr-2"></i>Lihat Program Keahlian
            </a>
            <a href="{{ route('admin.login') }}" class="bg-white/20 backdrop-blur-md border border-white/30 text-white px-8 py-4 rounded-xl font-semibold hover:bg-white/30 transition-all duration-300">
                <i class="fas fa-user-shield mr-2"></i>Login E-Rapot
            </a>
        </div>

        <!-- School Stats -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 max-w-3xl mx-auto">
            <div class="bg-white/10 backdrop-blur-md rounded-xl p-4 border border-white/20">
                <div class="text-2xl font-bold">{{ $schoolData['established'] }}</div>
                <div class="text-sm text-blue-200">Tahun Berdiri</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-xl p-4 border border-white/20">
                <div class="text-2xl font-bold">{{ $schoolData['accreditation'] }}</div>
                <div class="text-sm text-blue-200">Akreditasi</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-xl p-4 border border-white/20">
                <div class="text-2xl font-bold">4</div>
                <div class="text-sm text-blue-200">Program Keahlian</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-xl p-4 border border-white/20">
                <div class="text-2xl font-bold">847</div>
                <div class="text-sm text-blue-200">Total Siswa</div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="tentang" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-slate-800 mb-4">Tentang Sekolah</h2>
            <p class="text-xl text-slate-600 max-w-3xl mx-auto">
                SMK Nusantara Teknologi adalah sekolah kejuruan terdepan yang berkomitmen menghasilkan lulusan berkualitas dan siap kerja
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <div class="space-y-6">
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-award text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold text-slate-800 mb-2">Akreditasi A</h3>
                            <p class="text-slate-600">Mendapat pengakuan kualitas pendidikan terbaik dari Badan Akreditasi Nasional</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-users text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold text-slate-800 mb-2">Tenaga Pendidik Profesional</h3>
                            <p class="text-slate-600">42 guru berpengalaman dan berkualifikasi S1/S2 di bidangnya masing-masing</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-violet-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-laptop text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold text-slate-800 mb-2">Fasilitas Modern</h3>
                            <p class="text-slate-600">Dilengkapi laboratorium komputer, workshop, dan fasilitas praktik industri terkini</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-red-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-handshake text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold text-slate-800 mb-2">Kerjasama Industri</h3>
                            <p class="text-slate-600">Partnership dengan 50+ perusahaan untuk program PKL dan penyaluran kerja</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <!-- School Info Cards -->
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl p-6 border border-blue-100">
                    <h4 class="font-semibold text-slate-800 mb-4">Informasi Sekolah</h4>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-slate-600">NPSN</span>
                            <span class="font-medium">{{ $schoolData['npsn'] }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-600">Status</span>
                            <span class="font-medium">Swasta</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-600">Akreditasi</span>
                            <span class="font-medium bg-green-100 text-green-800 px-2 py-1 rounded-full text-sm">{{ $schoolData['accreditation'] }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-600">Tahun Berdiri</span>
                            <span class="font-medium">{{ $schoolData['established'] }}</span>
                        </div>
                    </div>
                </div>

                <!-- Contact Info -->
                <div class="bg-gradient-to-r from-emerald-50 to-teal-50 rounded-2xl p-6 border border-emerald-100">
                    <h4 class="font-semibold text-slate-800 mb-4">Kontak Informasi</h4>
                    <div class="space-y-3">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-map-marker-alt text-emerald-600"></i>
                            <span class="text-slate-600">{{ $schoolData['address'] }}</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-phone text-emerald-600"></i>
                            <span class="text-slate-600">{{ $schoolData['phone'] }}</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-envelope text-emerald-600"></i>
                            <span class="text-slate-600">{{ $schoolData['email'] }}</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-globe text-emerald-600"></i>
                            <span class="text-slate-600">{{ $schoolData['website'] }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Programs Section -->
<section id="jurusan" class="py-20 bg-gradient-to-br from-slate-50 to-blue-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-slate-800 mb-4">Program Keahlian</h2>
            <p class="text-xl text-slate-600 max-w-3xl mx-auto">
                Pilih program keahlian yang sesuai dengan minat dan bakatmu untuk masa depan yang cerah
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($programs as $program)
            <div class="group bg-white/90 backdrop-blur-md rounded-3xl p-8 shadow-xl hover:shadow-2xl transition-all duration-500 hover:-translate-y-3 border border-white/50">
                <div class="text-center">
                    <!-- Program Icon -->
                    <div class="w-20 h-20 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        @if($program['icon'] == 'laptop-code')
                            <i class="fas fa-laptop-code text-white text-2xl"></i>
                        @elseif($program['icon'] == 'building')
                            <i class="fas fa-building text-white text-2xl"></i>
                        @elseif($program['icon'] == 'motorcycle')
                            <i class="fas fa-motorcycle text-white text-2xl"></i>
                        @elseif($program['icon'] == 'calculator')
                            <i class="fas fa-calculator text-white text-2xl"></i>
                        @endif
                    </div>

                    <h3 class="text-xl font-bold text-slate-800 mb-2">{{ $program['code'] }}</h3>
                    <h4 class="text-lg font-semibold text-slate-700 mb-4">{{ $program['name'] }}</h4>
                    <p class="text-slate-600 mb-6 leading-relaxed">{{ $program['description'] }}</p>
                    
                    <!-- Career Prospects -->
                    <div class="mb-6">
                        <h5 class="font-semibold text-slate-800 mb-3">Prospek Karir:</h5>
                        <div class="flex flex-wrap gap-2">
                            @foreach(array_slice($program['career_prospects'], 0, 2) as $career)
                            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">{{ $career }}</span>
                            @endforeach
                            @if(count($program['career_prospects']) > 2)
                            <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-sm">+{{ count($program['career_prospects']) - 2 }} lainnya</span>
                            @endif
                        </div>
                    </div>

                    <button class="w-full bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl">
                        <i class="fas fa-info-circle mr-2"></i>Pelajari Lebih Lanjut
                    </button>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Facilities Section -->
<section id="fasilitas" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-slate-800 mb-4">Fasilitas Unggulan</h2>
            <p class="text-xl text-slate-600 max-w-3xl mx-auto">
                Fasilitas modern dan lengkap untuk mendukung proses pembelajaran yang optimal
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($facilities as $index => $facility)
            <div class="bg-gradient-to-br from-slate-50 to-blue-50 rounded-2xl p-6 border border-slate-100 hover:shadow-lg transition-all duration-300">
                <div class="flex items-start space-x-4">
                    <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-600 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-check text-white"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-800 mb-2">Fasilitas {{ $index + 1 }}</h3>
                        <p class="text-slate-600">{{ $facility }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Achievements Section -->
<section class="py-20 bg-gradient-to-br from-slate-50 to-blue-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-slate-800 mb-4">Prestasi Terbaru</h2>
            <p class="text-xl text-slate-600 max-w-3xl mx-auto">
                Pencapaian membanggakan yang diraih siswa dan sekolah dalam berbagai kompetisi
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach($achievements as $achievement)
            <div class="bg-white/90 backdrop-blur-md rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 border border-white/50">
                <div class="flex items-start space-x-6">
                    <div class="w-16 h-16 bg-gradient-to-r from-yellow-400 to-orange-500 rounded-2xl flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-trophy text-white text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-3">
                            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">{{ $achievement['year'] }}</span>
                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">{{ $achievement['level'] }}</span>
                        </div>
                        <h3 class="text-xl font-semibold text-slate-800 mb-2">{{ $achievement['title'] }}</h3>
                        <p class="text-slate-600">Pencapaian membanggakan yang menunjukkan kualitas pendidikan dan dedikasi siswa-siswi SMK Nusantara Teknologi.</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA Section -->
<section id="kontak" class="py-20 bg-gradient-to-r from-blue-600 to-indigo-700">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="text-4xl font-bold text-white mb-4">Siap Bergabung dengan Kami?</h2>
        <p class="text-xl text-blue-100 mb-8 max-w-2xl mx-auto">
            Wujudkan impianmu bersama SMK Nusantara Teknologi. Dapatkan pendidikan berkualitas dan masa depan yang cerah!
        </p>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="#" class="bg-gradient-to-r from-orange-500 to-red-600 hover:from-orange-600 hover:to-red-700 text-white px-8 py-4 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                <i class="fas fa-file-alt mr-2"></i>Daftar Sekarang
            </a>
            <a href="{{ route('admin.login') }}" class="bg-white/20 backdrop-blur-md border border-white/30 text-white px-8 py-4 rounded-xl font-semibold hover:bg-white/30 transition-all duration-300">
                <i class="fas fa-user-shield mr-2"></i>Akses E-Rapot
            </a>
        </div>

        <!-- Contact Info -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-12">
            <div class="bg-white/10 backdrop-blur-md rounded-xl p-6 border border-white/20">
                <i class="fas fa-phone text-2xl text-white mb-3"></i>
                <h3 class="font-semibold text-white mb-2">Telepon</h3>
                <p class="text-blue-100">{{ $schoolData['phone'] }}</p>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-xl p-6 border border-white/20">
                <i class="fas fa-envelope text-2xl text-white mb-3"></i>
                <h3 class="font-semibold text-white mb-2">Email</h3>
                <p class="text-blue-100">{{ $schoolData['email'] }}</p>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-xl p-6 border border-white/20">
                <i class="fas fa-globe text-2xl text-white mb-3"></i>
                <h3 class="font-semibold text-white mb-2">Website</h3>
                <p class="text-blue-100">{{ $schoolData['website'] }}</p>
            </div>
        </div>
    </div>
</section>
@endsection