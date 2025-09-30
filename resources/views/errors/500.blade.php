@extends('layouts.app')

@section('title', '500 - Server Error')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-red-50 to-orange-50 flex items-center justify-center px-4">
    <div class="text-center max-w-2xl mx-auto">
        <!-- 500 Icon -->
        <div class="mb-8">
            <div class="w-32 h-32 bg-gradient-to-r from-red-400 to-orange-500 rounded-full flex items-center justify-center mx-auto mb-6 shadow-2xl">
                <i class="fas fa-exclamation-triangle text-white text-5xl"></i>
            </div>
        </div>

        <!-- Error Content -->
        <h1 class="text-6xl md:text-8xl font-bold text-slate-800 mb-4">500</h1>
        <h2 class="text-2xl md:text-3xl font-semibold text-slate-600 mb-6">Server Error</h2>
        <p class="text-lg text-slate-500 mb-8 leading-relaxed">
            Terjadi kesalahan pada server E-Rapot SMK. Tim teknis kami sedang bekerja untuk memperbaiki masalah ini. 
            Mohon coba lagi dalam beberapa saat.
        </p>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row gap-4 justify-center mb-8">
            <button onclick="location.reload()" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-red-500 to-orange-600 hover:from-red-600 hover:to-orange-700 text-white rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                <i class="fas fa-redo mr-2"></i>Coba Lagi
            </button>
            <a href="/" class="inline-flex items-center px-6 py-3 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 rounded-xl font-semibold transition-all duration-300 shadow-md hover:shadow-lg">
                <i class="fas fa-home mr-2"></i>Kembali ke Beranda
            </a>
        </div>

        <!-- Contact Support -->
        <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 border border-white/50 max-w-lg mx-auto">
            <h3 class="text-lg font-semibold text-slate-800 mb-2 flex items-center justify-center">
                <i class="fas fa-headset text-blue-600 mr-2"></i>
                Butuh Bantuan Segera?
            </h3>
            <p class="text-slate-600 mb-4">Hubungi tim teknis E-Rapot SMK jika masalah ini terus berlanjut.</p>
            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                <a href="mailto:support@smknustek.sch.id" class="inline-flex items-center text-blue-600 hover:text-blue-700 font-medium">
                    <i class="fas fa-envelope mr-2"></i>support@smknustek.sch.id
                </a>
                <a href="tel:+622176543210" class="inline-flex items-center text-green-600 hover:text-green-700 font-medium">
                    <i class="fas fa-phone mr-2"></i>(021) 7654-3210
                </a>
            </div>
        </div>

        <!-- Error ID for Technical Support -->
        <div class="mt-8 text-sm text-slate-500">
            <p>Error ID: ERR-{{ date('YmdHis') }}-{{ rand(1000, 9999) }}</p>
            <p>Waktu: {{ date('d/m/Y H:i:s') }} WIB</p>
        </div>
    </div>
</div>
@endsection