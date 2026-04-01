<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kelola User - Aplikasi Tahfidz</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
                transform: translateX(0);
                width: 18rem;
                max-width: 85vw;
                z-index: 9999;
            }
            #sidebar.sidebar-collapsed {
                width: 6rem;
                max-width: 6rem;
            }
            #mainContent {
                margin-left: 0;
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
                <a href="{{ route('admin.users') }}" class="group flex items-center px-4 py-3 text-white hover:bg-gradient-to-r hover:from-indigo-500 hover:to-blue-500 rounded-xl transition-all duration-300 mb-2 shadow-md hover:shadow-lg hover:scale-105 transform {{ request()->routeIs('admin.users*') ? 'bg-gradient-to-r from-blue-500 to-indigo-500 shadow-xl scale-105' : '' }}">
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


        <!-- Main Content -->
        <div id="mainContent" class="flex-1 ml-64 transition-all duration-300">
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
                            <span class="ml-4 text-sm font-medium text-gray-500">Kelola User</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>

        <!-- Header -->
        <div class="mb-8">
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Kelola User</h2>
                    <p class="text-gray-600 mt-1">Kelola akun guru dan orang tua</p>
                </div>
                <button onclick="openCreateUserModal()" class="bg-blue-500 hover:bg-blue-600 hover:-translate-y-0.5 hover:scale-105 text-white px-4 py-2 rounded-lg font-medium transition-all duration-200 shadow-lg hover:shadow-xl flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Tambah User
                </button>
            </div>
            @if(session('success'))
                <div id="successAlert" class="mt-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div id="errorAlert" class="mt-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="modern-card p-8 text-white card-hover hover-lift relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl"></div>
                <div class="relative z-10 flex items-center">
                    <div class="p-4 rounded-full glass-effect">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-6">
                        <p class="text-blue-100 text-sm font-medium uppercase tracking-wide">Total Users</p>
                        <p class="text-4xl font-bold mt-1">{{ $users->count() }}</p>
                        <p class="text-blue-200 text-sm mt-1">Users terdaftar</p>
                    </div>
                </div>
                <div class="absolute -bottom-4 -right-4 w-24 h-24 bg-white/10 rounded-full"></div>
            </div>
            <div class="modern-card p-8 text-white card-hover hover-lift relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-r from-green-600 to-emerald-700 rounded-2xl"></div>
                <div class="relative z-10 flex items-center">
                    <div class="p-4 rounded-full glass-effect">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <div class="ml-6">
                        <p class="text-green-100 text-sm font-medium uppercase tracking-wide">Guru</p>
                        <p class="text-4xl font-bold mt-1">{{ $users->where('role', 'teacher')->count() }}</p>
                        <p class="text-green-200 text-sm mt-1">Guru terdaftar</p>
                    </div>
                </div>
                <div class="absolute -bottom-4 -right-4 w-24 h-24 bg-white/10 rounded-full"></div>
            </div>
            <div class="modern-card p-8 text-white card-hover hover-lift relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-r from-purple-600 to-pink-700 rounded-2xl"></div>
                <div class="relative z-10 flex items-center">
                    <div class="p-4 rounded-full glass-effect">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-6">
                        <p class="text-purple-100 text-sm font-medium uppercase tracking-wide">Orang Tua</p>
                        <p class="text-4xl font-bold mt-1">{{ $users->where('role', 'parent')->count() }}</p>
                        <p class="text-purple-200 text-sm mt-1">Orang tua terdaftar</p>
                    </div>
                </div>
                <div class="absolute -bottom-4 -right-4 w-24 h-24 bg-white/10 rounded-full"></div>
            </div>
        </div>

        <!-- Users Table -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 hover:shadow-xl transition-shadow duration-300">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Daftar User</h3>
            </div>

            <!-- Desktop Table View -->
            <div class="hidden lg:block overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">USERNAME/NISN</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NAMA ANAK</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Dibuat</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($users as $user)
                        <tr class="hover:bg-blue-50/50 transition-colors duration-200 animate-fade-in" style="animation-delay: {{ $loop->index * 0.1 }}s">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                                            <span class="text-sm font-medium text-blue-600">
                                                {{ strtoupper(substr($user->name, 0, 2)) }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                    {{ $user->role === 'admin' ? 'bg-blue-100 text-blue-800' :
                                       ($user->role === 'teacher' ? 'bg-green-100 text-green-800' : 'bg-purple-100 text-purple-800') }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $user->username }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                @if($user->role === 'parent')
                                    {{ $user->child_name ?? '-' }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $user->email }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $user->created_at->format('d M Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    @if($user->id !== auth()->id())
                                        <button data-user-id="{{ $user->id }}" class="js-edit-user inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md text-white bg-yellow-600 hover:bg-yellow-700 hover:-translate-y-0.5 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 transition-all duration-200 shadow-lg hover:shadow-xl" style="position: relative; z-index: 100;">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                            Edit
                                        </button>
                                    @endif
                                    @if($user->role !== 'admin' && $user->id !== auth()->id())
                                        <button data-user-id="{{ $user->id }}" class="js-delete-user inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md text-white bg-red-600 hover:bg-red-700 hover:-translate-y-0.5 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-all duration-200 shadow-lg hover:shadow-xl">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                            Hapus
                                        </button>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-gray-500">Tidak ada user ditemukan</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile Card View -->
            <div class="lg:hidden space-y-4 p-4">
                @forelse($users as $user)
                    <div class="bg-gray-50 rounded-xl p-4 border border-gray-200 hover:bg-gray-100 hover:shadow-md transition-all duration-300">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-12 w-12">
                                    <div class="h-12 w-12 rounded-full bg-blue-100 flex items-center justify-center">
                                        <span class="text-sm font-medium text-blue-600">
                                            {{ strtoupper(substr($user->name, 0, 2)) }}
                                        </span>
                                    </div>
                                </div>
                                <div class="ml-3">
                                    <div class="text-sm font-semibold text-gray-900">{{ $user->name }}</div>
                                    <div class="text-xs text-gray-600">{{ $user->username }}</div>
                                </div>
                            </div>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold
                                {{ $user->role === 'admin' ? 'bg-blue-100 text-blue-800' :
                                   ($user->role === 'teacher' ? 'bg-green-100 text-green-800' : 'bg-purple-100 text-purple-800') }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-4 mb-3 text-xs">
                            <div>
                                <span class="text-gray-500">Email:</span>
                                <div class="font-medium text-gray-900">{{ $user->email ?: '-' }}</div>
                            </div>
                            <div>
                                <span class="text-gray-500">Dibuat:</span>
                                <div class="font-medium text-gray-900">{{ $user->created_at->format('d M Y') }}</div>
                            </div>
                        </div>

                        @if($user->role === 'parent')
                        <div class="mb-3 text-xs">
                            <span class="text-gray-500">Nama Anak:</span>
                            <div class="font-medium text-gray-900">{{ $user->child_name ?? '-' }}</div>
                        </div>
                        @endif

                        <div class="flex flex-wrap gap-2">
                            @if($user->id !== auth()->id())
                                <button data-user-id="{{ $user->id }}" class="js-edit-user flex-1 inline-flex items-center justify-center px-3 py-2 border border-transparent text-xs font-medium rounded-md text-white bg-yellow-600 hover:bg-yellow-700 hover:transform hover:-translate-y-1 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 transition-all duration-200 shadow-lg hover:shadow-xl">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                    Edit
                                </button>
                            @endif
                            @if($user->role !== 'admin' && $user->id !== auth()->id())
                                <button data-user-id="{{ $user->id }}" class="js-delete-user flex-1 inline-flex items-center justify-center px-3 py-2 border border-transparent text-xs font-medium rounded-md text-white bg-red-600 hover:bg-red-700 hover:transform hover:-translate-y-1 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-all duration-200 shadow-lg hover:shadow-xl">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                    Hapus
                                </button>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8">
                        <div class="inline-block p-4 rounded-full bg-gradient-to-r from-gray-200 to-gray-300 mb-4">
                            <svg class="w-12 h-12 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak ada user ditemukan</h3>
                        <p class="text-gray-600">Belum ada user yang terdaftar dalam sistem</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Modals moved to bottom of body -->

    @if ($errors->any())
    <script>
        openCreateUserModal();
    </script>
    @endif

    <script>
        // Form validation states
        let createNameValid = false;
        let createNikValid = false;
        let createChildNameValid = true;
        let createPasswordValid = false;

        // Initialize form validation when DOM is ready
        document.addEventListener('DOMContentLoaded', function() {
            if (document.getElementById('roleSelect')) {
                validateCreateForm();
            }
        });

        let editNameValid = false;
        let editNikValid = false;
        let editChildNameValid = true;
        let editPasswordValid = true;

        // Hide alerts after 3 seconds
        setTimeout(function() {
            const successAlert = document.getElementById('successAlert');
            const errorAlert = document.getElementById('errorAlert');
            if (successAlert) successAlert.style.display = 'none';
            if (errorAlert) errorAlert.style.display = 'none';
        }, 3000);
        function confirmLogout() {
            return confirm('Apakah Anda yakin ingin logout?');
        }

        // ===== EDIT MODAL FUNCTIONS =====
        function closeEditUserModal() {
            const modal = document.getElementById('editUserModal');
            hideModal(modal);
        }

        function updateEditUsernameField() {
            const role = document.getElementById('editRoleSelect').value;
            const childField = document.getElementById('editChildNameField');
            const usernameLabel = document.getElementById('editUsernameLabel');
            const nikInput = document.getElementById('editNikInput');

            if (role === 'parent') {
                if (usernameLabel) usernameLabel.textContent = 'NISN';
                if (nikInput) {
                    nikInput.placeholder = 'Masukkan 10 digit angka';
                    nikInput.maxLength = 10;
                }
                if (childField) childField.classList.remove('hidden');
            } else {
                if (usernameLabel) usernameLabel.textContent = 'Username';
                if (nikInput) {
                    nikInput.placeholder = 'Masukkan username';
                    nikInput.maxLength = 255;
                }
                if (childField) childField.classList.add('hidden');
            }
            validateEditForm();
        }

        function submitEditUserForm(event) {
            event.preventDefault();
            const form = event.target;
            const formData = new FormData(form);
            const submitBtn = document.getElementById('editSubmitBtn');
            const originalBtnText = submitBtn ? submitBtn.innerHTML : '';

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = `
                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Menyimpan...
                `;
            }

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.message) {
                    // Show success message
                    const successDiv = document.createElement('div');
                    successDiv.className = 'fixed top-4 right-4 z-50 bg-green-100 border border-green-400 text-green-700 px-6 py-3 rounded-lg shadow-lg';
                    successDiv.innerHTML = data.message;
                    document.body.appendChild(successDiv);
                    setTimeout(() => successDiv.remove(), 3000);
                }
                closeEditUserModal();
                window.location.reload();
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menyimpan data');
            })
            .finally(() => {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnText;
                }
            });
        }

        // Close modal when clicking outside
        document.addEventListener('DOMContentLoaded', function() {
            // Edit User Modal
            const editModal = document.getElementById('editUserModal');
            if (editModal) {
                editModal.addEventListener('click', function(e) {
                    if (e.target === this) {
                        closeEditUserModal();
                    }
                });
            }

            // Delete User Modal
            const deleteModal = document.getElementById('deleteUserModal');
            if (deleteModal) {
                deleteModal.addEventListener('click', function(e) {
                    if (e.target === this) {
                        closeDeleteUserModal();
                    }
                });
            }
        });
        // ===== END EDIT MODAL FUNCTIONS =====

        document.addEventListener('click', function(event) {
            const editBtn = event.target.closest('.js-edit-user');
            if (editBtn) {
                event.preventDefault();
                const id = editBtn.getAttribute('data-user-id');
                if (id) openEditUserModal(id);
                return;
            }

            const deleteBtn = event.target.closest('.js-delete-user');
            if (deleteBtn) {
                event.preventDefault();
                const id = deleteBtn.getAttribute('data-user-id');
                if (id) confirmDelete(id);
                return;
            }
        }, true);

        function deleteUser(id, deleteButton) {
            if (!confirm('Apakah Anda yakin ingin menghapus pengguna ini? Tindakan ini tidak dapat dibatalkan.')) {
                return;
            }

            if (deleteButton) {
                const originalHTML = deleteButton.innerHTML;
                deleteButton.disabled = true;
                deleteButton.innerHTML = `
                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Menghapus...
                `;

                fetch(`/admin/users/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    credentials: 'same-origin'
                })
                .then(response => {
                    if (response.redirected) {
                        window.location.href = response.url;
                        return Promise.reject('Redirecting to login');
                    }
                    return response.json();
                })
                .then(data => {
                    // Show success message
                    const successDiv = document.createElement('div');
                    successDiv.id = 'successAlert';
                    successDiv.className = 'fixed top-4 right-4 z-50 bg-green-100 border border-green-400 text-green-700 px-6 py-3 rounded-lg shadow-lg';
                    successDiv.innerHTML = `
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            ${data.message || 'Pengguna berhasil dihapus'}
                        </div>
                    `;
                    document.body.appendChild(successDiv);

                    // Remove the row from the table
                    const row = deleteButton.closest('tr');
                    if (row) {
                        row.style.transition = 'opacity 0.3s ease';
                        row.style.opacity = '0';
                        setTimeout(() => row.remove(), 300);
                    }

                    // Remove success message after 3 seconds
                    setTimeout(() => {
                        successDiv.remove();
                    }, 3000);
                })
                .catch(error => {
                    console.error('Error:', error);

                    // Show error message
                    const errorDiv = document.createElement('div');
                    errorDiv.className = 'fixed top-4 right-4 z-50 bg-red-100 border border-red-400 text-red-700 px-6 py-3 rounded-lg shadow-lg';
                    errorDiv.innerHTML = `
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            ${error.message || 'Gagal menghapus pengguna. Silakan coba lagi.'}
                        </div>
                    `;
                    document.body.appendChild(errorDiv);

                    // Remove error message after 5 seconds
                    setTimeout(() => {
                        errorDiv.remove();
                    }, 5000);

                    // Restore button
                    deleteButton.disabled = false;
                    deleteButton.innerHTML = originalHTML;
                });
            }
        }

        function editUser(id, editButton) {
            closeCreateUserModal();

            // Show modal immediately
            const modal = document.getElementById('editUserModal');
            if (modal) {
                modal.classList.remove('hidden');
                modal.style.display = 'flex !important';
                modal.style.alignItems = 'center';
                modal.style.justifyContent = 'center';
                modal.style.padding = '1rem';
                modal.style.zIndex = '9999';
            }

            if (editButton) {
                editButton.disabled = true;
            }

            fetch(`/admin/users/${id}/edit`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                credentials: 'same-origin'
            })
            .then(response => {
                if (response.redirected) {
                    window.location.href = response.url;
                    return Promise.reject('Redirecting to login');
                }
                if (!response.ok) {
                    return response.json().then(err => {
                        throw new Error(err.message || `Gagal memuat data user (HTTP ${response.status})`);
                    }).catch(() => {
                        throw new Error(`Gagal memuat data user (HTTP ${response.status})`);
                    });
                }
                return response.json();
            })
            .then(user => {
                if (user.error) {
                    throw new Error(user.message || 'Gagal memuat data user');
                }

                // Populate form fields
                const nameField = document.getElementById('editName');
                const emailField = document.getElementById('editEmail');
                const roleField = document.getElementById('editRoleSelect');
                const nikField = document.getElementById('editNikInput');
                const childNameField = document.getElementById('editChildNameInput');

                if (nameField) nameField.value = user.name;
                if (emailField) emailField.value = user.email || '';
                if (roleField) roleField.value = user.role;
                if (nikField) nikField.value = user.username;

                if (user.role === 'parent') {
                    if (childNameField) childNameField.value = user.child_name || '';
                } else {
                    if (childNameField) childNameField.value = '';
                }

                updateEditUsernameField();

                // Set form action
                const form = document.getElementById('editUserForm');
                if (form) form.action = `/admin/users/${id}`;

                // Disable role select if editing self or admin
                if (id == {{ auth()->id() }} || user.role === 'admin') {
                    if (roleField) roleField.disabled = true;
                } else {
                    if (roleField) roleField.disabled = false;
                }

                // Initialize validation flags as true since data comes from DB
                editNameValid = true;
                editNikValid = true;
                editChildNameValid = true;

                // Update child field visibility based on role
                updateEditUsernameField();

                validateEditForm();

                if (editButton) {
                    editButton.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);

                if (editButton) {
                    editButton.disabled = false;
                }

                const errorDiv = document.createElement('div');
                errorDiv.className = 'fixed top-4 right-4 z-50 bg-red-100 border border-red-400 text-red-700 px-6 py-3 rounded-lg shadow-lg';
                errorDiv.innerHTML = `
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        ${error.message || 'Terjadi kesalahan saat memuat data user'}
                    </div>
                `;
                document.body.appendChild(errorDiv);
                setTimeout(() => {
                    errorDiv.remove();
                }, 5000);
            });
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

        function showModal(modal, zIndex) {
            if (!modal) return;
            // Remove hidden and add flex centering
            modal.classList.remove('hidden');
            modal.style.display = 'flex';
            modal.style.alignItems = 'center';
            modal.style.justifyContent = 'center';
            modal.style.padding = '1rem';
            if (zIndex) modal.style.zIndex = String(zIndex);
        }

        function hideModal(modal) {
            if (!modal) return;
            modal.classList.add('hidden');
            modal.style.display = 'none';
            modal.style.removeProperty('alignItems');
            modal.style.removeProperty('justifyContent');
            modal.style.removeProperty('padding');
        }

        function openCreateUserModal() {
            closeEditUserModal();
            const modal = document.getElementById('createUserModal');
            showModal(modal, 9998);
            // Reset form dan set default ke teacher
            document.getElementById('roleSelect').value = 'teacher';
            updateUsernameField();
            validateCreateForm();
        }

        // Initialize form validation on page load
        document.addEventListener('DOMContentLoaded', function() {
            validateCreateForm();
        });

        function closeCreateUserModal() {
            const modal = document.getElementById('createUserModal');
            hideModal(modal);
            // Clear form
            document.querySelector('#createUserModal form').reset();
            // Reset validation states
            createNameValid = false;
            createNikValid = false;
            createChildNameValid = true;
            createPasswordValid = false;
            validateCreateForm();
        }

        function updateUsernameField() {
            const role = document.getElementById('roleSelect').value;
            const label = document.getElementById('usernameLabel');
            const input = document.getElementById('nikInput');
            const childNameField = document.getElementById('childNameField');
            if (role === 'parent') {
                label.textContent = 'NISN';
                input.placeholder = 'Masukkan 10 digit angka';
                input.setAttribute('pattern', '[0-9]{10}');
                input.setAttribute('title', 'Harus 10 digit angka');
                input.maxLength = 10;
                input.oninput = function() { this.value = this.value.replace(/[^0-9]/g, '').substring(0,10); };
                childNameField.classList.remove('hidden');
            } else {
                label.textContent = 'Username';
                input.placeholder = 'Masukkan username';
                input.removeAttribute('pattern');
                input.removeAttribute('title');
                input.maxLength = 255;
                input.oninput = function() { this.value = this.value.replace(/\s/g, ''); };
                childNameField.classList.add('hidden');
            }
        }





        function submitCreateUserForm(event) {
            event.preventDefault();
            console.log('submitCreateUserForm called');

            const btn = document.getElementById('createSubmitBtn');
            console.log('Button found:', btn);

            if (btn.disabled) {
                console.log('Button is disabled, returning');
                return;
            }

            // Show loading state
            btn.disabled = true;
            btn.innerHTML = `
                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Menyimpan...
            `;

            const form = event.target;
            console.log('Form:', form);
            console.log('Form action:', form.action);

            const formData = new FormData(form);
            console.log('Form data entries:');
            for (let [key, value] of formData.entries()) {
                console.log(key, value);
            }

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(async response => {
                console.log('Response:', response);
                console.log('Response status:', response.status);
                const data = await response.json();
                console.log('Response data:', data);

                if (!response.ok) {
                    // Handle validation errors
                    if (response.status === 422 && data.errors) {
                        const errorMessages = Object.values(data.errors).flat().join('\n');
                        throw new Error(errorMessages);
                    }
                    throw new Error(data.message || 'Terjadi kesalahan saat menyimpan data');
                }
                return data;
            })
            .then(data => {
                console.log('Success data:', data);
                // Show success message
                const successDiv = document.createElement('div');
                successDiv.id = 'successAlert';
                successDiv.className = 'fixed top-4 right-4 z-50 bg-green-100 border border-green-400 text-green-700 px-6 py-3 rounded-lg shadow-lg';
                successDiv.innerHTML = `
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        ${data.message || 'User berhasil dibuat'}
                    </div>
                `;
                document.body.appendChild(successDiv);
                // Close modal and reload page after a short delay
                closeCreateUserModal();

                // Remove success message after 3 seconds
                setTimeout(() => {
                    successDiv.remove();
                    // Reload the page to show updated data
                    window.location.reload();
                }, 2000);
            })
            .catch(error => {
                console.error('Error:', error);
                // Show error message
                const errorDiv = document.createElement('div');
                errorDiv.className = 'fixed top-4 right-4 z-50 bg-red-100 border border-red-400 text-red-700 px-6 py-3 rounded-lg shadow-lg';
                errorDiv.innerHTML = `
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        ${error.message || 'Terjadi kesalahan'}
                    </div>
                `;
                document.body.appendChild(errorDiv);

                // Remove error message after 5 seconds
                setTimeout(() => {
                    errorDiv.remove();
                }, 5000);
            })
            .finally(() => {
                // Reset button state
                btn.disabled = false;
                btn.innerHTML = `
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Simpan
                `;
            });
        }

        function submitEditUserForm(event) {
            event.preventDefault();
            const btn = document.getElementById('editSubmitBtn');
            if (btn.disabled) return;

            // Show loading state
            btn.disabled = true;
            btn.innerHTML = `
                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Memperbarui...
            `;

            const form = event.target;
            const formData = new FormData(form);

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(async response => {
                const data = await response.json();
                if (!response.ok) {
                    // Handle validation errors
                    if (response.status === 422 && data.errors) {
                        const errorMessages = Object.values(data.errors).flat().join('\n');
                        throw new Error(errorMessages);
                    }
                    throw new Error(data.message || 'Terjadi kesalahan saat memperbarui data');
                }
                return data;
            })
            .then(data => {
                // Show success message
                const successDiv = document.createElement('div');
                successDiv.id = 'successAlert';
                successDiv.className = 'fixed top-4 right-4 z-50 bg-green-100 border border-green-400 text-green-700 px-6 py-3 rounded-lg shadow-lg';
                successDiv.innerHTML = `
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        ${data.message || 'Data berhasil diperbarui'}
                    </div>
                `;
                document.body.appendChild(successDiv);
                // Close modal and reload page after a short delay
                closeEditUserModal();

                // Remove success message after 3 seconds
                setTimeout(() => {
                    successDiv.remove();
                    // Reload the page to show updated data
                    window.location.reload();
                }, 2000);
            })
            .catch(error => {
                // Show error message
                const errorDiv = document.createElement('div');
                errorDiv.className = 'fixed top-4 right-4 z-50 bg-red-100 border border-red-400 text-red-700 px-6 py-3 rounded-lg shadow-lg';
                errorDiv.innerHTML = `
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        ${error.message || 'Terjadi kesalahan'}
                    </div>
                `;
                document.body.appendChild(errorDiv);

                // Remove error message after 5 seconds
                setTimeout(() => {
                    errorDiv.remove();
                }, 5000);
            })
            .finally(() => {
                // Reset button state
                btn.disabled = false;
                btn.innerHTML = `
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Update
                `;
            });
        }



        function updateEditUsernameField() {
            const role = document.getElementById('editRoleSelect').value;
            const label = document.getElementById('editUsernameLabel');
            const input = document.getElementById('editNikInput');
            const childNameField = document.getElementById('editChildNameField');
            if (role === 'parent') {
                label.textContent = 'NISN';
                input.placeholder = 'Masukkan 10 digit angka';
                input.setAttribute('pattern', '[0-9]{10}');
                input.setAttribute('title', 'Harus 10 digit angka');
                input.maxLength = 10;
                input.oninput = function() { this.value = this.value.replace(/[^0-9]/g, '').substring(0,10); };
                childNameField.style.display = 'block';
            } else {
                label.textContent = 'Username';
                input.placeholder = 'Masukkan username';
                input.removeAttribute('pattern');
                input.removeAttribute('title');
                input.maxLength = 255;
                input.oninput = function() { this.value = this.value.replace(/\s/g, ''); };
                childNameField.style.display = 'none';
            }
        }

        // Password validation
        function validatePassword(input, hint) {
            const password = input.value;
            if (password.length > 0 && password.length < 8) {
                hint.textContent = 'Password harus minimal 8 karakter';
                hint.className = 'text-red-500 text-sm';
            } else {
                hint.textContent = '';
            }
        }

        // Add event listeners for password validation - wrapped in DOMContentLoaded
        document.addEventListener('DOMContentLoaded', function() {
            const createPassword = document.getElementById('createPassword');
            const editPassword = document.getElementById('editPassword');
            const createName = document.getElementById('createName');
            const roleSelect = document.getElementById('roleSelect');
            const nikInput = document.getElementById('nikInput');
            const childNameInput = document.getElementById('childNameInput');
            const editName = document.getElementById('editName');
            const editRoleSelect = document.getElementById('editRoleSelect');
            const editNikInput = document.getElementById('editNikInput');
            const editChildNameInput = document.getElementById('editChildNameInput');

            if (createPassword) {
                createPassword.addEventListener('input', function() {
                    validatePassword(this, document.getElementById('createPasswordHint'));
                    createPasswordValid = this.value.length >= 8;
                    validateCreateForm();
                });
            }

            if (editPassword) {
                editPassword.addEventListener('input', function() {
                    validatePassword(this, document.getElementById('editPasswordHint'));
                    editPasswordValid = this.value === '' || this.value.length >= 8;
                    validateEditForm();
                });
            }

            if (createName) {
                createName.addEventListener('input', function() {
                    checkNameUniqueness(this.value);
                });
            }

            if (roleSelect) {
                roleSelect.addEventListener('change', function() {
                    updateUsernameField();
                    checkNameUniqueness(document.getElementById('createName').value);
                    checkUsernameUniqueness(document.getElementById('nikInput').value);
                    if (this.value === 'parent') {
                        checkChildNameUniqueness(document.getElementById('childNameInput').value);
                    }
                    validateCreateForm();
                });
            }

            if (nikInput) {
                nikInput.addEventListener('input', function() {
                    checkUsernameUniqueness(this.value);
                });
            }

            if (childNameInput) {
                childNameInput.addEventListener('input', function() {
                    checkChildNameUniqueness(this.value);
                });
            }

            if (editName) {
                editName.addEventListener('input', function() {
                    checkNameUniquenessEdit(this.value);
                });
            }

            if (editRoleSelect) {
                editRoleSelect.addEventListener('change', function() {
                    updateEditUsernameField();
                    checkNameUniquenessEdit(document.getElementById('editName').value);
                    checkUsernameUniquenessEdit(document.getElementById('editNikInput').value);
                    if (this.value === 'parent') {
                        checkChildNameUniquenessEdit(document.getElementById('editChildNameInput').value);
                    }
                    validateEditForm();
                });
            }

            if (editNikInput) {
                editNikInput.addEventListener('input', function() {
                    checkUsernameUniquenessEdit(this.value);
                });
            }

            if (editChildNameInput) {
                editChildNameInput.addEventListener('input', function() {
                    checkChildNameUniquenessEdit(this.value);
                });
            }
        });

        // Username uniqueness check
        function checkUsernameUniqueness(username) {
            createNikValid = false;
            const role = document.getElementById('roleSelect').value;
            const isAdminTeacher = ['admin', 'teacher'].includes(role);
            const hint = document.getElementById('nikHint');

            if (username.length === 0) {
                hint.textContent = '';
                createNikValid = true;
                validateCreateForm();
                return;
            }

            if (isAdminTeacher && username.length < 5) {
                hint.textContent = 'Username harus minimal 5 karakter';
                hint.className = 'text-red-500 text-sm';
                createNikValid = false;
                validateCreateForm();
                return;
            }

            if (!isAdminTeacher && username.length !== 10) {
                hint.textContent = 'NISN harus 10 digit angka';
                hint.className = 'text-red-500 text-sm';
                createNikValid = false;
                validateCreateForm();
                return;
            }

            fetch('/admin/users/check-nisn', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ nik: username })
            })
            .then(response => response.json())
            .then(data => {
                if (data.exists) {
                    hint.textContent = isAdminTeacher ? 'Username sudah digunakan' : 'NISN sudah digunakan';
                    hint.className = 'text-red-500 text-sm';
                    createNikValid = false;
                } else {
                    hint.textContent = '';
                    createNikValid = true;
                }
                validateCreateForm();
            })
            .catch(error => {
                console.error('Error checking username:', error);
            });
        }

        function checkUsernameUniquenessEdit(username) {
            const role = document.getElementById('editRoleSelect').value;
            const isAdminTeacher = ['admin', 'teacher'].includes(role);
            const hint = document.getElementById('editNikHint');

            if (username.length === 0) {
                hint.textContent = '';
                editNikValid = true;
                validateEditForm();
                return;
            }

            if (!isAdminTeacher && username.length !== 10) {
                hint.textContent = 'NISN harus 10 digit angka';
                hint.className = 'text-red-500 text-sm';
                editNikValid = false;
                validateEditForm();
                return;
            }

            const userId = document.getElementById('editUserForm').action.split('/').pop();
            fetch('/admin/users/check-nisn', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ nik: username, exclude_id: userId })
            })
            .then(response => response.json())
            .then(data => {
                if (data.exists) {
                    hint.textContent = isAdminTeacher ? 'Username sudah digunakan' : 'NISN sudah digunakan';
                    hint.className = 'text-red-500 text-sm';
                    editNikValid = false;
                } else {
                    hint.textContent = '';
                    editNikValid = true;
                }
                validateEditForm();
            })
            .catch(error => {
                console.error('Error checking username:', error);
            });
        }

        // Name uniqueness check for admin/teacher
        function checkNameUniqueness(name) {
            createNameValid = false;
            const role = document.getElementById('roleSelect').value;
            if (name.length === 0 || !['admin', 'teacher'].includes(role)) {
                document.getElementById('createNameHint').textContent = '';
                createNameValid = true;
                validateCreateForm();
                return;
            }
            fetch('/admin/users/check-name', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ name: name })
            })
            .then(response => response.json())
            .then(data => {
                const hint = document.getElementById('createNameHint');
                if (data.exists) {
                    hint.textContent = 'Nama sudah digunakan untuk admin/teacher';
                    hint.className = 'text-red-500 text-sm';
                    createNameValid = false;
                } else {
                    hint.textContent = '';
                    createNameValid = true;
                }
                validateCreateForm();
            })
            .catch(error => {
                console.error('Error checking name:', error);
            });
        }

        function checkNameUniquenessEdit(name) {
            const role = document.getElementById('editRoleSelect').value;
            if (name.length === 0 || !['admin', 'teacher'].includes(role)) {
                document.getElementById('editNameHint').textContent = '';
                editNameValid = true;
                validateEditForm();
                return;
            }
            const userId = document.getElementById('editUserForm').action.split('/').pop();
            fetch('/admin/users/check-name', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ name: name, exclude_id: userId })
            })
            .then(response => response.json())
            .then(data => {
                const hint = document.getElementById('editNameHint');
                if (data.exists) {
                    hint.textContent = 'Nama sudah digunakan untuk admin/teacher';
                    hint.className = 'text-red-500 text-sm';
                    editNameValid = false;
                } else {
                    hint.textContent = '';
                    editNameValid = true;
                }
                validateEditForm();
            })
            .catch(error => {
                console.error('Error checking name:', error);
            });
        }


        // Check child name uniqueness
        function checkChildNameUniqueness(childName) {
            createChildNameValid = false;
            const role = document.getElementById('roleSelect').value;

            if (role !== 'parent' || childName.length === 0) {
                document.getElementById('childNameHint').textContent = '';
                createChildNameValid = true;
                validateCreateForm();
                return;
            }

            fetch('/admin/users/check-child-name', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ child_name: childName })
            })
            .then(response => response.json())
            .then(data => {
                const hint = document.getElementById('childNameHint');
                if (data.exists) {
                    hint.textContent = 'Nama anak sudah digunakan';
                    hint.className = 'text-red-500 text-sm';
                    createChildNameValid = false;
                } else {
                    hint.textContent = '';
                    createChildNameValid = true;
                }
                validateCreateForm();
            })
            .catch(error => {
                console.error('Error checking child name:', error);
            });
        }

        function checkChildNameUniquenessEdit(childName) {
            editChildNameValid = false;
            const role = document.getElementById('editRoleSelect').value;

            if (role !== 'parent' || childName.length === 0) {
                document.getElementById('editChildNameHint').textContent = '';
                editChildNameValid = true;
                validateEditForm();
                return;
            }

            fetch('/admin/users/check-child-name', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ child_name: childName })
            })
            .then(response => response.json())
            .then(data => {
                const hint = document.getElementById('editChildNameHint');
                if (data.exists) {
                    hint.textContent = 'Nama anak sudah digunakan';
                    hint.className = 'text-red-500 text-sm';
                    editChildNameValid = false;
                } else {
                    hint.textContent = '';
                    editChildNameValid = true;
                }
                validateEditForm();
            })
            .catch(error => {
                console.error('Error checking child name:', error);
            });
        }



        // Validate create form
        function validateCreateForm() {
            const role = document.getElementById('roleSelect').value;
            const name = document.getElementById('createName').value.trim();
            const nik = document.getElementById('nikInput').value;
            const password = document.getElementById('createPassword').value;
            const childName = document.getElementById('childNameInput').value.trim();

            let valid = name !== '' && role !== '' && password.length >= 8;

            if (['admin', 'teacher'].includes(role)) {
                valid = valid && nik !== '' && nik.length >= 5 && createNikValid && createNameValid;
            } else if (role === 'parent') {
                valid = valid && nik.length === 10 && createNikValid && childName !== '' && createChildNameValid;
            }

            const btn = document.getElementById('createSubmitBtn');
            btn.disabled = !valid;
            if (valid) {
                btn.classList.remove('bg-gray-400', 'hover:bg-gray-500');
                btn.classList.add('bg-blue-500', 'hover:bg-blue-600');
            } else {
                btn.classList.remove('bg-blue-500', 'hover:bg-blue-600');
                btn.classList.add('bg-gray-400', 'hover:bg-gray-500');
            }
        }

        // Validate edit form
        function validateEditForm() {
            const role = document.getElementById('editRoleSelect').value;
            const name = document.getElementById('editName').value.trim();
            const nik = document.getElementById('editNikInput').value;

            let valid = name !== '' && role !== '';

            if (['admin', 'teacher'].includes(role)) {
                valid = valid && nik !== '' && editNikValid && editNameValid;
            } else if (role === 'parent') {
                valid = valid && nik.length === 10 && editChildNameValid && editNikValid && editNameValid;
            }

            const btn = document.getElementById('editSubmitBtn');
            if (btn) {
                btn.disabled = !valid;
                if (valid) {
                    btn.style.backgroundColor = '#2563eb';
                    btn.style.cursor = 'pointer';
                } else {
                    btn.style.backgroundColor = '#9ca3af';
                    btn.style.cursor = 'not-allowed';
                }
            }
        }
    </script>
    <!-- Create User Modal -->
    <div id="createUserModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md max-h-[90vh] hover-lift overflow-hidden">
            <div class="flex flex-col h-full max-h-[90vh]">
                <div class="flex-shrink-0 p-6 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="p-2 bg-green-100 rounded-xl">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900">Tambah User Baru</h3>
                        </div>
                        <button onclick="closeCreateUserModal()" class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="flex-1 overflow-y-auto p-6 min-h-0">
                    <form method="POST" action="{{ route('admin.users') }}" onsubmit="submitCreateUserForm(event)" novalidate class="space-y-5">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama</label>
                            <input type="text" name="name" id="createName" value="{{ old('name') }}" oninput="this.value = this.value.replace(/[^A-Za-z\s]/g, '').replace(/\b\w/g, l => l.toUpperCase()); checkNameUniqueness(this.value)" required class="w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200">
                            <small id="createNameHint" class="text-gray-500"></small>
                            @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                            <select name="role" id="roleSelect" required onchange="updateUsernameField()" class="w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200">
                                <option value="">Pilih Role</option>
                                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="teacher" {{ old('role') == 'teacher' ? 'selected' : '' }}>Guru</option>
                                <option value="parent" {{ old('role') == 'parent' ? 'selected' : '' }}>Orang Tua</option>
                            </select>
                            @error('role') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label id="usernameLabel" class="block text-sm font-medium text-gray-700 mb-2">NISN</label>
                            <input type="text" name="nik" id="nikInput" value="{{ old('nik') }}" placeholder="Masukkan 10 digit angka" oninput="this.value = this.value.replace(/[^0-9]/g, '').substring(0,10); checkUsernameUniqueness(this.value)" maxlength="10" required class="w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200">
                            <small id="nikHint" class="text-gray-500"></small>
                            @error('nik') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div id="childNameField" class="hidden">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Anak</label>
                            <input type="text" name="child_name" id="childNameInput" value="{{ old('child_name') }}" oninput="this.value = this.value.replace(/[^A-Za-z\s]/g, '').replace(/\b\w/g, l => l.toUpperCase()); checkChildNameUniqueness(this.value)" required class="w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200">
                            <small id="childNameHint" class="text-gray-500"></small>
                            @error('child_name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="text" name="email" value="{{ old('email') }}" class="w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200">
                            @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                            <input type="password" name="password" id="createPassword" placeholder="Minimal 8 karakter" required class="w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200">
                            <small id="createPasswordHint" class="text-gray-500">Minimal 8 karakter</small>
                            @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                            <button type="button" onclick="closeCreateUserModal()" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-yellow-600 hover:bg-yellow-700 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 transition-all duration-200 shadow-lg hover:shadow-xl">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                                Batal
                            </button>
                            <button type="submit" id="createSubmitBtn" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-gray-400 hover:bg-gray-500 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-all duration-200 shadow-lg hover:shadow-xl" disabled>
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
    </div>

    <!-- Edit User Modal -->
    <div id="editUserModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md max-h-[90vh] overflow-hidden flex flex-col">
                <div class="p-6 border-b border-gray-200 flex-shrink-0">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="p-2 bg-blue-100 rounded-xl">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900">Edit User</h3>
                        </div>
                        <button onclick="closeEditUserModal()" class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="flex-1 overflow-y-auto p-6">
                    <form id="editUserForm" method="POST" onsubmit="submitEditUserForm(event)" novalidate class="space-y-5">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama</label>
                            <input type="text" name="name" id="editName" required class="w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                            <select name="role" id="editRoleSelect" required onchange="updateEditUsernameField()" class="w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200">
                                <option value="admin">Admin</option>
                                <option value="teacher">Guru</option>
                                <option value="parent">Orang Tua</option>
                            </select>
                        </div>
                        <div>
                            <label id="editUsernameLabel" class="block text-sm font-medium text-gray-700 mb-2">NISN</label>
                            <input type="text" name="nik" id="editNikInput" placeholder="Masukkan 10 digit angka" maxlength="10" required class="w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200">
                        </div>
                        <div id="editChildNameField" class="hidden">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Anak</label>
                            <input type="text" name="child_name" id="editChildNameInput" class="w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" name="email" id="editEmail" class="w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Password Baru (kosongkan jika tidak ingin mengubah)</label>
                            <input type="password" name="password" id="editPassword" placeholder="Minimal 8 karakter jika diisi" class="w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200">
                        </div>
                        <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                            <button type="button" onclick="closeEditUserModal()" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-yellow-600 hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 transition-all duration-200 shadow-lg hover:shadow-xl">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                                Batal
                            </button>
                            <button type="submit" id="editSubmitBtn" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200 shadow-lg hover:shadow-xl">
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

    <!-- Delete User Modal -->
    <div id="deleteUserModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm hover-lift overflow-hidden transform transition-all relative top-20 mx-auto">
            <div class="p-6 text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                    <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">Hapus User?</h3>
                <div class="mt-2">
                    <p class="text-sm text-gray-500">
                        Apakah Anda yakin ingin menghapus user ini? Tindakan ini tidak dapat dibatalkan.
                    </p>
                </div>
                <div class="mt-5 sm:mt-6 flex justify-center gap-3">
                     <button type="button" onclick="closeDeleteUserModal()" class="inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:text-sm">
                        Batal
                    </button>
                    <form id="deleteUserForm" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:text-sm">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

<script>
    function confirmDelete(userId) {
        const modal = document.getElementById('deleteUserModal');
        const form = document.getElementById('deleteUserForm');
        form.action = "/admin/users/" + userId;
        showModal(modal, 9999);
    }

    function closeDeleteUserModal() {
        const modal = document.getElementById('deleteUserModal');
        hideModal(modal);
    }

    document.addEventListener('click', function(event) {
        const deleteBtn = event.target.closest('.js-delete-user');
        if (deleteBtn) {
            event.preventDefault();
            const id = deleteBtn.getAttribute('data-user-id');
            if (id) confirmDelete(id);
        }

        const editBtn = event.target.closest('.js-edit-user');
        if (editBtn) {
            event.preventDefault();
            const id = editBtn.getAttribute('data-user-id');
            if (id) openEditUserModal(id);
        }
    });

    function openEditUserModal(userId) {
        // Fetch user data from API
        fetch(`/admin/users/${userId}/edit`, {
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Gagal mengambil data user');
            }
            return response.json();
        })
        .then(data => {
            const user = data.user;

            // Populate form fields
            document.getElementById('editName').value = user.name || '';
            document.getElementById('editRoleSelect').value = user.role || '';
            document.getElementById('editNikInput').value = user.username || '';
            document.getElementById('editEmail').value = user.email || '';
            document.getElementById('editPassword').value = '';

            // Handle child name field for parent role
            const editChildNameInput = document.getElementById('editChildNameInput');
            const editChildNameField = document.getElementById('editChildNameField');
            if (user.role === 'parent') {
                if (editChildNameInput) editChildNameInput.value = user.child_name || '';
                if (editChildNameField) editChildNameField.classList.remove('hidden');
            } else {
                if (editChildNameInput) editChildNameInput.value = '';
                if (editChildNameField) editChildNameField.classList.add('hidden');
            }

            // Update the form action URL
            const form = document.getElementById('editUserForm');
            form.action = `/admin/users/${userId}`;

            // Store original values for validation
            window.editOriginalUsername = user.username;
            window.editOriginalName = user.name;
            window.editOriginalChildName = user.child_name;
            window.editUserId = userId;

            // Update field labels based on role
            updateEditUsernameField();

            // Show modal
            const modal = document.getElementById('editUserModal');
            showModal(modal, 9999);

            // Reset validation states
            editNameValid = true;
            editNikValid = true;
            editChildNameValid = true;
            editPasswordValid = true;
            validateEditForm();
        })
        .catch(error => {
            showErrorNotification(error.message || 'Gagal mengambil data user');
        });
    }

    function showErrorNotification(message) {
        const errorDiv = document.createElement('div');
        errorDiv.className = 'fixed top-4 right-4 z-[10000] bg-red-100 border border-red-400 text-red-700 px-6 py-3 rounded-lg shadow-lg';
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

    function showSuccessNotification(message) {
        const successDiv = document.createElement('div');
        successDiv.className = 'fixed top-4 right-4 z-[10000] bg-green-100 border border-green-400 text-green-700 px-6 py-3 rounded-lg shadow-lg';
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
