<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - E-Rapot SMK')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            900: '#1e3a8a'
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gradient-to-br from-slate-50 to-blue-50 min-h-screen">
    <div class="flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-gradient-to-b from-slate-800 to-slate-900 text-white min-h-screen fixed left-0 top-0 z-40">
            <div class="p-6">
                <!-- Logo -->
                <div class="flex items-center space-x-3 mb-8">
                    <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-graduation-cap text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold">E-Rapot SMK</h2>
                        <p class="text-sm text-slate-300">Admin Panel</p>
                    </div>
                </div>

                <!-- User Info -->
                @if(session('admin_user'))
                <div class="bg-slate-700/50 rounded-xl p-4 mb-6">
                    <div class="flex items-center space-x-3">
                        <img src="{{ session('admin_user.avatar') }}" alt="Avatar" class="w-10 h-10 rounded-full">
                        <div>
                            <p class="font-semibold text-sm">{{ session('admin_user.name') }}</p>
                            <p class="text-xs text-slate-300">{{ session('admin_user.role') }}</p>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Navigation Menu -->
                <nav class="space-y-2">
                    <!-- Dashboard -->
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 text-white {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600' : 'hover:bg-slate-700' }} rounded-lg transition-colors duration-200">
                        <i class="fas fa-tachometer-alt w-5"></i>
                        <span>Dashboard</span>
                    </a>

                    <!-- Data Master -->
                    <div class="pt-4">
                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 px-4">Data Master</p>
                        
                        <a href="{{ route('admin.siswa') }}" class="flex items-center space-x-3 px-4 py-3 text-slate-300 {{ request()->routeIs('admin.siswa') ? 'bg-blue-600 text-white' : 'hover:text-white hover:bg-slate-700' }} rounded-lg transition-colors duration-200">
                            <i class="fas fa-user-graduate w-5"></i>
                            <span>Data Siswa</span>
                        </a>

                        <a href="{{ route('admin.guru') }}" class="flex items-center space-x-3 px-4 py-3 text-slate-300 {{ request()->routeIs('admin.guru') ? 'bg-blue-600 text-white' : 'hover:text-white hover:bg-slate-700' }} rounded-lg transition-colors duration-200">
                            <i class="fas fa-chalkboard-teacher w-5"></i>
                            <span>Data Guru</span>
                        </a>

                        <a href="{{ route('admin.kelas') }}" class="flex items-center space-x-3 px-4 py-3 text-slate-300 {{ request()->routeIs('admin.kelas') ? 'bg-blue-600 text-white' : 'hover:text-white hover:bg-slate-700' }} rounded-lg transition-colors duration-200">
                            <i class="fas fa-door-open w-5"></i>
                            <span>Data Kelas</span>
                        </a>

                        <a href="{{ route('admin.mata-pelajaran') }}" class="flex items-center space-x-3 px-4 py-3 text-slate-300 {{ request()->routeIs('admin.mata-pelajaran') ? 'bg-blue-600 text-white' : 'hover:text-white hover:bg-slate-700' }} rounded-lg transition-colors duration-200">
                            <i class="fas fa-book w-5"></i>
                            <span>Mata Pelajaran</span>
                        </a>

                        <a href="{{ route('admin.jurusan') }}" class="flex items-center space-x-3 px-4 py-3 text-slate-300 {{ request()->routeIs('admin.jurusan') ? 'bg-blue-600 text-white' : 'hover:text-white hover:bg-slate-700' }} rounded-lg transition-colors duration-200">
                            <i class="fas fa-graduation-cap w-5"></i>
                            <span>Program Keahlian</span>
                        </a>
                    </div>

                    <!-- Penilaian -->
                    <div class="pt-4">
                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 px-4">Penilaian</p>
                        
                        <a href="{{ route('admin.nilai-harian') }}" class="flex items-center space-x-3 px-4 py-3 text-slate-300 {{ request()->routeIs('admin.nilai-harian') ? 'bg-blue-600 text-white' : 'hover:text-white hover:bg-slate-700' }} rounded-lg transition-colors duration-200">
                            <i class="fas fa-calendar-day w-5"></i>
                            <span>Nilai Harian</span>
                        </a>

                        <a href="{{ route('admin.nilai-pts') }}" class="flex items-center space-x-3 px-4 py-3 text-slate-300 {{ request()->routeIs('admin.nilai-pts') ? 'bg-blue-600 text-white' : 'hover:text-white hover:bg-slate-700' }} rounded-lg transition-colors duration-200">
                            <i class="fas fa-file-alt w-5"></i>
                            <span>Nilai PTS</span>
                        </a>

                        <a href="#" onclick="alert('Nilai PAS coming soon!')" class="flex items-center space-x-3 px-4 py-3 text-slate-300 hover:text-white hover:bg-slate-700 rounded-lg transition-colors duration-200">
                            <i class="fas fa-clipboard-check w-5"></i>
                            <span>Nilai PAS</span>
                            <span class="ml-auto text-xs bg-orange-500 text-white px-2 py-1 rounded-full">Soon</span>
                        </a>

                        <a href="#" onclick="alert('Nilai PSAT coming soon!')" class="flex items-center space-x-3 px-4 py-3 text-slate-300 hover:text-white hover:bg-slate-700 rounded-lg transition-colors duration-200">
                            <i class="fas fa-award w-5"></i>
                            <span>Nilai PSAT</span>
                            <span class="ml-auto text-xs bg-orange-500 text-white px-2 py-1 rounded-full">Soon</span>
                        </a>

                        <a href="{{ route('admin.nilai-pkl') }}" class="flex items-center space-x-3 px-4 py-3 text-slate-300 {{ request()->routeIs('admin.nilai-pkl') ? 'bg-blue-600 text-white' : 'hover:text-white hover:bg-slate-700' }} rounded-lg transition-colors duration-200">
                            <i class="fas fa-briefcase w-5"></i>
                            <span>Nilai PKL</span>
                        </a>

                        <a href="{{ route('admin.nilai-p5') }}" class="flex items-center space-x-3 px-4 py-3 text-slate-300 {{ request()->routeIs('admin.nilai-p5') ? 'bg-blue-600 text-white' : 'hover:text-white hover:bg-slate-700' }} rounded-lg transition-colors duration-200">
                            <i class="fas fa-project-diagram w-5"></i>
                            <span>Projek P5</span>
                        </a>

                        <a href="{{ route('admin.nilai-ekstra') }}" class="flex items-center space-x-3 px-4 py-3 text-slate-300 {{ request()->routeIs('admin.nilai-ekstra') ? 'bg-blue-600 text-white' : 'hover:text-white hover:bg-slate-700' }} rounded-lg transition-colors duration-200">
                            <i class="fas fa-trophy w-5"></i>
                            <span>Ekstrakurikuler</span>
                        </a>
                    </div>

                    <!-- Kurikulum -->
                    <div class="pt-4">
                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 px-4">Kurikulum</p>
                        
                        <a href="{{ route('admin.tp-atp') }}" class="flex items-center space-x-3 px-4 py-3 text-slate-300 {{ request()->routeIs('admin.tp-atp') ? 'bg-blue-600 text-white' : 'hover:text-white hover:bg-slate-700' }} rounded-lg transition-colors duration-200">
                            <i class="fas fa-list-ol w-5"></i>
                            <span>TP/ATP</span>
                        </a>

                        <a href="{{ route('admin.deskripsi') }}" class="flex items-center space-x-3 px-4 py-3 text-slate-300 {{ request()->routeIs('admin.deskripsi') ? 'bg-blue-600 text-white' : 'hover:text-white hover:bg-slate-700' }} rounded-lg transition-colors duration-200">
                            <i class="fas fa-comment-alt w-5"></i>
                            <span>Deskripsi Nilai</span>
                        </a>
                    </div>

                    <!-- Rapor -->
                    <div class="pt-4">
                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 px-4">Rapor</p>
                        
                        <a href="#" onclick="alert('Preview Rapor coming soon!')" class="flex items-center space-x-3 px-4 py-3 text-slate-300 hover:text-white hover:bg-slate-700 rounded-lg transition-colors duration-200">
                            <i class="fas fa-eye w-5"></i>
                            <span>Preview Rapor</span>
                            <span class="ml-auto text-xs bg-orange-500 text-white px-2 py-1 rounded-full">Soon</span>
                        </a>

                        <a href="#" onclick="alert('Cetak Rapor coming soon!')" class="flex items-center space-x-3 px-4 py-3 text-slate-300 hover:text-white hover:bg-slate-700 rounded-lg transition-colors duration-200">
                            <i class="fas fa-print w-5"></i>
                            <span>Cetak Rapor</span>
                            <span class="ml-auto text-xs bg-orange-500 text-white px-2 py-1 rounded-full">Soon</span>
                        </a>
                    </div>

                    <!-- System -->
                    <div class="pt-4">
                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 px-4">Sistem</p>
                        
                        <a href="#" onclick="alert('User Management coming soon!')" class="flex items-center space-x-3 px-4 py-3 text-slate-300 hover:text-white hover:bg-slate-700 rounded-lg transition-colors duration-200">
                            <i class="fas fa-users w-5"></i>
                            <span>Kelola User</span>
                            <span class="ml-auto text-xs bg-orange-500 text-white px-2 py-1 rounded-full">Soon</span>
                        </a>

                        <a href="#" onclick="alert('Backup System coming soon!')" class="flex items-center space-x-3 px-4 py-3 text-slate-300 hover:text-white hover:bg-slate-700 rounded-lg transition-colors duration-200">
                            <i class="fas fa-database w-5"></i>
                            <span>Backup Data</span>
                            <span class="ml-auto text-xs bg-orange-500 text-white px-2 py-1 rounded-full">Soon</span>
                        </a>

                        <a href="#" onclick="alert('Naik Kelas coming soon!')" class="flex items-center space-x-3 px-4 py-3 text-slate-300 hover:text-white hover:bg-slate-700 rounded-lg transition-colors duration-200">
                            <i class="fas fa-level-up-alt w-5"></i>
                            <span>Naik Kelas</span>
                            <span class="ml-auto text-xs bg-orange-500 text-white px-2 py-1 rounded-full">Soon</span>
                        </a>

                        <a href="#" onclick="alert('Settings coming soon!')" class="flex items-center space-x-3 px-4 py-3 text-slate-300 hover:text-white hover:bg-slate-700 rounded-lg transition-colors duration-200">
                            <i class="fas fa-cog w-5"></i>
                            <span>Pengaturan</span>
                            <span class="ml-auto text-xs bg-orange-500 text-white px-2 py-1 rounded-full">Soon</span>
                        </a>
                    </div>
                </nav>
            </div>

            <!-- Back to Website Button -->
            <div class="absolute bottom-0 left-0 right-0 p-6">
                <a href="/" class="w-full flex items-center justify-center space-x-2 px-4 py-3 bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl">
                    <i class="fas fa-arrow-left"></i>
                    <span>Kembali ke Website</span>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 ml-64">
            <!-- Top Header -->
            <header class="bg-white shadow-sm border-b border-slate-200 px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-800">@yield('page-title', 'Dashboard')</h1>
                        <p class="text-slate-600">@yield('page-description', 'Selamat datang di E-Rapot SMK Admin Panel')</p>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <!-- Notifications -->
                        <button class="relative p-2 text-slate-600 hover:text-slate-800 hover:bg-slate-100 rounded-lg transition-colors">
                            <i class="fas fa-bell text-lg"></i>
                            <span class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">3</span>
                        </button>

                        <!-- Profile Dropdown -->
                        <div class="relative">
                            <button id="profile-dropdown" class="flex items-center space-x-3 p-2 hover:bg-slate-100 rounded-lg transition-colors">
                                @if(session('admin_user'))
                                <img src="{{ session('admin_user.avatar') }}" alt="Avatar" class="w-8 h-8 rounded-full">
                                <div class="text-left">
                                    <p class="font-semibold text-sm text-slate-800">{{ session('admin_user.name') }}</p>
                                    <p class="text-xs text-slate-600">{{ session('admin_user.role') }}</p>
                                </div>
                                @endif
                                <i class="fas fa-chevron-down text-slate-600"></i>
                            </button>

                            <!-- Dropdown Menu -->
                            <div id="profile-menu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-slate-200 z-50">
                                <div class="py-2">
                                    <a href="#" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-100">
                                        <i class="fas fa-user mr-2"></i>Profile
                                    </a>
                                    <a href="#" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-100">
                                        <i class="fas fa-cog mr-2"></i>Pengaturan
                                    </a>
                                    <hr class="my-2">
                                    <form action="{{ route('admin.logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                            <i class="fas fa-sign-out-alt mr-2"></i>Logout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="p-6">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        $(document).ready(function() {
            // Profile dropdown toggle
            $('#profile-dropdown').click(function(e) {
                e.stopPropagation();
                $('#profile-menu').toggleClass('hidden');
            });

            // Close dropdown when clicking outside
            $(document).click(function() {
                $('#profile-menu').addClass('hidden');
            });

            // Prevent dropdown from closing when clicking inside
            $('#profile-menu').click(function(e) {
                e.stopPropagation();
            });

            // Auto-hide alerts after 5 seconds
            setTimeout(function() {
                $('.alert').fadeOut();
            }, 5000);
        });
    </script>
</body>
</html>