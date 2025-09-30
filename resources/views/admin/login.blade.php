@extends('layouts.app')

@section('title', 'Login Admin - E-Rapot SMK')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-900 via-indigo-900 to-purple-900 flex items-center justify-center px-4">
    <div class="max-w-md w-full">
        <!-- Login Card -->
        <div class="bg-white/95 backdrop-blur-lg rounded-3xl shadow-2xl border border-white/20 p-8">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="w-20 h-20 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-user-shield text-white text-2xl"></i>
                </div>
                <h1 class="text-3xl font-bold text-slate-800 mb-2">Login Admin</h1>
                <p class="text-slate-600">E-Rapot SMK Nusantara Teknologi</p>
            </div>

            <!-- Demo Credentials -->
            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-4 mb-6 border border-blue-100">
                <h3 class="font-semibold text-slate-800 mb-3 flex items-center">
                    <i class="fas fa-info-circle text-blue-600 mr-2"></i>
                    Demo Credentials
                </h3>
                <div class="space-y-2 text-sm">
                    @foreach($adminUsers as $user)
                    <div class="flex justify-between items-center bg-white/80 rounded-lg p-2">
                        <div>
                            <span class="font-medium text-slate-700">{{ $user['role'] }}</span><br>
                            <span class="text-slate-600">{{ $user['email'] }}</span>
                        </div>
                        <div class="text-right">
                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">{{ $user['password'] }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Login Form -->
            <form action="/admin/login" method="POST" class="space-y-6">
                @csrf
                
                <!-- Email Field -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">Email</label>
                    <div class="relative">
                        <input type="email" id="email" name="email" required 
                               class="w-full px-4 py-3 pl-12 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                               placeholder="Masukkan email admin">
                        <i class="fas fa-envelope absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-400"></i>
                    </div>
                </div>

                <!-- Password Field -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">Password</label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required 
                               class="w-full px-4 py-3 pl-12 pr-12 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                               placeholder="Masukkan password">
                        <i class="fas fa-lock absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-400"></i>
                        <button type="button" id="togglePassword" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-slate-400 hover:text-slate-600">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <!-- Error Message -->
                @if($errors->has('login'))
                <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>
                        <span class="text-red-700">{{ $errors->first('login') }}</span>
                    </div>
                </div>
                @endif

                <!-- Remember Me -->
                <div class="flex items-center justify-between">
                    <label class="flex items-center">
                        <input type="checkbox" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                        <span class="ml-2 text-sm text-slate-600">Ingat saya</span>
                    </label>
                    <a href="#" class="text-sm text-blue-600 hover:text-blue-700 font-medium">Lupa password?</a>
                </div>

                <!-- Login Button -->
                <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 text-white py-3 px-6 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                    <i class="fas fa-sign-in-alt mr-2"></i>
                    Login ke Dashboard
                </button>
            </form>

            <!-- Footer -->
            <div class="text-center mt-8">
                <p class="text-sm text-slate-600">
                    Kembali ke 
                    <a href="/" class="text-blue-600 hover:text-blue-700 font-medium">Website Utama</a>
                </p>
            </div>
        </div>

        <!-- Additional Info -->
        <div class="text-center mt-6">
            <p class="text-blue-200 text-sm">
                <i class="fas fa-shield-alt mr-1"></i>
                Sistem keamanan terjamin dengan enkripsi tingkat tinggi
            </p>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Toggle password visibility
    $('#togglePassword').click(function() {
        const passwordField = $('#password');
        const icon = $(this).find('i');
        
        if (passwordField.attr('type') === 'password') {
            passwordField.attr('type', 'text');
            icon.removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            passwordField.attr('type', 'password');
            icon.removeClass('fa-eye-slash').addClass('fa-eye');
        }
    });

    // Auto-fill demo credentials when clicked
    $('.bg-white\\/80').click(function() {
        const email = $(this).find('.text-slate-600').text();
        const password = $(this).find('.bg-blue-100').text();
        
        $('#email').val(email);
        $('#password').val(password);
    });

    // Form validation
    $('form').submit(function(e) {
        const email = $('#email').val();
        const password = $('#password').val();
        
        if (!email || !password) {
            e.preventDefault();
            alert('Mohon lengkapi email dan password');
        }
    });
});
</script>
@endsection