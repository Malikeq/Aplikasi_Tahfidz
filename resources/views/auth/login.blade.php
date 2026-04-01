<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>Aplikasi Tahfidz - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            overflow: hidden;
        }
        .animate-fade-in {
            animation: fadeIn 1s ease-out forwards;
            opacity: 0;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .floating {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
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
        .glass-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
        }
        .hover-lift {
            transition: all 0.3s ease;
        }
        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 h-screen relative overflow-x-hidden">
    <!-- Background Elements -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-16 sm:top-20 left-4 sm:left-10 w-12 h-12 sm:w-20 sm:h-20 bg-blue-200 rounded-full opacity-20 floating"></div>
        <div class="absolute top-32 sm:top-40 right-8 sm:right-20 w-10 h-10 sm:w-16 sm:h-16 bg-purple-200 rounded-full opacity-30 floating" style="animation-delay: 2s;"></div>
        <div class="absolute bottom-16 sm:bottom-20 left-1/4 w-8 h-8 sm:w-12 sm:h-12 bg-indigo-200 rounded-full opacity-25 floating" style="animation-delay: 4s;"></div>
        <div class="absolute bottom-24 sm:bottom-40 right-4 sm:right-10 w-16 h-16 sm:w-24 sm:h-24 bg-blue-300 rounded-full opacity-15 floating" style="animation-delay: 1s;"></div>
    </div>
    <div class="min-h-screen flex items-center justify-center py-8 sm:py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-sm sm:max-w-md w-full space-y-6 sm:space-y-8">
            <!-- Header -->
            <div class="text-center animate-fade-in">
                <div class="w-16 h-16 sm:w-20 sm:h-20 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-3xl flex items-center justify-center mx-auto mb-2 shadow-lg">
                    <svg class="w-8 h-8 sm:w-10 sm:h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
            </div>

    <!-- Session Status -->
            @if (session('status'))
                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-green-800">{{ session('status') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Login Card -->
            <div class="glass-card shadow-2xl p-6 sm:p-8 lg:p-10 border border-gray-100 hover-lift animate-fade-in" style="animation-delay: 0.3s;">
                <!-- Login Type Selector -->
                <div class="mb-6 sm:mb-8">
                    <div class="flex bg-blue-100 rounded-xl p-1">
                        <button id="userBtn" class="flex-1 py-2.5 sm:py-3 px-3 sm:px-4 rounded-lg text-xs sm:text-sm font-medium transition-all duration-200 bg-white text-blue-600 shadow-sm">
                            👨‍👩‍👧‍👦 Orang Tua
                        </button>
                        <button id="adminBtn" class="flex-1 py-2.5 sm:py-3 px-3 sm:px-4 rounded-lg text-xs sm:text-sm font-medium transition-all duration-200 text-blue-600 hover:text-blue-700">
                            👨‍💼 Admin/Teacher
                        </button>
                    </div>
                </div>

                <!-- User Login Form -->
                <div id="userForm">
                    <div class="text-center mb-6 sm:mb-8">
                        <h3 class="text-lg sm:text-xl font-semibold text-gray-900">Login Orang Tua</h3>
                        <p class="text-xs sm:text-sm text-gray-600 mt-2">Lihat progress hafalan anak Anda</p>
                    </div>

                    <form method="POST" action="{{ route('login') }}" class="space-y-4 sm:space-y-6">
        @csrf
                        <input type="hidden" name="login_type" value="user">

                        <div>
                            <label for="user_nik" class="block text-sm font-medium text-gray-700 mb-2">NISN Anak</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <input id="user_nik" name="login" type="text" required
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '').substring(0,10)"
                                        class="block w-full pl-10 pr-3 py-2.5 sm:py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 text-sm sm:text-base"
                                        placeholder="Masukkan NISN anak Anda (10 digit)">
                            </div>
                            @error('login')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

        <div>
                            <label for="user_password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                            <div class="relative">
                                <div class="absolute top-3 left-0 pl-3 pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                    </svg>
                                </div>
                                <input id="user_password" name="password" type="password" required
                                       class="block w-full pl-10 pr-12 py-2.5 sm:py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 text-sm sm:text-base"
                                       placeholder="Masukkan password">
                                <button type="button" id="user_toggle_password" class="absolute top-3 right-0 pr-3">
                                    <svg class="h-5 w-5 text-gray-400 hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </button>
                                <small class="text-gray-500 text-xs mt-1 block">Minimal 8 karakter</small>
                            </div>
                            @error('password')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <input id="user_remember" name="remember" type="checkbox"
                                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label for="user_remember" class="ml-2 block text-sm text-gray-700">Ingat saya</label>
                            </div>

                            @if (Route::has('password.request'))
                                <div class="text-sm">
                                    <a href="{{ route('password.request') }}" class="font-medium text-blue-600 hover:text-blue-500">
                                        Lupa password?
                                    </a>
                                </div>
                            @endif
                        </div>

                        <button type="submit"
                                class="group relative w-full flex justify-center py-2.5 sm:py-3 px-4 border border-transparent text-xs sm:text-sm font-medium rounded-xl text-white bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200 shadow-lg">
                            <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                                <svg class="h-4 w-4 sm:h-5 sm:w-5 text-blue-200 group-hover:text-blue-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                                </svg>
                            </span>
                            <span class="sm:hidden">Login Orang Tua</span>
                            <span class="hidden sm:inline">Login sebagai Orang Tua</span>
                        </button>
                    </form>
                </div>

                <!-- Admin/Teacher Login Form -->
                <div id="adminForm" class="hidden">
                    <div class="text-center mb-6 sm:mb-8">
                        <h3 class="text-lg sm:text-xl font-semibold text-gray-900">Login Admin/Teacher</h3>
                        <p class="text-xs sm:text-sm text-gray-600 mt-2">Ubah progress hafalan siswa Anda</p>
                    </div>

                    <form method="POST" action="{{ route('login') }}" class="space-y-4 sm:space-y-6">
                        @csrf
                        <input type="hidden" name="login_type" value="admin">

                        <div>
                            <label for="admin_username" class="block text-sm font-medium text-gray-700 mb-2">Username</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <input id="admin_username" name="login" type="text" required
                                       class="block w-full pl-10 pr-3 py-2.5 sm:py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 text-sm sm:text-base"
                                       placeholder="Masukkan username Anda">
                            </div>
                            @error('login')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="admin_password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                    </svg>
                                </div>
                                <input id="admin_password" name="password" type="password" required
                                       class="block w-full pl-10 pr-12 py-2.5 sm:py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 text-sm sm:text-base"
                                       placeholder="Masukkan password">
                                <button type="button" id="admin_toggle_password" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                    <svg class="h-5 w-5 text-gray-400 hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <input id="admin_remember" name="remember" type="checkbox"
                                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label for="admin_remember" class="ml-2 block text-sm text-gray-700">Ingat saya</label>
                            </div>

                            @if (Route::has('password.request'))
                                <div class="text-sm">
                                    <a href="{{ route('password.request') }}" class="font-medium text-blue-600 hover:text-blue-500">
                                        Lupa password?
                                    </a>
                                </div>
                            @endif
                        </div>

                        <button type="submit"
                                class="group relative w-full flex justify-center py-2.5 sm:py-3 px-4 border border-transparent text-xs sm:text-sm font-medium rounded-xl text-white bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200 shadow-lg">
                            <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                                <svg class="h-4 w-4 sm:h-5 sm:w-5 text-blue-200 group-hover:text-blue-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                                </svg>
                            </span>
                            <span class="sm:hidden">Login Admin/Teacher</span>
                            <span class="hidden sm:inline">Login sebagai Admin/Teacher</span>
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>

    <script>
        const userBtn = document.getElementById('userBtn');
        const adminBtn = document.getElementById('adminBtn');
        const userForm = document.getElementById('userForm');
        const adminForm = document.getElementById('adminForm');

        // Function to update button states
        function updateButtonStates(isUserActive) {
            if (isUserActive) {
                // User form active
                userBtn.classList.add('bg-white', 'text-blue-600', 'shadow-sm');
                userBtn.classList.remove('text-blue-600', 'hover:text-blue-700');
                adminBtn.classList.remove('bg-white', 'text-blue-600', 'shadow-sm');
                adminBtn.classList.add('text-blue-600', 'hover:text-blue-700');
            } else {
                // Admin form active
                adminBtn.classList.add('bg-white', 'text-blue-600', 'shadow-sm');
                adminBtn.classList.remove('text-blue-600', 'hover:text-blue-700');
                userBtn.classList.remove('bg-white', 'text-blue-600', 'shadow-sm');
                userBtn.classList.add('text-blue-600', 'hover:text-blue-700');
            }
        }

        // Function to show user form
        function showUserForm() {
            updateButtonStates(true);
            userForm.classList.remove('hidden');
            adminForm.classList.add('hidden');

            // Clear form fields
            document.getElementById('user_nik').value = '';
            document.getElementById('user_password').value = '';
            document.getElementById('user_remember').checked = false;
        }

        // Function to show admin form
        function showAdminForm() {
            updateButtonStates(false);
            userForm.classList.add('hidden');
            adminForm.classList.remove('hidden');

            // Clear form fields
            document.getElementById('admin_username').value = '';
            document.getElementById('admin_password').value = '';
            document.getElementById('admin_remember').checked = false;
        }

        // Set default to user login
        updateButtonStates(true);
        userForm.classList.remove('hidden');
        adminForm.classList.add('hidden');

        // Add event listeners
        userBtn.addEventListener('click', showUserForm);
        adminBtn.addEventListener('click', showAdminForm);

        // Add hover effects
        userBtn.addEventListener('mouseenter', () => {
            if (!userBtn.classList.contains('bg-white')) {
                userBtn.classList.add('bg-blue-50');
            }
        });

        userBtn.addEventListener('mouseleave', () => {
            if (!userBtn.classList.contains('bg-white')) {
                userBtn.classList.remove('bg-blue-50');
            }
        });

        adminBtn.addEventListener('mouseenter', () => {
            if (!adminBtn.classList.contains('bg-white')) {
                adminBtn.classList.add('bg-blue-50');
            }
        });

        adminBtn.addEventListener('mouseleave', () => {
            if (!adminBtn.classList.contains('bg-white')) {
                adminBtn.classList.remove('bg-blue-50');
            }
        });

        // Password toggle functionality
        function togglePassword(inputId, buttonId) {
            const input = document.getElementById(inputId);
            const button = document.getElementById(buttonId);
            const icon = button.querySelector('svg');

            if (input.type === 'password') {
                input.type = 'text';
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>';
            } else {
                input.type = 'password';
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>';
            }
        }

        // Add event listeners for password toggles
        document.getElementById('user_toggle_password').addEventListener('click', () => {
            togglePassword('user_password', 'user_toggle_password');
        });

        document.getElementById('admin_toggle_password').addEventListener('click', () => {
            togglePassword('admin_password', 'admin_toggle_password');
        });
    </script>
</body>
</html>
