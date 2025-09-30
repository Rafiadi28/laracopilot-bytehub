@extends('layouts.app')

@section('title', '404 - Halaman Tidak Ditemukan')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-50 flex items-center justify-center px-4">
    <div class="text-center max-w-2xl mx-auto">
        <!-- 404 Icon -->
        <div class="mb-8">
            <div class="w-32 h-32 bg-gradient-to-r from-blue-400 to-indigo-500 rounded-full flex items-center justify-center mx-auto mb-6 shadow-2xl">
                <i class="fas fa-graduation-cap text-white text-5xl"></i>
            </div>
        </div>

        <!-- Error Content -->
        <h1 class="text-6xl md:text-8xl font-bold text-slate-800 mb-4">404</h1>
        <h2 class="text-2xl md:text-3xl font-semibold text-slate-600 mb-6">Halaman Tidak Ditemukan</h2>
        <p class="text-lg text-slate-500 mb-8 leading-relaxed">
            Maaf, halaman yang Anda cari tidak dapat ditemukan atau telah dipindahkan. 
            Mari kembali ke sistem E-Rapot SMK yang tepat!
        </p>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row gap-4 justify-center mb-8">
            <a href="/" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 text-white rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                <i class="fas fa-home mr-2"></i>Kembali ke Beranda
            </a>
            <button onclick="history.back()" class="inline-flex items-center px-6 py-3 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 rounded-xl font-semibold transition-all duration-300 shadow-md hover:shadow-lg">
                <i class="fas fa-arrow-left mr-2"></i>Halaman Sebelumnya
            </button>
        </div>

        <!-- Search Box -->
        <div class="max-w-md mx-auto mb-8">
            <div class="relative">
                <input type="text" placeholder="Cari di website E-Rapot..." class="w-full px-4 py-3 pl-12 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <i class="fas fa-search text-slate-400 absolute left-4 top-1/2 transform -translate-y-1/2"></i>
            </div>
        </div>

        <!-- Quick Links -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 max-w-2xl mx-auto">
            <a href="/" class="bg-white/80 backdrop-blur-sm rounded-xl p-4 border border-white/50 hover:bg-white/90 transition-all duration-300">
                <i class="fas fa-home text-blue-600 text-2xl mb-2"></i>
                <h3 class="font-semibold text-slate-800">Beranda</h3>
                <p class="text-sm text-slate-600">Website utama</p>
            </a>
            <a href="{{ route('admin.login') }}" class="bg-white/80 backdrop-blur-sm rounded-xl p-4 border border-white/50 hover:bg-white/90 transition-all duration-300">
                <i class="fas fa-user-shield text-green-600 text-2xl mb-2"></i>
                <h3 class="font-semibold text-slate-800">Login Admin</h3>
                <p class="text-sm text-slate-600">Panel admin</p>
            </a>
            <a href="#kontak" class="bg-white/80 backdrop-blur-sm rounded-xl p-4 border border-white/50 hover:bg-white/90 transition-all duration-300">
                <i class="fas fa-phone text-purple-600 text-2xl mb-2"></i>
                <h3 class="font-semibold text-slate-800">Kontak</h3>
                <p class="text-sm text-slate-600">Hubungi kami</p>
            </a>
        </div>
    </div>
</div>
@endsection