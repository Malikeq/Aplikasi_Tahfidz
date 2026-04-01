<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Teacher - Aplikasi Tahfidz</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; overflow-x: hidden; }
        html { overflow-x: hidden; }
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
            padding: 1rem;
        }
        .sidebar-collapsed .welcome-card {
            display: none;
        }
        .sidebar-collapsed .logo-section {
            justify-content: center;
        }
        .sidebar-collapsed .logout-btn {
            background: none;
            border: none;
            box-shadow: none;
            padding: 0.75rem;
            width: auto;
            height: auto;
            transform: none;
            justify-content: center;
        }
        .sidebar-collapsed .logout-btn:hover {
            background: rgba(255, 0, 0, 0.2);
            border-radius: 0.5rem;
        }
        .sidebar-collapsed .header button {
            padding: 0.5rem;
        }
        .sidebar-collapsed nav a {
            justify-content: center;
            padding: 0.75rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        .sidebar-collapsed nav a svg {
            margin-right: 0;
            margin-bottom: 0.25rem;
        }
        .sidebar-collapsed .logout-btn {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.15), 0 10px 10px -5px rgba(0, 0, 0, 0.1);
        }
        .no-scroll-x {
            overflow-x: hidden;
        }
        /* Prevent horizontal scrolling on mobile */
        * {
            box-sizing: border-box;
        }
        .container, .max-w-7xl {
            max-width: 100%;
            overflow-x: hidden;
        }
        /* Enhanced Mobile Responsiveness */
        @media (max-width: 768px) {
            .container, .max-w-7xl {
                padding-left: 0.75rem;
                padding-right: 0.75rem;
            }

            /* Mobile Sidebar */
            #sidebar {
                transform: translateX(0);
                width: 18rem;
                max-width: 90vw;
                z-index: 9999;
                box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            }
            #sidebar.sidebar-collapsed {
                width: 5rem;
                max-width: 5rem;
            }
            #mainContent {
                margin-left: 0;
            }
            .sidebar-text {
                font-size: 0.8rem;
                line-height: 1.2;
            }

            /* Mobile Typography */
            h1 { font-size: 2rem !important; line-height: 1.2 !important; }
            h2 { font-size: 1.5rem !important; line-height: 1.3 !important; }
            h3 { font-size: 1.25rem !important; line-height: 1.4 !important; }
            p { font-size: 0.9rem !important; line-height: 1.5 !important; }

            /* Mobile Cards */
            .modern-card {
                margin: 0.5rem 0;
                border-radius: 1rem;
                padding: 1rem;
            }

            /* Mobile Touch Targets */
            button, .btn, a[role="button"] {
                min-height: 44px;
                min-width: 44px;
                padding: 0.75rem 1rem;
                font-size: 1rem;
            }

            /* Mobile Spacing */
            .space-y-6 > * + * { margin-top: 1rem; }
            .space-y-8 > * + * { margin-top: 1.5rem; }
            .gap-4 { gap: 0.75rem; }
            .gap-6 { gap: 1rem; }

            /* Mobile Grid */
            .grid-cols-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }

            /* Mobile Flex */
            .flex-col { flex-direction: column; }
            .items-center { align-items: center; }
            .justify-center { justify-content: center; }

            /* Mobile Text Alignment */
            .text-center { text-align: center; }
            .text-left { text-align: left; }

            /* Mobile Padding */
            .p-6 { padding: 1rem; }
            .p-8 { padding: 1.5rem; }
            .px-4 { padding-left: 0.75rem; padding-right: 0.75rem; }
            .py-12 { padding-top: 2rem; padding-bottom: 2rem; }

            /* Mobile Margins */
            .mb-8 { margin-bottom: 1.5rem; }
            .mb-12 { margin-bottom: 2rem; }
            .mt-8 { margin-top: 1.5rem; }

            /* Mobile Chart */
            .h-64 { height: 16rem; }
            .h-80 { height: 18rem; }
            .h-96 { height: 20rem; }

            /* Mobile Icons */
            .w-6 { width: 1.5rem; }
            .h-6 { height: 1.5rem; }
            .w-8 { width: 2rem; }
            .h-8 { height: 2rem; }

            /* Mobile Animations - Reduce motion for better performance */
            .card-hover:hover {
                transform: none;
            }
            .hover-lift:hover {
                transform: none;
            }

            /* Mobile Scroll */
            .overflow-x-auto {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            /* Mobile Focus States */
            button:focus, a:focus {
                outline: 2px solid #3b82f6;
                outline-offset: 2px;
            }
        }

        /* Extra Small Mobile (320px and below) */
        @media (max-width: 640px) {
            .container, .max-w-7xl {
                padding-left: 0.5rem;
                padding-right: 0.5rem;
            }

            h1 { font-size: 1.75rem !important; }
            h2 { font-size: 1.25rem !important; }
            h3 { font-size: 1.125rem !important; }

            .modern-card {
                padding: 0.75rem;
                margin: 0.25rem 0;
            }

            .grid-cols-2 {
                gap: 0.5rem;
            }

            button, .btn {
                padding: 0.625rem 0.875rem;
                font-size: 0.9rem;
            }
        }

        /* Small Mobile (375px) */
        @media (min-width: 641px) and (max-width: 768px) {
            .container, .max-w-7xl {
                padding-left: 1rem;
                padding-right: 1rem;
            }

            h1 { font-size: 2.25rem !important; }
            h2 { font-size: 1.75rem !important; }
            h3 { font-size: 1.375rem !important; }

            .modern-card {
                padding: 1.25rem;
                margin: 0.5rem 0;
            }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 min-h-screen">
    <div class="flex min-h-screen bg-gray-100">
        <!-- Sidebar -->
        <div id="sidebar" class="fixed left-0 top-0 w-64 h-full bg-gradient-to-br from-slate-900 via-blue-900 to-indigo-900 text-white shadow-2xl overflow-hidden backdrop-blur-sm rounded-r-3xl border-r border-white/10 transition-all duration-300 z-[100]">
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
                            <p class="text-blue-100 text-xs">Dashboard Teacher</p>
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
                <a href="{{ route('teacher.dashboard') }}" class="group flex items-center px-4 py-3 text-white hover:bg-gradient-to-r hover:from-indigo-500 hover:to-blue-500 rounded-xl transition-all duration-300 mb-2 shadow-md hover:shadow-lg hover:scale-105 transform sidebar-link {{ request()->routeIs('teacher.dashboard') ? 'bg-gradient-to-r from-blue-500 to-indigo-500 shadow-xl scale-105' : '' }}">
                    <svg class="w-5 h-5 mr-3 group-hover:scale-110 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    <span class="sidebar-text font-medium">Dashboard</span>
                </a>
                <a href="{{ route('teacher.students') }}" class="group flex items-center px-4 py-3 text-white hover:bg-gradient-to-r hover:from-indigo-500 hover:to-blue-300 rounded-xl transition-all duration-300 mb-2 shadow-md hover:shadow-lg hover:scale-105 transform sidebar-link">
                    <svg class="w-5 h-5 mr-3 group-hover:scale-110 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <span class="sidebar-text font-medium">Kelola Siswa</span>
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


        <!-- Main Content -->
        <div id="mainContent" class="flex-1 ml-64 transition-all duration-300">
            <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 overflow-x-hidden">
                <div class="py-12">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 overflow-x-hidden">
                <!-- Welcome Section -->
                <div class="text-center mb-6 sm:mb-8 md:mb-12 px-2 sm:px-4">
                    <div class="inline-block p-2.5 sm:p-3 md:p-4 rounded-full bg-gradient-to-r from-blue-400 to-purple-500 mb-3 sm:mb-4 md:mb-6 floating-animation">
                        <svg class="w-8 h-8 sm:w-10 sm:h-10 md:w-12 md:h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold gradient-text mb-2 sm:mb-3 md:mb-4 leading-tight">Dashboard Teacher</h1>
                    <p class="text-base sm:text-lg md:text-xl text-gray-600 max-w-2xl mx-auto px-1 sm:px-2 leading-relaxed">Kelola progress hafalan siswa/i Anda dengan mudah dan efisien</p>
                </div>

                <!-- Stats Cards -->
                <div class="space-y-4 sm:space-y-6 md:space-y-8 mb-6 sm:mb-8 md:mb-12">
                    <!-- First Row: Total Siswa and Siswa Aktif (2 columns on mobile) -->
                    <div class="grid grid-cols-2 gap-3 sm:gap-4 md:gap-6 lg:gap-8">
                        <div class="modern-card p-4 sm:p-6 md:p-8 text-white card-hover relative overflow-hidden touch-manipulation">
                            <div class="absolute inset-0 bg-gradient-to-r from-blue-600 to-indigo-700 rounded-xl sm:rounded-2xl"></div>
                            <div class="relative z-10 flex flex-col items-center text-center">
                                <div class="p-2.5 sm:p-3 md:p-4 rounded-full glass-effect mb-2 sm:mb-3">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6 md:w-8 md:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <div class="w-full">
                                    <p class="text-blue-100 text-xs sm:text-sm font-medium uppercase tracking-wide leading-tight">Total Siswa</p>
                                    <p class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold mt-1 leading-tight">{{ $totalStudents }}</p>
                                    <p class="text-blue-200 text-xs sm:text-sm mt-1 leading-tight">Siswa terdaftar</p>
                                </div>
                            </div>
                            <div class="absolute -bottom-3 -right-3 sm:-bottom-4 sm:-right-4 w-12 h-12 sm:w-16 sm:h-16 md:w-24 md:h-24 bg-white/10 rounded-full"></div>
                        </div>

                        <div class="modern-card p-4 sm:p-6 md:p-8 text-white card-hover relative overflow-hidden touch-manipulation">
                            <div class="absolute inset-0 bg-gradient-to-r from-green-600 to-emerald-700 rounded-xl sm:rounded-2xl"></div>
                            <div class="relative z-10 flex flex-col items-center text-center">
                                <div class="p-2.5 sm:p-3 md:p-4 rounded-full glass-effect mb-2 sm:mb-3">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6 md:w-8 md:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div class="w-full">
                                    <p class="text-green-100 text-xs sm:text-sm font-medium uppercase tracking-wide leading-tight">Siswa Aktif</p>
                                    <p class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold mt-1 leading-tight">{{ $totalActiveStudents }}</p>
                                    <p class="text-green-200 text-xs sm:text-sm mt-1 leading-tight">Dengan progress</p>
                                </div>
                            </div>
                            <div class="absolute -bottom-3 -right-3 sm:-bottom-4 sm:-right-4 w-12 h-12 sm:w-16 sm:h-16 md:w-24 md:h-24 bg-white/10 rounded-full"></div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="modern-card p-4 sm:p-6 md:p-8 mb-8 sm:mb-10 md:mb-12 card-hover relative overflow-hidden touch-manipulation">
                    <div class="absolute inset-0 bg-gradient-to-r from-white to-gray-50 rounded-xl sm:rounded-2xl"></div>
                    <div class="relative z-10">
                        <div class="flex flex-col sm:flex-row sm:items-center mb-4 sm:mb-6">
                            <div class="p-3 sm:p-4 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 mb-3 sm:mb-0 sm:mr-4 flex-shrink-0">
                                <svg class="w-6 h-6 sm:w-7 sm:h-7 md:w-8 md:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-lg sm:text-xl md:text-2xl font-bold gradient-text leading-tight">Kelola Progress Hafalan</h3>
                                <p class="text-gray-600 mt-1 text-sm sm:text-base leading-relaxed">Update dan kelola progress hafalan siswa/i Anda</p>
                            </div>
                        </div>
                        <a href="{{ route('teacher.students') }}" class="inline-flex items-center justify-center px-6 sm:px-8 py-3 sm:py-4 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold rounded-lg sm:rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-200 w-full sm:w-auto text-center touch-manipulation">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 mr-2 sm:mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            <span class="text-sm sm:text-base">Kelola Siswa</span>
                        </a>
                    </div>
                    <div class="absolute -top-4 sm:-top-6 -right-4 sm:-right-6 w-20 h-20 sm:w-24 sm:h-24 md:w-32 md:h-32 bg-gradient-to-br from-blue-200 to-purple-200 rounded-full opacity-20"></div>
                </div>

                <!-- Chart Section -->
                <div class="modern-card p-4 sm:p-6 md:p-8 card-hover relative overflow-hidden touch-manipulation">
                    <div class="absolute inset-0 bg-gradient-to-r from-white to-gray-50 rounded-xl sm:rounded-2xl"></div>
                    <div class="relative z-10">
                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between mb-4 sm:mb-6 md:mb-8">
                            <div class="mb-3 sm:mb-0 flex-1 min-w-0">
                                <h3 class="text-lg sm:text-xl md:text-2xl lg:text-3xl font-bold gradient-text leading-tight">Grafik Hafalan</h3>
                                <p class="text-gray-600 mt-1 text-sm sm:text-base leading-relaxed">Total halaman hafalan yang disetor per juz</p>
                            </div>
                            <div class="flex items-center space-x-2 sm:space-x-3 bg-white/50 px-2.5 sm:px-3 md:px-4 py-1.5 sm:py-2 rounded-full self-start sm:self-auto flex-shrink-0">
                                <div class="w-2.5 h-2.5 sm:w-3 sm:h-3 md:w-4 md:h-4 bg-gradient-to-r from-blue-500 to-purple-600 rounded"></div>
                                <span class="text-xs sm:text-sm font-medium text-gray-700 whitespace-nowrap">Jumlah Halaman</span>
                            </div>
                        </div>
                        <div class="h-48 sm:h-56 md:h-64 lg:h-80 xl:h-96 bg-white/30 rounded-lg sm:rounded-xl p-2 sm:p-3 md:p-4 overflow-hidden">
                            <canvas id="progressChart" class="w-full h-full"></canvas>
                        </div>
                    </div>
                    <div class="absolute -bottom-4 sm:-bottom-6 md:-bottom-8 -left-4 sm:-left-6 md:-left-8 w-20 h-20 sm:w-24 sm:h-24 md:w-32 md:w-32 lg:w-40 lg:h-40 bg-gradient-to-tr from-purple-200 to-pink-200 rounded-full opacity-20"></div>
                </div>

                <!-- Recent Students -->
                <div class="mt-6 sm:mt-8 md:mt-12 modern-card p-4 sm:p-6 md:p-8 card-hover relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-r from-white to-gray-50 rounded-xl sm:rounded-2xl"></div>
                    <div class="relative z-10">
                        <div class="flex items-center mb-4 sm:mb-6 md:mb-8">
                            <div class="p-2 sm:p-2.5 md:p-3 rounded-full bg-gradient-to-r from-green-500 to-teal-600 mr-2 sm:mr-3 md:mr-4 flex-shrink-0">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <h3 class="text-lg sm:text-xl md:text-2xl font-bold gradient-text leading-tight">Progress Terbaru</h3>
                                <p class="text-gray-600 text-sm sm:text-base leading-relaxed">Aktivitas hafalan siswa terkini</p>
                            </div>
                        </div>
                        <div class="space-y-3 sm:space-y-4">
                            @if($recentProgress->count() > 0)
                                @foreach($recentProgress as $progress)
                                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between p-3 sm:p-4 md:p-6 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg sm:rounded-xl border border-blue-100 hover-lift hover:shadow-md transition-all duration-200 touch-manipulation">
                                            <div class="flex items-start mb-2 sm:mb-0 flex-1 min-w-0">
                                                <div class="p-2 sm:p-2.5 md:p-3 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex-shrink-0 mt-0.5 sm:mt-1">
                                                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 md:w-5 md:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                </div>
                                                <div class="ml-2.5 sm:ml-3 md:ml-4 min-w-0 flex-1">
                                                    <p class="font-semibold text-gray-900 text-sm sm:text-base md:text-lg truncate leading-tight">{{ $progress->student->name }}</p>
                                                    <p class="text-xs sm:text-sm text-gray-700 leading-relaxed">{{ $progress->detail ?: 'Setoran hafalan' }}</p>
                                                    <div class="flex flex-wrap items-center gap-1.5 sm:gap-2 mt-1.5 sm:mt-2">
                                                        <span class="inline-flex items-center px-1.5 sm:px-2 py-0.5 sm:py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 whitespace-nowrap">
                                                            Juz {{ $progress->juz }}
                                                        </span>
                                                        <span class="text-xs sm:text-sm text-gray-600 whitespace-nowrap">
                                                            @if($progress->start_page && $progress->end_page)
                                                                {{ $progress->end_page - $progress->start_page + 1 }} halaman
                                                            @else
                                                                -
                                                            @endif
                                                        </span>
                                                        <span class="text-xs text-gray-500 whitespace-nowrap">{{ \Carbon\Carbon::parse($progress->date)->format('d M Y') }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex sm:flex-col sm:items-end justify-between sm:justify-center sm:ml-4 flex-shrink-0">
                                                <div class="text-lg sm:text-xl md:text-2xl font-bold gradient-text leading-tight">+{{ $progress->amount }}%</div>
                                                <div class="text-xs text-gray-500 mt-0.5 sm:mt-1">Progress</div>
                                            </div>
                                        </div>
                                @endforeach
                            @else
                                <div class="text-center py-8 sm:py-10 md:py-12">
                                    <div class="inline-block p-3 sm:p-4 rounded-full bg-gradient-to-r from-gray-200 to-gray-300 mb-3 sm:mb-4">
                                        <svg class="w-8 h-8 sm:w-10 sm:h-10 md:w-12 md:h-12 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                    </div>
                                    <h3 class="text-base sm:text-lg font-medium text-gray-900 mb-2 leading-tight">Belum ada progress</h3>
                                    <p class="text-gray-600 text-sm sm:text-base leading-relaxed px-2">Progress hafalan akan muncul di sini setelah siswa menyetor</p>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="absolute -top-3 sm:-top-4 -right-3 sm:-right-4 w-16 h-16 sm:w-20 sm:h-20 md:w-24 md:h-24 bg-gradient-to-br from-green-200 to-teal-200 rounded-full opacity-20"></div>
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
        const icon = document.getElementById('toggleIcon');

        function toggleSidebar() {
            const isMobile = window.innerWidth <= 768;
            if (isMobile) {
                // On mobile, toggle between collapsed and expanded
                const isCollapsed = sidebar.classList.toggle('sidebar-collapsed');
                if (isCollapsed) {
                    sidebar.style.width = '6rem';
                    icon.setAttribute('d', 'M9 5l7 7-7 7');
                } else {
                    sidebar.style.width = '18rem';
                    icon.setAttribute('d', 'M15 19l-7-7 7-7');
                }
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

        // Handle resize events
        function handleResize() {
            if (window.innerWidth <= 768) {
                mainContent.style.marginLeft = '0';
                document.body.classList.remove('no-scroll-x');
                // Keep current mobile sidebar state (collapsed or expanded)
            } else {
                // Reset to default on larger screens
                if (!sidebar.classList.contains('sidebar-collapsed')) {
                    mainContent.style.marginLeft = '16rem';
                }
            }
        }

        window.addEventListener('resize', handleResize);
        handleResize(); // Initial check
        restoreSidebarState(); // Restore sidebar state

        const ctx = document.getElementById('progressChart').getContext('2d');
        const juzData = @json($juzProgress);

        const progressChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: Array.from({length: 30}, (_, i) => `Juz ${i + 1}`),
                datasets: [{
                    label: 'Jumlah Halaman',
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
