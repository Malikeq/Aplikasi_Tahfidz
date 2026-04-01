<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kelola Siswa - Aplikasi Tahfidz</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        function submitStudentForm(event) {
            event.preventDefault();
            const btn = document.getElementById('createStudentSubmitBtn');
            if (btn.disabled) return;
            const form = event.target;
            const formData = new FormData(form);
            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json().then(data => {
                if (!response.ok) {
                    if (data.errors) {
                        // Translate common validation messages to Indonesian
                        const errorMessages = Object.values(data.errors).flat().map(msg => {
                            if (msg.includes('has already been taken')) {
                                return 'NISN sudah digunakan oleh siswa lain.';
                            }
                            return msg;
                        }).join(', ');
                        throw new Error(errorMessages);
                    }
                    throw new Error(data.message || 'Validasi gagal');
                }
                return data;
            }))
            .then(data => {
                if (data.success) {
                    closeCreateStudentModal();
                    const successDiv = document.createElement('div');
                    successDiv.id = 'successAlert';
                    successDiv.className = 'mt-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded';
                    successDiv.textContent = data.message;
                    document.querySelector('.py-12').prepend(successDiv);
                    setTimeout(() => {
                        successDiv.remove();
                    }, 3000);
                    location.reload();
                } else {
                    showErrorNotification(data.message || 'Terjadi kesalahan');
                }
            })
            .catch(error => {
                showErrorNotification(error.message);
            });
        }

        function showErrorNotification(message) {
            const errorDiv = document.createElement('div');
            errorDiv.className = 'fixed top-4 right-4 z-50 bg-red-100 border border-red-400 text-red-700 px-6 py-3 rounded-lg shadow-lg';
            errorDiv.innerHTML = `
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    ${message}
                </div>
            `;
            document.body.appendChild(errorDiv);
            setTimeout(() => {
                errorDiv.remove();
            }, 5000);
        }

        function submitEditStudentForm(event) {
            event.preventDefault();
            const btn = document.querySelector('#editStudentModal button[type="submit"]');
            if (btn.disabled) return;
            const form = event.target;
            const formData = new FormData(form);
            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json().then(data => {
                if (!response.ok) {
                    if (data.errors) {
                        const errorMessages = Object.values(data.errors).flat().map(msg => {
                            if (msg.includes('has already been taken')) {
                                return 'NISN sudah digunakan oleh siswa lain.';
                            }
                            return msg;
                        }).join(', ');
                        throw new Error(errorMessages);
                    }
                    throw new Error(data.message || 'Validasi gagal');
                }
                return data;
            }))
            .then(data => {
                if (data.success) {
                    closeEditStudentModal();
                    showSuccessNotification(data.message || 'Siswa berhasil diperbarui');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showErrorNotification(data.message || 'Terjadi kesalahan');
                }
            })
            .catch(error => {
                showErrorNotification(error.message);
            });
        }
    </script>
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
        .sidebar-collapsed .logout-btn {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.15), 0 10px 10px -5px rgba(0, 0, 0, 0.1);
        }
        .no-scroll-x {
            overflow-x: hidden;
        }
        .sidebar-link {
            transition: all 0.3s ease;
        }
        .sidebar-link:hover {
            transform: translateX(5px) scale(1.02);
            box-shadow: 0 8px 25px rgba(99, 102, 241, 0.3);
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
                <a href="{{ route('admin.dashboard') }}" class="group flex items-center px-4 py-3 text-white hover:bg-gradient-to-r hover:from-indigo-500 hover:to-blue-300 rounded-xl transition-all duration-300 mb-2 shadow-md hover:shadow-lg hover:scale-105 transform {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-blue-500 to-indigo-500 shadow-xl scale-105' : '' }}">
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
                <a href="{{ route('admin.students') }}" class="group flex items-center px-4 py-3 text-white hover:bg-gradient-to-r hover:from-indigo-500 hover:to-blue-500 rounded-xl transition-all duration-300 mb-2 shadow-md hover:shadow-lg hover:scale-105 transform {{ request()->routeIs('admin.students*') ? 'bg-gradient-to-r from-blue-500 to-indigo-500 shadow-xl scale-105' : '' }}">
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
                    <button type="submit" class="logout-btn w-full bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-4 py-3 rounded-xl transition-all duration-300 flex items-center justify-center transform hover:-translate-y-1 border border-red-400/30">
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
        <!-- Breadcrumb -->
        <div class="mb-6">
            <nav class="flex" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-4">
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="text-gray-400 hover:text-gray-500">
                            <svg class="flex-shrink-0 h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                            </svg>
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="flex-shrink-0 h-5 w-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="ml-4 text-sm font-medium text-gray-500">Kelola Siswa</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>

        <!-- Header -->
        <div class="mb-8">
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Kelola Siswa</h2>
                    <p class="text-gray-600 mt-1">Kelola data siswa dan progress hafalan</p>
                </div>
                <button onclick="openCreateStudentModal()" class="bg-blue-500 hover:bg-blue-600 hover:transform hover:-translate-y-1 hover:scale-105 text-white px-4 py-2 rounded-lg font-medium transition-all duration-200 shadow-lg hover:shadow-xl flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Tambah Siswa
                </button>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
                <div class="modern-card p-8 text-white card-hover hover-lift relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl"></div>
                    <div class="relative z-10 flex items-center">
                        <div class="p-4 rounded-full glass-effect">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-6">
                            <p class="text-blue-100 text-sm font-medium uppercase tracking-wide">Total Siswa</p>
                            <p class="text-4xl font-bold mt-1">{{ $students->count() }}</p>
                            <p class="text-blue-200 text-sm mt-1">Siswa terdaftar</p>
                        </div>
                    </div>
                    <div class="absolute -bottom-4 -right-4 w-24 h-24 bg-white/10 rounded-full"></div>
                </div>
            <div class="modern-card p-8 text-white card-hover hover-lift relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-r from-green-600 to-emerald-700 rounded-2xl"></div>
                <div class="relative z-10 flex items-center">
                    <div class="p-4 rounded-full glass-effect">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-6">
                        <p class="text-green-100 text-sm font-medium uppercase tracking-wide">Siswa Aktif</p>
                        <p class="text-4xl font-bold mt-1">{{ $students->count() }}</p>
                        <p class="text-green-200 text-sm mt-1">Dengan progress</p>
                    </div>
                </div>
                <div class="absolute -bottom-4 -right-4 w-24 h-24 bg-white/10 rounded-full"></div>
            </div>
            <div class="modern-card p-8 text-white card-hover hover-lift relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-r from-yellow-600 to-orange-700 rounded-2xl"></div>
                <div class="relative z-10 flex items-center">
                    <div class="p-4 rounded-full glass-effect">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-6">
                        <p class="text-yellow-100 text-sm font-medium uppercase tracking-wide">Progress Rata-rata</p>
                        @php
                            $totalProgress = $students->sum(function($student) {
                                return $student->progress()->sum('amount');
                            });
                            $totalPossible = $students->count() * 30 * 100;
                            $avgProgress = $totalPossible > 0 ? ($totalProgress / $totalPossible) * 100 : 0;
                        @endphp
                        <p class="text-4xl font-bold mt-1">{{ round($avgProgress, 1) }}%</p>
                        <p class="text-yellow-200 text-sm mt-1">Rata-rata progress</p>
                    </div>
                </div>
                <div class="absolute -bottom-4 -right-4 w-24 h-24 bg-white/10 rounded-full"></div>
            </div>
            <div class="modern-card p-8 text-white card-hover hover-lift relative overflow-hidden min-h-[180px] group">
                <div class="absolute inset-0 bg-gradient-to-r from-purple-600 to-pink-700 rounded-2xl"></div>
                <div class="relative z-10 flex items-center">
                    <div class="p-4 rounded-full glass-effect">
                        <svg class="w-8 h-8 group-hover:scale-110 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <div class="ml-6">
                        <p class="text-purple-100 text-sm font-medium uppercase tracking-wide">Juz Terselesaikan</p>
                        @php
                            $completedJuz = 0;
                            foreach($students as $student) {
                                for($juz = 1; $juz <= 30; $juz++) {
                                    $juzProgress = $student->progress()->where('juz', $juz)->sum('amount');
                                    if($juzProgress >= 100) {
                                        $completedJuz++;
                                    }
                                }
                            }
                        @endphp
                        <p class="text-4xl font-bold mt-1">{{ $completedJuz }}</p>
                        <p class="text-purple-200 text-sm mt-1">Juz yang selesai</p>
                    </div>
                </div>
                <div class="absolute -bottom-4 -right-4 w-24 h-24 bg-white/10 rounded-full"></div>
                <div class="absolute -top-6 -left-6 w-20 h-20 bg-white/5 rounded-full"></div>
            </div>
        </div>

        <!-- Students Table -->
        <div class="bg-white rounded-xl border border-gray-200 hover:shadow-xl transition-shadow duration-300">
            <div class="px-6 py-4 border-b border-gray-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <h3 class="text-lg font-medium text-gray-900">Daftar Siswa</h3>
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center space-y-2 sm:space-y-0 sm:space-x-3 w-full sm:w-auto">
                    <button onclick="openBulkClassModal('increment')" class="px-3 py-2 text-sm bg-indigo-500 hover:bg-indigo-600 hover:transform hover:-translate-y-1 hover:scale-105 text-white rounded-md transition-all duration-200 shadow-lg hover:shadow-xl">Naikkan Kelas (+1)</button>
                    <button onclick="deleteSelectedStudents()" class="px-3 py-2 text-sm bg-red-500 hover:bg-red-600 hover:transform hover:-translate-y-1 hover:scale-105 text-white rounded-md transition-all duration-200 shadow-lg hover:shadow-xl">Hapus Siswa</button>
                </div>
            </div>

            <!-- Desktop Table View -->
            <div class="hidden lg:block overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3">
                                <input type="checkbox" id="selectAll" class="h-4 w-4" />
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Siswa</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NISN</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kelas</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Orang Tua</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Progress</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($students as $student)
                        <tr class="hover:bg-gray-50 animate-fade-in" style="animation-delay: {{ $loop->index * 0.1 }}s">
                            <td class="px-6 py-4">
                                <input type="checkbox" class="rowCheckbox h-4 w-4" value="{{ $student->id }}" />
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                                            <span class="text-sm font-medium text-blue-600">
                                                {{ strtoupper(substr($student->name, 0, 2)) }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $student->name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $student->nik }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                    {{ $student->class }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $student->parentUser->name ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $totalProgress = $student->progress()->sum('amount');
                                    $totalPossible = 30 * 100; // Asumsi setiap juz maksimal 100%
                                    $progressPercent = $totalPossible > 0 ? ($totalProgress / $totalPossible) * 100 : 0;
                                    $progressPercent = min($progressPercent, 100);
                                @endphp
                                <div class="flex items-center">
                                    <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $progressPercent }}%"></div>
                                    </div>
                                    <span class="text-sm text-gray-600">{{ round($progressPercent, 1) }}%</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    <button onclick="viewProgress({{ $student->id }})" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 hover:transform hover:-translate-y-1 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200 shadow-lg hover:shadow-xl">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                        </svg>
                                        Progress
                                    </button>
                                    <button onclick="editStudent({{ $student->id }})" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md text-white bg-yellow-600 hover:bg-yellow-700 hover:-translate-y-0.5 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 transition-all duration-200 shadow-lg hover:shadow-xl" style="position: relative; z-index: 100;">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                        Edit
                                    </button>
                                    <button onclick="deleteStudent({{ $student->id }})" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md text-white bg-red-600 hover:bg-red-700 hover:transform hover:-translate-y-1 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-all duration-200 shadow-lg hover:shadow-xl">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-gray-500">Tidak ada siswa ditemukan</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile Card View -->
            <div class="lg:hidden space-y-4 p-4">
                @forelse($students as $student)
                    @php
                        $totalProgress = $student->progress()->sum('amount');
                        $totalPossible = 30 * 100;
                        $progressPercent = $totalPossible > 0 ? ($totalProgress / $totalPossible) * 100 : 0;
                        $progressPercent = min($progressPercent, 100);
                    @endphp
                    <div class="bg-gray-50 rounded-xl p-4 border border-gray-200 hover:bg-gray-100 hover:shadow-md transition-all duration-300">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center">
                                <input type="checkbox" class="rowCheckbox h-4 w-4 mr-3" value="{{ $student->id }}" />
                                <div class="flex-shrink-0 h-12 w-12">
                                    <div class="h-12 w-12 rounded-full bg-blue-100 flex items-center justify-center">
                                        <span class="text-sm font-medium text-blue-600">
                                            {{ strtoupper(substr($student->name, 0, 2)) }}
                                        </span>
                                    </div>
                                </div>
                                <div class="ml-3">
                                    <div class="text-sm font-semibold text-gray-900">{{ $student->name }}</div>
                                    <div class="text-xs text-gray-600">{{ $student->nik }}</div>
                                </div>
                            </div>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                                {{ $student->class }}
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-4 mb-3 text-xs">
                            <div>
                                <span class="text-gray-500">Orang Tua:</span>
                                <div class="font-medium text-gray-900">{{ $student->parentUser->name ?? '-' }}</div>
                            </div>
                            <div>
                                <span class="text-gray-500">Progress:</span>
                                <div class="font-medium text-gray-900">{{ round($progressPercent, 1) }}%</div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="flex justify-between items-center mb-1">
                                <span class="text-xs text-gray-600">Progress Hafalan</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full transition-all duration-500" style="width: {{ $progressPercent }}%"></div>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-2">
                            <button onclick="viewProgress({{ $student->id }})" class="flex-1 inline-flex items-center justify-center px-3 py-2 border border-transparent text-xs font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 hover:transform hover:-translate-y-1 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200 shadow-lg hover:shadow-xl">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                                Progress
                            </button>
                            <button onclick="editStudent({{ $student->id }})" class="flex-1 inline-flex items-center justify-center px-3 py-2 border border-transparent text-xs font-medium rounded-md text-white bg-yellow-600 hover:bg-yellow-700 hover:-translate-y-0.5 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 transition-all duration-200 shadow-lg hover:shadow-xl">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                                Edit
                            </button>
                            <button onclick="deleteStudent({{ $student->id }})" class="flex-1 inline-flex items-center justify-center px-3 py-2 border border-transparent text-xs font-medium rounded-md text-white bg-red-600 hover:bg-red-700 hover:transform hover:-translate-y-1 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-all duration-200 shadow-lg hover:shadow-xl">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                                Hapus
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8">
                        <div class="inline-block p-4 rounded-full bg-gradient-to-r from-gray-200 to-gray-300 mb-4">
                            <svg class="w-12 h-12 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak ada siswa ditemukan</h3>
                        <p class="text-gray-600">Belum ada siswa yang terdaftar dalam sistem</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Create Student Modal -->
    <div id="createStudentModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 h-screen w-full hidden">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md hover-lift">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center space-x-3">
                        <div class="p-2 bg-green-100 rounded-xl">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">Tambah Siswa Baru</h3>
                    </div>
                    <button onclick="closeCreateStudentModal()" class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <form method="POST" action="{{ route('admin.students.create') }}" class="space-y-5" id="createStudentForm" onsubmit="submitStudentForm(event)">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Orang Tua</label>
                        <select name="user_id" required onchange="onParentSelectForStudent(this.value)" class="w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200">
                            <option value="">Pilih Orang Tua</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                        @error('user_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Siswa</label>
                        <input type="text" name="name" oninput="this.value = this.value.replace(/[^A-Za-z\s]/g, '').replace(/\b\w/g, l => l.toUpperCase())" pattern="[A-Za-z\s]+" title="Hanya huruf dan spasi yang diperbolehkan" required class="w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200">
                        @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">NISN</label>
                        <input type="text" name="nik" oninput="this.value = this.value.replace(/[^0-9]/g, '').substring(0,10)" pattern="[0-9]{10}" title="Harus 10 digit angka" maxlength="10" required class="w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200">
                        @error('nik') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kelas</label>
                        <input type="text" name="class" oninput="this.value = this.value.replace(/[^0-9]/g, '').substring(0,2)" pattern="[0-9]{1,2}" title="Harus 1-2 digit angka" maxlength="2" required class="w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200">
                        @error('class') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                        <button type="button" onclick="closeCreateStudentModal()" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-yellow-600 hover:bg-yellow-700 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 transition-all duration-200 shadow-lg hover:shadow-xl">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            Batal
                        </button>
                        <button type="submit" id="createStudentSubmitBtn" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-blue-600 hover:bg-blue-700 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200 shadow-lg hover:shadow-xl" disabled>
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- View Progress Modal -->
    <div id="viewProgressModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 h-screen w-full hidden">
        <div class="relative w-full max-w-6xl h-full max-h-[90vh] bg-white rounded-2xl shadow-2xl overflow-hidden">
            <div class="flex flex-col h-full">
                <div class="flex items-center justify-between p-6 border-b border-gray-200">
                    <h3 class="text-2xl font-bold text-gray-900">Progress Hafalan Siswa</h3>
                    <button onclick="closeViewProgressModal()" class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <div id="progressContent" class="flex-1 overflow-y-auto p-6">
                    <!-- Progress content will be loaded here -->
                </div>
            </div>
        </div>
    </div>

    <!-- Bulk Class Modal -->
    <div id="bulkClassModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 h-screen w-full hidden">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md hover-lift">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center space-x-3">
                        <div class="p-2 bg-green-100 rounded-xl">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">Perbarui Kelas Massal</h3>
                    </div>
                    <button onclick="closeBulkClassModal()" class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <div id="bulkSetClassGroup" class="space-y-4 hidden">
                    <label class="block text-sm font-medium text-gray-700">Kelas Baru</label>
                    <input type="text" id="bulkClassInput" placeholder="Misal: Kelas 2" class="w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200" />
                </div>
                <div class="mt-8 flex justify-end space-x-3">
                    <button onclick="closeBulkClassModal()" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-yellow-600 hover:bg-yellow-700 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 transition-all duration-200 shadow-lg hover:shadow-xl">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        Batal
                    </button>
                    <button id="bulkConfirmBtn" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-blue-600 hover:bg-blue-700 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200 shadow-lg hover:shadow-xl">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Student Modal -->
    <div id="editStudentModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 h-screen w-full hidden">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md hover-lift">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center space-x-3">
                        <div class="p-2 bg-blue-100 rounded-xl">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">Edit Siswa</h3>
                    </div>
                    <button onclick="closeEditStudentModal()" class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <form id="editStudentForm" method="POST" onsubmit="submitEditStudentForm(event)" class="space-y-5">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Orang Tua</label>
                        <select name="user_id" id="editStudentParent" class="w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200">
                            <option value="">Pilih Orang Tua</option>
                            @foreach($users as $parent)
                                <option value="{{ $parent->id }}">{{ $parent->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Siswa</label>
                        <input type="text" name="name" id="editStudentName" oninput="this.value = this.value.replace(/[^A-Za-z\s]/g, '').replace(/\b\w/g, l => l.toUpperCase())" pattern="[A-Za-z\s]+" title="Hanya huruf dan spasi yang diperbolehkan" required class="w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">NISN</label>
                        <input type="text" name="nik" id="editStudentNik" oninput="this.value = this.value.replace(/[^0-9]/g, '').substring(0,10)" pattern="[0-9]{10}" title="Harus 10 digit angka" maxlength="10" required class="w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kelas</label>
                        <input type="text" name="class" id="editStudentClass" oninput="this.value = this.value.replace(/[^0-9]/g, '').substring(0,2)" pattern="[0-9]{1,2}" title="Harus 1-2 digit angka" maxlength="2" required class="w-full px-4 py-3 border border-gray-300 rounded-xl shadow-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200">
                    </div>
                    <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                        <button type="button" onclick="closeEditStudentModal()" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-yellow-600 hover:bg-yellow-700 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 transition-all duration-200 shadow-lg hover:shadow-xl">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            Batal
                        </button>
                        <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-blue-600 hover:bg-blue-700 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200 hover:shadow-xl">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </div>

    @if ($errors->any())
    <script>
        openCreateStudentModal();
    </script>
    @endif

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

        function validateStudentForm() {
            const modal = document.getElementById('createStudentModal');
            if (!modal) return;
            const name = modal.querySelector('input[name="name"]').value.trim();
            const nik = modal.querySelector('input[name="nik"]').value;
            const classValue = modal.querySelector('input[name="class"]').value;
            const btn = modal.querySelector('#createStudentSubmitBtn');
            const valid = name !== '' && nik.length === 10 && classValue !== '';
            btn.disabled = !valid;
            if (valid) {
                btn.classList.remove('bg-gray-400', 'hover:bg-gray-500');
                btn.classList.add('bg-blue-500', 'hover:bg-blue-600');
            } else {
                btn.classList.remove('bg-blue-500', 'hover:bg-blue-600');
                btn.classList.add('bg-gray-400', 'hover:bg-gray-500');
            }
        }


        function openCreateStudentModal() {
            const modal = document.getElementById('createStudentModal');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex', 'items-center', 'justify-center', 'p-4');
                // Reset form
                const form = modal.querySelector('form');
                if (form) {
                    form.reset();
                    form.addEventListener('submit', submitStudentForm);
                }
                // Reset input states
                const nameInput = modal.querySelector('input[name="name"]');
                const nikInput = modal.querySelector('input[name="nik"]');
                const classInput = modal.querySelector('input[name="class"]');
                if (nameInput && nikInput) {
                    nameInput.value = '';
                    nikInput.value = '';
                    classInput.value = '';
                }
                // Reset select
                const parentSelect = modal.querySelector('select[name="user_id"]');
                if (parentSelect) {
                    parentSelect.value = '';
                }
                // Add event listeners
                nameInput.addEventListener('input', validateStudentForm);
                nikInput.addEventListener('input', validateStudentForm);
                classInput.addEventListener('input', validateStudentForm);
                // Initial validation
                validateStudentForm();
            }
        }

        function closeCreateStudentModal() {
            const modal = document.getElementById('createStudentModal');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex', 'items-center', 'justify-center', 'p-4');
            }
        }


        function onParentSelectForStudent(parentId) {
            const nameInput = document.querySelector('#createStudentModal input[name="name"]');
            const nikInput = document.querySelector('#createStudentModal input[name="nik"]');

            // Reset input fields first
            nameInput.value = '';
            nikInput.value = '';

            if (!parentId) {
                return;
            }

            // Fetch student data for the selected parent
            fetch(`/admin/users/${parentId}/student`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.student) {
                        nameInput.value = data.student.name || '';
                        nikInput.value = data.student.nik || '';
                    } else if (data.child_name || data.child_nik) {
                        nameInput.value = data.child_name || '';
                        nikInput.value = data.child_nik || '';
                    } else {
                        nameInput.value = '';
                        nikInput.value = '';
                    }
                })
                .catch(() => {
                    // Leave fields as is in case of error
                });
                validateStudentForm();
        }

        // Bulk class helpers
        let currentBulkAction = null;

        function openBulkClassModal(action) {
            currentBulkAction = action; // 'increment' atau 'set'
            const modal = document.getElementById('bulkClassModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex', 'items-center', 'justify-center', 'p-4');
            const group = document.getElementById('bulkSetClassGroup');
            if (action === 'set') {
                group.classList.remove('hidden');
            } else {
                group.classList.add('hidden');
            }
        }

        function closeBulkClassModal() {
            const modal = document.getElementById('bulkClassModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex', 'items-center', 'justify-center', 'p-4');
        }

        function deleteSelectedStudents() {
            const ids = Array.from(document.querySelectorAll('.rowCheckbox:checked')).map(cb => parseInt(cb.value));
            if (ids.length === 0) {
                showErrorNotification('Pilih minimal satu siswa.');
                return;
            }
            if (confirm('Apakah Anda yakin ingin menghapus ' + ids.length + ' siswa yang dipilih?')) {
                fetch('/admin/students/bulk-delete', {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ ids: ids })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showSuccessNotification(data.message || 'Siswa berhasil dihapus');
                        setTimeout(() => location.reload(), 1500);
                    } else {
                        showErrorNotification('Gagal menghapus siswa: ' + data.message);
                    }
                })
                .catch(() => {
                    showErrorNotification('Terjadi kesalahan saat menghapus siswa');
                });
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            const selectAll = document.getElementById('selectAll');
            if (selectAll) {
                selectAll.addEventListener('change', (e) => {
                    document.querySelectorAll('.rowCheckbox').forEach(cb => cb.checked = e.target.checked);
                });
            }

            document.getElementById('bulkConfirmBtn').addEventListener('click', () => {
                const ids = Array.from(document.querySelectorAll('.rowCheckbox:checked')).map(cb => parseInt(cb.value));
                if (ids.length === 0) {
                    showErrorNotification('Pilih minimal satu siswa.');
                    return;
                }

                const payload = {
                    student_ids: ids,
                    action: currentBulkAction,
                };
                if (currentBulkAction === 'set') {
                    const newClass = document.getElementById('bulkClassInput').value.trim();
                    if (!newClass) {
                        showErrorNotification('Isi kelas baru.');
                        return;
                    }
                    payload.class = newClass;
                }

                fetch('/admin/students/bulk-class', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                })
                .then(r => r.json())
                .then(res => {
                    if (res.success) {
                        closeBulkClassModal();
                        showSuccessNotification(res.message || 'Kelas berhasil diperbarui');
                        setTimeout(() => location.reload(), 1500);
                    } else {
                        showErrorNotification(res.message || 'Gagal memperbarui kelas massal');
                    }
                })
                .catch(() => {
                    showErrorNotification('Terjadi kesalahan saat memperbarui kelas massal');
                });
        });
        });

        function closeCreateStudentModal() {
            document.getElementById('createStudentModal').classList.add('hidden');
        }

        function viewProgress(id) {
            fetch(`/admin/students/${id}/progress`)
                .then(response => response.json())
                .then(data => {
                    const student = data.student;
                    const progressData = data.progressData;
                    const overallProgress = data.overallProgress;
                    const recentProgress = data.recentProgress;
                    const completedJuz = data.completedJuz;

                    let progressHtml = `
                        <div class="mb-8">
                            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl p-6 text-white mb-6">
                                <div class="flex items-center space-x-4">
                                    <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center">
                                        <span class="text-2xl font-bold">${student.name.charAt(0).toUpperCase()}</span>
                                    </div>
                                    <div>
                                        <h4 class="text-2xl font-bold">${student.name}</h4>
                                        <p class="text-blue-100">NISN: ${student.nik} | Kelas: ${student.class}</p>
                                        <p class="text-blue-100">Orang Tua: ${student.parent_user ? student.parent_user.name : 'Tidak ada'}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-white rounded-xl p-6 shadow-lg border border-gray-100 mb-6">
                                <h5 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                    </svg>
                                    Progress Keseluruhan
                                </h5>
                                <div class="flex items-center">
                                    <span class="text-sm font-medium text-gray-700 mr-4">Progress:</span>
                                    <div class="flex-1 bg-gray-200 rounded-full h-4 mx-2 overflow-hidden">
                                        <div class="bg-gradient-to-r from-green-500 to-emerald-500 h-4 rounded-full transition-all duration-500" style="width: ${overallProgress}%"></div>
                                    </div>
                                    <span class="text-lg font-bold text-gray-900">${overallProgress}%</span>
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                            <div class="bg-white rounded-xl p-6 shadow-lg border border-gray-100">
                                <h5 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                    Progress Hafalan (1-30 Juz)
                                </h5>
                                <div class="space-y-3 max-h-96 overflow-y-auto">
                    `;

                    // Generate progress bars for each juz based on real data
                    for (let i = 1; i <= 30; i++) {
                        const progress = progressData[i] || 0;
                        const progressPercent = Math.min(progress, 100); // Cap at 100%
                        const colorClass = progressPercent >= 100 ? 'from-green-500 to-emerald-500' :
                                          progressPercent >= 50 ? 'from-yellow-500 to-orange-500' : 'from-blue-500 to-indigo-500';

                        progressHtml += `
                            <div class="flex items-center space-x-3 p-2 rounded-lg hover:bg-gray-50 transition-colors">
                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                    <span class="text-xs font-bold text-blue-600">${i}</span>
                                </div>
                                <div class="flex-1">
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-sm font-medium text-gray-700">Juz ${i}</span>
                                        <span class="text-sm font-semibold text-gray-900">${Math.round(progressPercent)}%</span>
                                    </div>
                                    <div class="bg-gray-200 rounded-full h-2 overflow-hidden">
                                        <div class="bg-gradient-to-r ${colorClass} h-2 rounded-full transition-all duration-500" style="width: ${progressPercent}%"></div>
                                    </div>
                                </div>
                            </div>
                        `;
                    }

                    progressHtml += `
                                </div>
                            </div>
                            <div class="bg-white rounded-xl p-6 shadow-lg border border-gray-100">
                                <h5 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Riwayat Setoran Terbaru
                                </h5>
                                <div class="space-y-4 max-h-96 overflow-y-auto">
                    `;

                    if (recentProgress.length > 0) {
                        // recentProgress sudah diberi setoran_number dari API (berdasarkan urutan kronologis)
                        recentProgress.forEach(progress => {
                            const date = new Date(progress.date);
                            progressHtml += `
                                    <div class="bg-gradient-to-br from-white to-gray-50 p-4 rounded-xl border border-gray-200 shadow-sm hover-lift hover:shadow-lg transition-all duration-300">
                                        <div class="flex justify-between items-start">
                                            <div class="flex items-center space-x-3">
                                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                                    <span class="text-sm font-bold text-blue-600">J${progress.juz}</span>
                                                </div>
                                                <div>
                                                    <span class="font-semibold text-gray-900">Juz ${progress.juz}</span>
                                                    <p class="text-xs text-gray-500">${date.toLocaleDateString('id-ID')}</p>
                                                </div>
                                            </div>
                                            <button onclick="deleteProgress(${progress.id})" class="p-2 text-red-500 hover:text-red-700 hover:bg-red-50 rounded-lg transition-all duration-200 hover:scale-110" title="Hapus setoran">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        </div>
                                        <div class="mt-3">
                                            <p class="text-sm text-gray-700 mb-2">${progress.detail || 'Setoran hafalan'}</p>
                                            <div class="flex flex-wrap gap-2 text-xs">
                                                ${progress.surah ? `<span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full">📖 ${progress.surah}</span>` : ''}
                                                ${(progress.start_ayah && progress.end_ayah) ? `<span class="bg-green-100 text-green-800 px-2 py-1 rounded-full">🔢 ${progress.start_ayah}-${progress.end_ayah}</span>` : ''}
                                                ${(progress.start_page && progress.end_page) ? `<span class="bg-purple-100 text-purple-800 px-2 py-1 rounded-full">📄 ${progress.start_page}-${progress.end_page}</span>` : ''}
                                                <span class="bg-emerald-100 text-emerald-800 px-2 py-1 rounded-full">✅ +${progress.amount}%</span>
                                            </div>
                                            <p class="text-xs text-gray-400 mt-2">Setoran ke-${progress.setoran_number}</p>
                                        </div>
                                    </div>
                                `;
                        });
                    } else {
                        progressHtml += `
                            <div class="text-center text-gray-500 py-8">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <p class="mt-2">Belum ada riwayat setoran</p>
                            </div>
                        `;
                    }

                    progressHtml += `
                                </div>
                            </div>
                        </div>
                    `;

                    document.getElementById('progressContent').innerHTML = progressHtml;
                    const progressModal = document.getElementById('viewProgressModal');
                    progressModal.setAttribute('data-student-id', id);
                    progressModal.classList.remove('hidden');
                    progressModal.classList.add('flex', 'items-center', 'justify-center', 'p-4');
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Gagal memuat progress siswa');
                });
        }

        function closeViewProgressModal() {
            const modal = document.getElementById('viewProgressModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex', 'items-center', 'justify-center', 'p-4');
        }

        function deleteProgress(progressId) {
            if (confirm('Apakah Anda yakin ingin menghapus riwayat setoran ini?')) {
                fetch(`/admin/progress/${progressId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        // Refresh the progress modal
                        const studentId = document.getElementById('viewProgressModal').getAttribute('data-student-id');
                        if (studentId) {
                            viewProgress(studentId);
                        }
                    } else {
                        alert('Gagal menghapus riwayat setoran: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Gagal menghapus riwayat setoran. Silakan coba lagi.');
                });
            }
        }

        function editStudent(id) {
            console.log('Edit student clicked for id:', id);
            fetch(`/admin/students/${id}/edit`)
                .then(response => {
                    console.log('Fetch response:', response);
                    return response.json();
                })
                .then(student => {
                    console.log('Student data:', student);
                    document.getElementById('editStudentName').value = student.name;
                    document.getElementById('editStudentNik').value = student.nik;
                    document.getElementById('editStudentClass').value = student.class || '';
                    document.getElementById('editStudentParent').value = student.user_id || '';

                    // Set form action
                    document.getElementById('editStudentForm').action = `/admin/students/${id}`;

                    // Show modal
                    const editModal = document.getElementById('editStudentModal');
                    editModal.classList.remove('hidden');
                    editModal.classList.add('flex', 'items-center', 'justify-center', 'p-4');
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Gagal memuat data siswa: ' + error.message);
                });
        }

        function closeEditStudentModal() {
            const modal = document.getElementById('editStudentModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex', 'items-center', 'justify-center', 'p-4');
        }

        function deleteStudent(id) {
            if (confirm('Apakah Anda yakin ingin menghapus siswa ini?')) {
                fetch(`/admin/students/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        showSuccessNotification(data.message || 'Siswa berhasil dihapus');
                        setTimeout(() => location.reload(), 1500);
                    } else {
                        showErrorNotification('Gagal menghapus siswa: ' + (data.message || 'Terjadi kesalahan'));
                    }
                })
                .catch(() => {
                    showErrorNotification('Terjadi kesalahan saat menghapus siswa');
                });
            }
        }

        function showSuccessNotification(message) {
            const successDiv = document.createElement('div');
            successDiv.className = 'fixed top-4 right-4 z-50 bg-green-100 border border-green-400 text-green-700 px-6 py-3 rounded-lg shadow-lg';
            successDiv.innerHTML = `
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    ${message}
                </div>
            `;
            document.body.appendChild(successDiv);
            setTimeout(() => {
                successDiv.remove();
            }, 3000);
        }
    </script>
</body>
</html>
