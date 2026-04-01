<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Aplikasi Tahfidz</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; overflow-x: hidden; }
        html { overflow-x: hidden; }
        /* Prevent horizontal scrolling on mobile */
        * {
            box-sizing: border-box;
        }
        .container, .max-w-7xl {
            max-width: 100%;
            overflow-x: hidden;
        }
        @media (max-width: 768px) {
            .container, .max-w-7xl {
                padding-left: 1rem;
                padding-right: 1rem;
            }
        }
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .card-hover {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .card-hover:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        .modern-card {
            background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.05) 100%);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 20px;
        }
        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .floating-animation {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .modern-shadow {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1), 0 1px 8px rgba(0, 0, 0, 0.1);
        }
        .hover-lift {
            transition: all 0.3s ease;
        }
        .hover-lift:hover {
            transform: translateY(-2px);
        }
        .sidebar-collapsed {
            width: 6rem;
        }
        .sidebar-collapsed .sidebar-text {
            display: none;
        }
        .sidebar-collapsed .header {
            justify-content: center;
        }
        .sidebar-collapsed .welcome-card {
            display: none;
        }
        .sidebar-collapsed .logout-btn {
            background: none;
            border: none;
            box-shadow: none;
            padding: 0;
            width: auto;
            height: auto;
            transform: none;
        }
        .sidebar-collapsed .logout-btn:hover {
            background: rgba(255, 0, 0, 0.2);
            border-radius: 0.5rem;
            padding: 0.75rem;
        }
        .sidebar-collapsed .header button {
            padding: 0;
        }
        .sidebar-collapsed nav a {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        .sidebar-collapsed nav a {
            justify-content: center;
        }
        .sidebar-collapsed nav a svg {
            margin-right: 0 !important;
        }
        .sidebar-collapsed .logout-btn {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.15), 0 10px 10px -5px rgba(0, 0, 0, 0.1);
        }
        .no-scroll-x {
            overflow-x: hidden;
        }
        @media (max-width: 768px) {
            #sidebar {
                transform: translateX(-100%);
                width: 16rem;
            }
            #sidebar.sidebar-open {
                transform: translateX(0);
            }
            #mainContent {
                margin-left: 0;
            }
            .sidebar-overlay {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.5);
                z-index: 40;
                display: none;
            }
            .sidebar-overlay.show {
                display: block;
            }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 min-h-screen">
    <div class="flex min-h-screen bg-gray-100">
        <!-- Sidebar -->
        <div id="sidebar" class="fixed left-0 top-0 w-64 h-full bg-gradient-to-br from-slate-900 via-blue-900 to-indigo-900 text-white shadow-2xl overflow-hidden backdrop-blur-sm rounded-r-3xl border-r border-white/10 transition-all duration-300">
            <div class="header p-6 border-b border-white/10">
                <div class="flex items-center justify-between">
                    <div class="logo-section flex items-center">
                        <div class="p-2 bg-white/20 rounded-lg mr-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                        <div class="sidebar-text">
                            <h1 class="text-xl font-bold">Aplikasi Tahfidz</h1>
                            <p class="text-blue-100 text-xs">Dashboard Admin</p>
                        </div>
                    </div>
                    <button id="sidebarToggle" class="p-2 rounded-lg hover:bg-white/10 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path id="toggleIcon" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Welcome Section -->
            <div class="welcome-card bg-gradient-to-r from-white/20 to-white/10 rounded-xl p-4 mx-6 mt-6 backdrop-blur-sm">
                <p class="sidebar-text text-blue-200 text-sm font-medium">Welcome back!</p>
                <p class="sidebar-text text-white text-sm font-semibold">{{ auth()->user()->name }}</p>
            </div>

            <!-- Separator -->
            <div class="mx-6 my-4 border-b border-white/10"></div>

            <nav class="mt-8 px-4">
                <a href="{{ route('admin.dashboard') }}" class="group flex items-center px-4 py-3 text-white hover:bg-gradient-to-r hover:from-indigo-500 hover:to-blue-500 rounded-xl transition-all duration-300 mb-2 hover:shadow-lg hover:scale-105 transform {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-blue-500 to-indigo-500 shadow-xl scale-105' : '' }}">
                    <svg class="w-5 h-5 mr-3 group-hover:scale-110 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    <span class="sidebar-text font-medium">Dashboard</span>
                </a>
                <a href="{{ route('admin.users') }}" class="group flex items-center px-4 py-3 text-white hover:bg-gradient-to-r hover:from-indigo-500 hover:to-blue-300 rounded-xl transition-all duration-300 mb-2 shadow-md hover:shadow-lg hover:scale-105 transform {{ request()->routeIs('admin.users*') ? 'bg-gradient-to-r from-blue-500 to-indigo-500 shadow-xl scale-105' : '' }}">
                    <svg class="w-5 h-5 mr-3 group-hover:scale-110 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <span class="sidebar-text font-medium">Kelola User</span>
                </a>
                <a href="{{ route('admin.students') }}" class="group flex items-center px-4 py-3 text-white hover:bg-gradient-to-r hover:from-indigo-500 hover:to-blue-300 rounded-xl transition-all duration-300 mb-2 shadow-md hover:shadow-lg hover:scale-105 transform {{ request()->routeIs('admin.students*') ? 'bg-gradient-to-r from-blue-500 to-indigo-500 shadow-xl scale-105' : '' }}">
                    <svg class="w-5 h-5 mr-3 group-hover:scale-110 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <span class="sidebar-text font-medium">Kelola Siswa</span>
                </a>
                <a href="{{ route('admin.news.index') }}" class="group flex items-center px-4 py-3 text-white hover:bg-gradient-to-r hover:from-indigo-500 hover:to-blue-300 rounded-xl transition-all duration-300 mb-2 shadow-md hover:shadow-lg hover:scale-105 transform {{ request()->routeIs('admin.news*') ? 'bg-gradient-to-r from-blue-500 to-indigo-500 shadow-xl scale-105' : '' }}">
                    <svg class="w-5 h-5 mr-3 group-hover:scale-110 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                    </svg>
                    <span class="sidebar-text font-medium">Kelola Berita</span>
                </a>
            </nav>
            <div class="bottom-section absolute bottom-0 w-64 p-6 border-t border-white/20">
                <form method="POST" action="{{ route('logout') }}" onsubmit="return confirmLogout()">
                    @csrf
                    <button type="submit" class="logout-btn w-full bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-4 py-3 rounded-xl transition-all duration-300 flex items-center justify-center shadow-lg hover:shadow-xl transform hover:-translate-y-1 border border-red-400/30">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        <span class="sidebar-text font-medium">Logout</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Sidebar Overlay for Mobile -->
        <div id="sidebarOverlay" class="sidebar-overlay"></div>

        <!-- Main Content -->
        <div id="mainContent" class="flex-1 ml-64 transition-all duration-300">
            <!-- Mobile Toggle Button -->
            <button id="mobileToggle" class="fixed top-4 left-4 z-50 md:hidden bg-blue-600 text-white p-2 rounded-lg shadow-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
            <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50">
                <div class="py-12">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Welcome Section -->
            <div class="text-center mb-12">
                <div class="inline-block p-4 rounded-full bg-gradient-to-r from-blue-400 to-purple-500 mb-6 floating-animation">
                    <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <h1 class="text-5xl font-bold gradient-text mb-4">Dashboard Admin</h1>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">Kelola progress hafalan siswa dengan mudah dan efisien</p>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
                <div class="modern-card p-8 text-white card-hover relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl"></div>
                    <div class="relative z-10 flex items-center">
                        <div class="p-4 rounded-full glass-effect">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <div class="ml-6">
                            <p class="text-blue-100 text-sm font-medium uppercase tracking-wide">Total Siswa</p>
                            <p class="text-4xl font-bold mt-1">{{ $totalStudents }}</p>
                            <p class="text-blue-200 text-sm mt-1">Siswa terdaftar</p>
                        </div>
                    </div>
                    <div class="absolute -bottom-4 -right-4 w-24 h-24 bg-white/10 rounded-full"></div>
                </div>

                <div class="modern-card p-8 text-white card-hover relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-r from-green-600 to-emerald-700 rounded-2xl"></div>
                    <div class="relative z-10 flex items-center">
                        <div class="p-4 rounded-full glass-effect">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-6">
                            <p class="text-green-100 text-sm font-medium uppercase tracking-wide">Siswa Aktif</p>
                            <p class="text-4xl font-bold mt-1">{{ $totalActiveStudents }}</p>
                            <p class="text-green-200 text-sm mt-1">Dengan progress</p>
                        </div>
                    </div>
                    <div class="absolute -bottom-4 -right-4 w-24 h-24 bg-white/10 rounded-full"></div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden card-hover">
                    <div class="p-8">
                        <div class="flex items-center mb-4">
                            <div class="p-3 rounded-full bg-blue-100">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 ml-3">Kelola User</h3>
                        </div>
                        <p class="text-gray-600 mb-6">Kelola akun teacher dan orang tua dalam sistem</p>
                        <a href="{{ route('admin.users') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 border border-transparent rounded-xl font-semibold text-sm text-white uppercase tracking-wider hover:from-blue-700 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 shadow-lg hover:shadow-xl hover:-translate-y-0.5 hover:scale-105">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Kelola User
                        </a>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-lg overflow-hidden card-hover">
                    <div class="p-8">
                        <div class="flex items-center mb-4">
                            <div class="p-3 rounded-full bg-green-100">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 ml-3">Kelola Siswa</h3>
                        </div>
                        <p class="text-gray-600 mb-6">Kelola data siswa dan progres hafalan mereka</p>
                        <a href="{{ route('admin.students') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-600 to-emerald-600 border border-transparent rounded-xl font-semibold text-sm text-white uppercase tracking-wider hover:from-green-700 hover:to-emerald-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-all duration-200 shadow-lg hover:shadow-xl hover:-translate-y-0.5 hover:scale-105">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Kelola Siswa
                        </a>
                    </div>
                </div>
            </div>

            <!-- Quick Actions Row 2 -->
            <div class="grid grid-cols-1 gap-6 mb-8">
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden card-hover">
                    <div class="p-8">
                        <div class="flex flex-col items-center mb-4 text-center">
                            <div class="p-3 rounded-full bg-indigo-100">
                                <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mt-3">Kelola Berita</h3>
                        </div>
                        <p class="text-gray-600 mb-6 text-center">Tambah, lihat, dan hapus berita landing page</p>
                        <div class="flex justify-center">
                        <a href="{{ route('admin.news.index') }}" class="inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-indigo-600 to-blue-600 border border-transparent rounded-xl font-semibold text-sm text-white uppercase tracking-wider hover:from-indigo-700 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all duration-200 shadow-lg hover:shadow-xl hover:-translate-y-0.5 hover:scale-105">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                            Kelola Berita
                        </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Chart Section -->
            <div class="modern-card p-8 card-hover relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-r from-white to-gray-50 rounded-2xl"></div>
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-8">
                        <div>
                            <h3 class="text-3xl font-bold gradient-text">Grafik Hafalan</h3>
                            <p class="text-gray-600 mt-1">Progress hafalan siswa per juz</p>
                        </div>
                        <div class="flex items-center space-x-3 bg-white/50 px-4 py-2 rounded-full">
                            <div class="w-4 h-4 bg-gradient-to-r from-blue-500 to-purple-600 rounded"></div>
                            <span class="text-sm font-medium text-gray-700">Jumlah Siswa</span>
                        </div>
                    </div>
                    <div class="h-96 bg-white/30 rounded-xl p-4">
                        <canvas id="progressChart"></canvas>
                    </div>
                </div>
                <div class="absolute -bottom-8 -left-8 w-40 h-40 bg-gradient-to-tr from-purple-200 to-pink-200 rounded-full opacity-20"></div>
            </div>

            <!-- Recent Activities -->
            <div class="mt-8 bg-white rounded-2xl shadow-lg overflow-hidden card-hover">
                <div class="p-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Aktivitas Terbaru</h3>
                    <div class="space-y-4">
                        @if($recentProgress->count() > 0)
                            @foreach($recentProgress as $progress)
                                <div class="flex items-center justify-between p-4 bg-blue-50 rounded-xl">
                                    <div class="flex items-center">
                                        <div class="p-2 rounded-full bg-blue-100">
                                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                        <div class="ml-4">
                                            <p class="font-semibold text-gray-900">{{ $progress->student->name }}</p>
                                            <p class="text-sm text-gray-600">{{ $progress->detail ?: 'Setoran hafalan' }}</p>
                                            <div class="flex items-center space-x-4 mt-1">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                    Juz {{ $progress->juz }}
                                                </span>
                                                <span class="text-sm text-gray-600">{{ $progress->amount }}%</span>
                                                <span class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($progress->date)->format('d M Y') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-2xl font-bold gradient-text">+{{ $progress->amount }}%</div>
                                        <div class="text-xs text-gray-500">Progress</div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="text-center py-8">
                                <div class="inline-block p-4 rounded-full bg-gradient-to-r from-gray-200 to-gray-300 mb-4">
                                    <svg class="w-12 h-12 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </div>
                                <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada aktivitas</h3>
                                <p class="text-gray-600">Aktivitas hafalan akan muncul di sini setelah siswa menyetor</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <script>
        function confirmLogout() {
            return confirm('Apakah Anda yakin ingin logout?');
        }

        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');
        const toggle = document.getElementById('sidebarToggle');
        const mobileToggle = document.getElementById('mobileToggle');
        const icon = document.getElementById('toggleIcon');
        const overlay = document.getElementById('sidebarOverlay');

        function toggleSidebar() {
            const isMobile = window.innerWidth <= 768;
            if (isMobile) {
                const isOpen = sidebar.classList.toggle('sidebar-open');
                overlay.classList.toggle('show', isOpen);
            } else {
                const isCollapsed = sidebar.classList.toggle('sidebar-collapsed');
                localStorage.setItem('sidebarCollapsed', isCollapsed);
                if (isCollapsed) {
                    sidebar.style.width = '6rem';
                    mainContent.style.marginLeft = '4rem';
                    icon.setAttribute('d', 'M9 5l7 7-7 7');
                    document.body.classList.add('no-scroll-x');
                } else {
                    sidebar.style.width = '16rem';
                    mainContent.style.marginLeft = '16rem';
                    icon.setAttribute('d', 'M15 19l-7-7 7-7');
                    document.body.classList.remove('no-scroll-x');
                }
            }
        }

        // Restore sidebar state on page load
        function restoreSidebarState() {
            const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
            if (isCollapsed && window.innerWidth > 768) {
                sidebar.classList.add('sidebar-collapsed');
                sidebar.style.width = '6rem';
                mainContent.style.marginLeft = '4rem';
                icon.setAttribute('d', 'M9 5l7 7-7 7');
                document.body.classList.add('no-scroll-x');
            }
        }

        toggle.addEventListener('click', toggleSidebar);
        mobileToggle.addEventListener('click', toggleSidebar);

        overlay.addEventListener('click', () => {
            sidebar.classList.remove('sidebar-open');
            overlay.classList.remove('show');
        });

        // Auto-collapse on small screens
        function handleResize() {
            if (window.innerWidth <= 768) {
                mobileToggle.style.display = 'block';
                sidebar.classList.remove('sidebar-collapsed');
                sidebar.style.width = '16rem';
                mainContent.style.marginLeft = '0';
                document.body.classList.remove('no-scroll-x');
            } else {
                mobileToggle.style.display = 'none';
                // Reset to default on larger screens
                sidebar.classList.remove('sidebar-open');
                overlay.classList.remove('show');
                if (!sidebar.classList.contains('sidebar-collapsed')) {
                    mainContent.style.marginLeft = '16rem';
                }
            }
        }

        window.addEventListener('resize', handleResize);
        handleResize(); // Initial check
        restoreSidebarState(); // Restore sidebar state

        const ctx = document.getElementById('progressChart').getContext('2d');
        const juzData = @json($juzData);

        const progressChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: Array.from({length: 30}, (_, i) => `Juz ${i + 1}`),
                datasets: [{
                    label: 'Jumlah Siswa',
                    data: Object.values(juzData),
                    backgroundColor: 'rgba(59, 130, 246, 0.8)',
                    borderColor: 'rgba(59, 130, 246, 1)',
                    borderWidth: 2,
                    borderRadius: 8,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            font: {
                                size: 12
                            }
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.1)'
                        }
                    },
                    x: {
                        ticks: {
                            font: {
                                size: 10
                            }
                        },
                        grid: {
                            display: false
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                }
            }
        });
    </script>
</body>
</html>
