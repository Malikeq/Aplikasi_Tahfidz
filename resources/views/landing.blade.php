<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Tahfidz - Landing</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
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
<body class="bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 min-h-screen relative overflow-x-hidden">
    <!-- Background Elements -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-16 sm:top-20 left-4 sm:left-10 w-12 h-12 sm:w-20 sm:h-20 bg-blue-200 rounded-full opacity-20 floating"></div>
        <div class="absolute top-32 sm:top-40 right-8 sm:right-20 w-10 h-10 sm:w-16 sm:h-16 bg-purple-200 rounded-full opacity-30 floating" style="animation-delay: 2s;"></div>
        <div class="absolute bottom-16 sm:bottom-20 left-1/4 w-8 h-8 sm:w-12 sm:h-12 bg-indigo-200 rounded-full opacity-25 floating" style="animation-delay: 4s;"></div>
        <div class="absolute bottom-24 sm:bottom-40 right-4 sm:right-10 w-16 h-16 sm:w-24 sm:h-24 bg-blue-300 rounded-full opacity-15 floating" style="animation-delay: 1s;"></div>
    </div>
    <!-- Navbar -->
    <header class="sticky top-0 z-30 backdrop-blur bg-white/70 border-b border-blue-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-14 sm:h-16 flex items-center justify-between">
            <div class="flex items-center space-x-2 sm:space-x-3">
                <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg bg-gradient-to-br from-blue-600 to-indigo-600 flex items-center justify-center shadow">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <span class="text-lg sm:text-xl font-semibold text-gray-900">Aplikasi Tahfidz</span>
            </div>
            <nav class="flex items-center space-x-1 sm:space-x-2">
                <a href="#berita" class="px-2 py-1.5 sm:px-3 sm:py-2 text-xs sm:text-sm font-medium text-gray-600 hover:text-blue-700 hover:scale-105 hover:shadow-md transition-all duration-200 rounded-lg">Berita</a>
                <a href="{{ route('login') }}" class="inline-flex items-center px-3 py-1.5 sm:px-4 sm:py-2 rounded-lg text-white bg-blue-600 hover:bg-blue-700 hover:scale-105 hover:shadow-xl transition-all duration-200 font-semibold shadow text-xs sm:text-sm">
                    Masuk
                </a>
            </nav>
        </div>
    </header>

    <!-- Hero -->
    <section class="relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-24">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-10 items-center">
                <!-- Mobile: Icon first, then text -->
                <div class="relative animate-fade-in lg:hidden" style="animation-delay: 0.3s;">
                    <div class="aspect-[4/3] rounded-3xl gradient-bg flex items-center justify-center shadow-2xl hover-lift max-w-md mx-auto">
                        <svg class="w-32 h-32 sm:w-40 sm:h-40 text-white/90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <div class="absolute -top-2 -right-2 w-12 h-12 bg-yellow-400 rounded-full opacity-20 floating"></div>
                    <div class="absolute -bottom-2 -left-2 w-10 h-10 bg-green-400 rounded-full opacity-30 floating" style="animation-delay: 3s;"></div>
                </div>

                <div class="animate-fade-in text-center lg:text-left">
                    <h1 class="text-3xl sm:text-4xl lg:text-6xl font-extrabold text-gray-900 leading-tight">
                        Aplikasi <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600">Pemantau</span> Hafalan Al-Qur'an
                    </h1>
                    <p class="mt-4 sm:mt-6 text-lg sm:text-xl text-gray-600 leading-relaxed max-w-2xl mx-auto lg:mx-0">
                        Pantau perkembangan hafalan siswa secara realtime dengan tampilan modern, intuitif, dan bertema biru yang elegan.
                    </p>
                    <div class="mt-8 sm:mt-10 flex flex-col sm:flex-row gap-3 sm:gap-4 justify-center lg:justify-start">
                        <a href="{{ route('login') }}" class="px-6 sm:px-8 py-3 sm:py-4 rounded-2xl text-white bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 font-semibold shadow-lg hover-lift transform transition-all duration-300 text-center">Masuk Sekarang</a>
                        <a href="#berita" class="px-6 sm:px-8 py-3 sm:py-4 rounded-2xl text-gray-700 bg-white hover:bg-gray-50 font-semibold shadow-lg hover-lift border border-gray-200 transition-all duration-300 text-center">Lihat Berita</a>
                    </div>
                </div>

                <!-- Desktop: Icon second -->
                <div class="relative animate-fade-in hidden lg:block" style="animation-delay: 0.3s;">
                    <div class="aspect-[4/3] rounded-3xl gradient-bg flex items-center justify-center shadow-2xl hover-lift max-w-md mx-auto lg:max-w-none">
                        <svg class="w-48 h-48 text-white/90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <div class="absolute -top-4 -right-4 w-20 h-20 bg-yellow-400 rounded-full opacity-20 floating"></div>
                    <div class="absolute -bottom-4 -left-4 w-16 h-16 bg-green-400 rounded-full opacity-30 floating" style="animation-delay: 3s;"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- News Section -->
    <section id="berita" class="py-12 sm:py-16 lg:py-24 bg-white/50 backdrop-blur-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12 sm:mb-16 animate-fade-in">
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-gray-900">Berita & Pengumuman</h2>
                <p class="mt-3 sm:mt-4 text-base sm:text-lg text-gray-600">Informasi terkini tentang kegiatan dan perkembangan</p>
            </div>
            <div class="flex items-center justify-center mb-6 sm:mb-8">
                <div class="hidden sm:flex items-center space-x-2 text-sm text-gray-500 bg-white/80 px-4 py-2 rounded-full">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"></path>
                    </svg>
                    <span>Geser untuk melihat berita</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                    </svg>
                </div>
                <div class="sm:hidden text-sm text-gray-500 bg-white/80 px-3 py-2 rounded-full">
                    <span>Geser untuk melihat berita</span>
                </div>
            </div>

            <!-- Slider -->
            <div class="relative" x-data="{}">
                <div id="newsSlider" class="overflow-hidden rounded-2xl shadow ring-1 ring-black/5 bg-white">
                    <div class="whitespace-nowrap transition-transform duration-500" style="transform: translateX(0%)" data-slider-track>
                        @forelse($news as $idx => $item)
                        <div class="inline-block align-top w-full">
                            <div class="grid grid-cols-1">
                                <div class="relative h-48 sm:h-64 lg:h-96">
                                    @if($item->image_path)
                                        <img src="{{ route('news.image', basename($item->image_path)) }}" alt="{{ $item->title }}" class="absolute inset-0 w-full h-full object-cover">
                                    @else
                                        <div class="absolute inset-0 bg-gradient-to-br from-blue-500 to-indigo-600"></div>
                                    @endif
                                </div>
                                <div class="p-6 sm:p-8 lg:p-10 xl:p-16">
                                    <h3 class="text-xl sm:text-2xl font-bold text-gray-900">{{ $item->title }}</h3>
                                    <p class="mt-2 sm:mt-3 text-sm sm:text-base text-gray-600 leading-relaxed">{{ Str::limit($item->body, 200) }}</p>
                                    @if($item->published_at)
                                        <p class="mt-3 sm:mt-4 text-xs text-gray-400">{{ \Carbon\Carbon::parse($item->published_at)->format('d M Y') }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="inline-block align-top w-full">
                            <div class="h-48 sm:h-60 flex items-center justify-center text-gray-500 text-center px-4">
                                <div>
                                    <svg class="w-12 h-12 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                                    </svg>
                                    <p>Belum ada berita.</p>
                                </div>
                            </div>
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- Controls -->
                <button type="button" class="absolute left-2 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white rounded-full p-1.5 sm:p-2 shadow hidden sm:inline-flex" data-prev>
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <button type="button" class="absolute right-2 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white rounded-full p-1.5 sm:p-2 shadow hidden sm:inline-flex" data-next>
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>

                <!-- Mobile Swipe Indicator -->
                <div class="sm:hidden mt-4 flex justify-center">
                    <div class="flex space-x-1" data-dots></div>
                </div>

                <!-- Desktop Dots -->
                <div class="hidden sm:flex mt-4 justify-center space-x-2" data-dots></div>
            </div>
        </div>
    </section>

    <footer class="py-8 sm:py-12 lg:py-16 bg-gradient-to-r from-gray-900 to-blue-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <div class="flex items-center justify-center space-x-3 mb-4">
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg bg-gradient-to-br from-blue-600 to-indigo-600 flex items-center justify-center">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <span class="text-lg sm:text-xl font-bold">Aplikasi Tahfidz</span>
                </div>
                <p class="text-gray-300 leading-relaxed text-sm sm:text-base max-w-2xl mx-auto">
                    Platform modern untuk memantau dan mengelola hafalan Al-Qur'an siswa dengan mudah dan efisien.
                </p>
            </div>
            <div class="border-t border-gray-700 mt-6 sm:mt-8 pt-6 sm:pt-8 text-center">
                <p class="text-gray-400 text-sm sm:text-base">© {{ date('Y') }} Aplikasi Tahfidz. Dibuat dengan untuk pendidikan Al-Qur'an.</p>
            </div>
        </div>
    </footer>

    <script>
        // Simple slider implementation (autoplay + arrows + dots)
        (function(){
            const slider = document.querySelector('#newsSlider [data-slider-track]');
            if(!slider) return;
            const slides = slider.children;
            let index = 0;
            const total = slides.length;
            const prevBtn = document.querySelector('[data-prev]');
            const nextBtn = document.querySelector('[data-next]');
            const dotsWrap = document.querySelector('[data-dots]');

            function update(){
                const pct = -(index * 100);
                slider.style.transform = `translateX(${pct}%)`;
                if(dotsWrap){
                    dotsWrap.querySelectorAll('button').forEach((d,i)=>{
                        d.classList.toggle('bg-blue-600', i===index);
                        d.classList.toggle('bg-blue-200', i!==index);
                    });
                }
            }

            function go(n){
                index = (n + total) % total;
                update();
            }

            if (dotsWrap) {
                for(let i=0;i<total;i++){
                    const b=document.createElement('button');
                    b.className='w-2.5 h-2.5 rounded-full bg-blue-200';
                    b.addEventListener('click',()=>go(i));
                    dotsWrap.appendChild(b);
                }
            }
            update();

            prevBtn && prevBtn.addEventListener('click',()=>go(index-1));
            nextBtn && nextBtn.addEventListener('click',()=>go(index+1));

            // Autoplay
            let timer = null;
            function start(){
                if(total<=1) return;
                timer = setInterval(()=>go(index+1), 5000);
            }
            function stop(){ if(timer) clearInterval(timer); }
            slider.addEventListener('mouseenter', stop);
            slider.addEventListener('mouseleave', start);
            start();
        })();
    </script>
</body>
</html>


