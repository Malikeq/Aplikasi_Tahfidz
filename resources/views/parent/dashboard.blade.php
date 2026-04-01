<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Orang Tua - Aplikasi Tahfidz</title>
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
            background-size: 400% 400%;
            animation: gradientShift 8s ease infinite;
        }
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .card-hover {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .card-hover:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        .floating-animation {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        .animate-fade-in {
            animation: fadeIn 0.6s ease-out forwards;
            opacity: 0;
        }
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .modern-shadow {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1), 0 1px 8px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 min-h-screen relative overflow-x-hidden">
    <!-- Background Elements -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-16 sm:top-20 left-4 sm:left-10 w-12 h-12 sm:w-20 sm:h-20 bg-blue-200 rounded-full opacity-20 floating-animation"></div>
        <div class="absolute top-32 sm:top-40 right-8 sm:right-20 w-10 h-10 sm:w-16 sm:h-16 bg-purple-200 rounded-full opacity-30 floating-animation" style="animation-delay: 2s;"></div>
        <div class="absolute bottom-16 sm:bottom-20 left-1/4 w-8 h-8 sm:w-12 sm:h-12 bg-indigo-200 rounded-full opacity-25 floating-animation" style="animation-delay: 4s;"></div>
        <div class="absolute bottom-24 sm:bottom-40 right-4 sm:right-10 w-16 h-16 sm:w-24 sm:h-24 bg-blue-300 rounded-full opacity-15 floating-animation" style="animation-delay: 1s;"></div>
    </div>

    <!-- Navigation Header -->
    <nav class="gradient-bg shadow-lg relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-3 sm:py-4">
                <div class="flex items-center min-w-0 flex-1">
                    <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg bg-white/20 flex items-center justify-center shadow flex-shrink-0">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <div class="ml-2 sm:ml-3 min-w-0 flex-1">
                        <h1 class="text-lg sm:text-xl font-bold text-white truncate">Aplikasi Tahfidz</h1>
                        <span class="text-blue-100 text-xs">Dashboard Orang Tua</span>
                    </div>
                </div>
                <div class="flex items-center space-x-2 sm:space-x-4 ml-4">
                    <span class="text-white text-xs sm:text-sm hidden sm:inline">Selamat datang, {{ auth()->user()->name }}</span>
                    <span class="text-white text-xs sm:hidden">{{ Str::limit(auth()->user()->name, 8) }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline" onsubmit="return confirmLogout()">
                        @csrf
                        <button type="submit" class="bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-3 py-1.5 sm:px-4 sm:py-2 rounded-lg transition-all duration-200 flex items-center space-x-1 sm:space-x-2 hover:-translate-y-0.5 hover:scale-105 shadow-lg hover:shadow-xl">
                            <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                            <span class="text-xs sm:text-sm">Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($student)
                <!-- Welcome Section -->
                <div class="text-center mb-8 sm:mb-12 animate-fade-in px-4">
                    <div class="inline-block p-3 sm:p-4 rounded-full bg-gradient-to-r from-blue-400 to-purple-500 mb-4 sm:mb-6 floating-animation">
                        <svg class="w-10 h-10 sm:w-12 sm:h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-gray-800 mb-3 sm:mb-4 px-2"></h2>
                    <p class="text-lg sm:text-xl text-gray-600 max-w-2xl mx-auto px-2">Pantau perkembangan hafalan Al-Quran anak Anda dengan mudah dan real-time</p>
                </div>

                <!-- Student Info Card -->
                <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl shadow-xl p-6 sm:p-8 text-white mb-8 sm:mb-12 card-hover relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl"></div>
                    <div class="relative z-10">
                        <!-- Mobile Layout -->
                        <div class="block sm:hidden">
                            <div class="flex items-center mb-4">
                                <div class="p-3 rounded-full glass-effect flex-shrink-0">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <div class="ml-4 min-w-0 flex-1">
                                    <h3 class="text-xl font-bold truncate">{{ $student->name }}</h3>
                                    <p class="text-blue-100 text-sm">NISN: {{ $student->nik }}</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-4 text-center">
                                <div>
                                    <div class="text-2xl font-bold">{{ $completedJuz }}/30</div>
                                    <div class="text-blue-100 text-xs">Juz Selesai</div>
                                </div>
                                <div>
                                    <div class="text-2xl font-bold">{{ round(($overallProgress / 3000) * 100, 1) }}%</div>
                                    <div class="text-blue-100 text-xs">Progress Total</div>
                                </div>
                            </div>
                            @if($student->class || $student->birth_date)
                                <div class="mt-4 pt-4 border-t border-white/20">
                                    @if($student->class)
                                        <p class="text-blue-100 text-sm">Kelas: {{ $student->class }}</p>
                                    @endif
                                    @if($student->birth_date)
                                        <p class="text-blue-100 text-sm">Lahir: {{ \Carbon\Carbon::parse($student->birth_date)->format('d M Y') }}</p>
                                    @endif
                                </div>
                            @endif
                        </div>

                        <!-- Desktop Layout -->
                        <div class="hidden sm:flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="p-4 rounded-full glass-effect">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <div class="ml-6">
                                    <h3 class="text-2xl font-bold">{{ $student->name }}</h3>
                                    <p class="text-blue-100 text-lg">NISN: {{ $student->nik }}</p>
                                    @if($student->class)
                                        <p class="text-blue-100">Kelas: {{ $student->class }}</p>
                                    @endif
                                    @if($student->birth_date)
                                        <p class="text-blue-100">Tanggal Lahir: {{ \Carbon\Carbon::parse($student->birth_date)->format('d F Y') }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-4xl font-bold">{{ $completedJuz }}/30</div>
                                <div class="text-blue-100">Juz Selesai</div>
                                <div class="text-2xl font-bold mt-2">{{ round(($overallProgress / 3000) * 100, 1) }}%</div>
                                <div class="text-blue-100">Progress Total</div>
                            </div>
                        </div>
                    </div>
                    <div class="absolute -bottom-4 -right-4 w-20 h-20 sm:w-24 sm:h-24 bg-white/10 rounded-full"></div>
                    <div class="absolute -top-4 -left-4 w-12 h-12 sm:w-16 sm:h-16 bg-white/5 rounded-full"></div>
                </div>

                <!-- Progress Stats -->
                <div class="space-y-6 sm:space-y-8 mb-8 sm:mb-12">
                    <!-- First Row: Juz Selesai and Total Progress (2 columns on mobile) -->
                    <div class="grid grid-cols-2 gap-4 sm:gap-6 lg:gap-8">
                        <div class="bg-white rounded-2xl modern-shadow p-6 sm:p-8 card-hover relative overflow-hidden">
                            <div class="absolute inset-0 bg-gradient-to-r from-green-50 to-emerald-50 rounded-2xl"></div>
                            <div class="relative z-10 flex flex-col items-center text-center sm:flex-row sm:items-center sm:text-left">
                                <div class="p-3 sm:p-4 rounded-full bg-gradient-to-r from-green-500 to-emerald-600 mb-3 sm:mb-0 sm:mr-6">
                                    <svg class="w-6 h-6 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div class="sm:ml-6">
                                    <p class="text-xs sm:text-sm font-medium text-gray-500 uppercase tracking-wide">Juz Selesai</p>
                                    <p class="text-2xl sm:text-3xl font-bold text-gray-900">{{ $completedJuz }}</p>
                                    <p class="text-xs sm:text-sm text-green-600 font-medium">Dari 30 juz</p>
                                </div>
                            </div>
                            <div class="absolute -bottom-4 -right-4 w-16 h-16 sm:w-20 sm:h-20 bg-green-100 rounded-full opacity-20"></div>
                        </div>

                        <div class="bg-white rounded-2xl modern-shadow p-6 sm:p-8 card-hover relative overflow-hidden">
                            <div class="absolute inset-0 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl"></div>
                            <div class="relative z-10 flex flex-col items-center text-center sm:flex-row sm:items-center sm:text-left">
                                <div class="p-3 sm:p-4 rounded-full bg-gradient-to-r from-blue-500 to-indigo-600 mb-3 sm:mb-0 sm:mr-6">
                                    <svg class="w-6 h-6 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                </div>
                                <div class="sm:ml-6">
                                    <p class="text-xs sm:text-sm font-medium text-gray-500 uppercase tracking-wide">Total Progress</p>
                                    <p class="text-2xl sm:text-3xl font-bold text-gray-900">{{ round(($overallProgress / 3000) * 100, 1) }}%</p>
                                    <p class="text-xs sm:text-sm text-blue-600 font-medium">Dari 120 halaman</p>
                                </div>
                            </div>
                            <div class="absolute -bottom-4 -right-4 w-16 h-16 sm:w-20 sm:h-20 bg-blue-100 rounded-full opacity-20"></div>
                        </div>
                    </div>

                    <!-- Second Row: Setoran Terbaru (full width) -->
                    <div class="bg-white rounded-2xl modern-shadow p-6 sm:p-8 card-hover relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-r from-purple-50 to-pink-50 rounded-2xl"></div>
                        <div class="relative z-10 flex items-center">
                            <div class="p-3 sm:p-4 rounded-full bg-gradient-to-r from-purple-500 to-pink-600">
                                <svg class="w-6 h-6 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                </svg>
                            </div>
                            <div class="ml-4 sm:ml-6">
                                <p class="text-xs sm:text-sm font-medium text-gray-500 uppercase tracking-wide">Setoran Terbaru</p>
                                <p class="text-2xl sm:text-3xl font-bold text-gray-900">{{ $recentProgress->count() }}</p>
                                <p class="text-xs sm:text-sm text-purple-600 font-medium">Riwayat setoran</p>
                            </div>
                        </div>
                        <div class="absolute -bottom-4 -right-4 w-16 h-16 sm:w-20 sm:h-20 bg-purple-100 rounded-full opacity-20"></div>
                    </div>
                </div>

                <!-- Chart Section -->
                <div class="bg-white rounded-2xl modern-shadow overflow-hidden card-hover relative">
                    <div class="absolute inset-0 bg-gradient-to-r from-white to-gray-50 rounded-2xl"></div>
                    <div class="relative z-10 p-6 sm:p-8 border-b border-gray-100">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 sm:mb-8">
                            <h3 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-900 mb-4 sm:mb-0">Grafik Progress Hafalan (1-30 Juz)</h3>
                            <div class="flex items-center space-x-2 bg-blue-50 px-3 sm:px-4 py-2 rounded-full self-start sm:self-auto">
                                <div class="w-3 h-3 sm:w-4 sm:h-4 bg-gradient-to-r from-blue-500 to-indigo-600 rounded"></div>
                                <span class="text-xs sm:text-sm font-medium text-gray-700">Halaman Hafalan</span>
                            </div>
                        </div>
                        <div class="h-64 sm:h-80 lg:h-96 bg-white/30 rounded-xl p-2 sm:p-4">
                            <canvas id="progressChart"></canvas>
                        </div>
                    </div>
                    <div class="absolute -bottom-6 sm:-bottom-8 -left-6 sm:-left-8 w-32 h-32 sm:w-40 sm:h-40 bg-gradient-to-tr from-blue-200 to-indigo-200 rounded-full opacity-20"></div>
                </div>

                <!-- Recent Progress -->
                <div class="mt-8 sm:mt-12 bg-white rounded-2xl modern-shadow overflow-hidden card-hover relative">
                    <div class="absolute inset-0 bg-gradient-to-r from-white to-gray-50 rounded-2xl"></div>
                    <div class="relative z-10 p-6 sm:p-8">
                        <div class="flex items-center mb-6 sm:mb-8">
                            <div class="p-2.5 sm:p-3 rounded-full bg-gradient-to-r from-green-500 to-teal-600 mr-3 sm:mr-4 flex-shrink-0">
                                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <h3 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-900">Progress Terbaru</h3>
                                <p class="text-gray-600 mt-1 text-sm sm:text-base">Aktivitas hafalan anak Anda terkini</p>
                            </div>
                        </div>
                        <div class="space-y-6">
                            @if($recentProgress->count() > 0)
                                @foreach($recentProgress as $progress)
                                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between p-4 sm:p-6 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border-l-4 border-blue-400 hover-lift hover:shadow-md transition-all duration-200">
                                            <div class="flex items-start mb-3 sm:mb-0">
                                                <div class="p-2.5 sm:p-3 rounded-full bg-gradient-to-r from-blue-500 to-indigo-600 flex-shrink-0 mt-1">
                                                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                </div>
                                                <div class="ml-3 sm:ml-4 min-w-0 flex-1">
                                                    <!-- Mobile Layout -->
                                                    <div class="block sm:hidden">
                                                        @if($progress->surah)
                                                            <p class="font-semibold text-gray-900 text-sm">{{ $progress->surah }}</p>
                                                        @else
                                                            <p class="font-semibold text-gray-900 text-sm">Juz {{ $progress->juz }}</p>
                                                        @endif
                                                        @if($progress->start_page && $progress->end_page)
                                                            <p class="text-xs text-gray-600">Halaman {{ $progress->start_page }}-{{ $progress->end_page }} ({{ $progress->end_page - $progress->start_page + 1 }} halaman)</p>
                                                        @endif
                                                        @if($progress->start_ayah && $progress->end_ayah)
                                                            <p class="text-xs text-gray-600">Ayat {{ $progress->start_ayah }}-{{ $progress->end_ayah }} ({{ $progress->end_ayah - $progress->start_ayah + 1 }} ayat)</p>
                                                        @endif
                                                        <div class="flex items-center gap-2 mt-2">
                                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                                Setoran ke-{{ $progress->setoran_number }}
                                                            </span>
                                                            <span class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($progress->date)->format('d M Y') }}</span>
                                                        </div>
                                                    </div>
                                                    <!-- Desktop Layout -->
                                                    <div class="hidden sm:block">
                                                        @if($progress->surah)
                                                            <p class="font-semibold text-gray-900 text-base sm:text-lg">{{ $progress->surah }}</p>
                                                        @else
                                                            <p class="font-semibold text-gray-900 text-base sm:text-lg">Juz {{ $progress->juz }}</p>
                                                        @endif
                                                        @if($progress->start_page && $progress->end_page)
                                                            <p class="text-sm text-gray-600">Halaman {{ $progress->start_page }}-{{ $progress->end_page }} ({{ $progress->end_page - $progress->start_page + 1 }} halaman)</p>
                                                        @endif
                                                        @if($progress->start_ayah && $progress->end_ayah)
                                                            <p class="text-sm text-gray-600">Ayat {{ $progress->start_ayah }}-{{ $progress->end_ayah }} ({{ $progress->end_ayah - $progress->start_ayah + 1 }} ayat)</p>
                                                        @endif
                                                        <div class="flex flex-wrap items-center gap-2 mt-2">
                                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                                Setoran ke-{{ $progress->setoran_number }}
                                                            </span>
                                                            <span class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($progress->date)->format('d M Y') }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex sm:flex-col sm:items-end justify-between sm:justify-center sm:text-right">
                                                <div class="text-2xl sm:text-3xl font-bold text-blue-600">+{{ $progress->amount }}%</div>
                                                <div class="text-xs sm:text-sm text-gray-500">Progress</div>
                                            </div>
                                        </div>
                                @endforeach
                            @else
                                <div class="text-center py-12">
                                    <div class="inline-block p-4 rounded-full bg-gradient-to-r from-gray-200 to-gray-300 mb-4">
                                        <svg class="w-12 h-12 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                    </div>
                                    <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada progress</h3>
                                    <p class="text-gray-600 max-w-md mx-auto">Progress hafalan akan muncul di sini setelah guru menambahkan setoran untuk anak Anda</p>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="absolute -top-4 -right-4 w-24 h-24 bg-gradient-to-br from-green-200 to-teal-200 rounded-full opacity-20"></div>
                </div>
            @else
                <!-- No Student Found -->
                <div class="bg-white rounded-2xl modern-shadow overflow-hidden card-hover relative">
                    <div class="absolute inset-0 bg-gradient-to-r from-white to-gray-50 rounded-2xl"></div>
                    <div class="relative z-10 p-8 sm:p-12 text-center">
                        <div class="mx-auto h-20 w-20 sm:h-24 sm:w-24 bg-gradient-to-r from-blue-100 to-indigo-100 rounded-full flex items-center justify-center mb-4 sm:mb-6 floating-animation">
                            <svg class="h-10 w-10 sm:h-12 sm:w-12 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-900 mb-3 sm:mb-4">Data Anak Tidak Ditemukan</h3>
                        <p class="text-gray-600 mb-6 sm:mb-8 max-w-md mx-auto text-base sm:text-lg px-4">Silakan hubungi admin untuk menghubungkan akun Anda dengan data anak.</p>
                        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-4 sm:p-6 inline-block border border-blue-100">
                            <p class="text-xs sm:text-sm text-gray-700">Username Anda: <span class="font-bold text-blue-600 text-sm sm:text-lg">{{ auth()->user()->username }}</span></p>
                        </div>
                    </div>
                    <div class="absolute -bottom-6 sm:-bottom-8 -left-6 sm:-left-8 w-24 h-24 sm:w-32 sm:h-32 bg-gradient-to-tr from-blue-200 to-indigo-200 rounded-full opacity-20"></div>
                </div>
            @endif
        </div>
    </div>

    @if($student)
    <script>
        function confirmLogout() {
            return confirm('Apakah Anda yakin ingin logout?');
        }

        const ctx = document.getElementById('progressChart').getContext('2d');
        const juzData = @json($juzProgress);

        const progressChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: Array.from({length: 30}, (_, i) => `Juz ${i + 1}`),
                datasets: [{
                    label: 'Halaman Hafalan',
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
                        max: 100,
                        suggestedMax: 100,
                        ticks: {
                            stepSize: 10,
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
    @endif
</body>
</html>
