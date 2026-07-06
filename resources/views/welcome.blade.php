<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Kri Motor - High Performance Moto Station</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800,900&display=swap" rel="stylesheet" />

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            neon: '#ccff00', /* Lime Neon Racing */
                            dark: '#080c14'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .neon-glow:hover {
            box-shadow: 0 0 20px rgba(204, 255, 0, 0.6);
        }
        /* Perbaikan: Menggunakan opacity & pointer-events agar transisi fade-in/out mulus */
        .slide {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            transition: opacity 0.7s ease-in-out;
            opacity: 0;
            pointer-events: none;
            z-index: 0;
        }
        .slide.active {
            opacity: 1;
            pointer-events: auto;
            z-index: 1;
        }
    </style>
</head>
<body class="antialiased bg-brand-dark text-slate-200 font-sans min-h-screen flex flex-col justify-between relative overflow-x-hidden selection:bg-brand-neon selection:text-black">

    <!-- Ornamen Cahaya Panggung -->
    <div class="absolute top-[-10%] left-[20%] w-[400px] h-[400px] bg-brand-neon/10 rounded-full blur-[150px] pointer-events-none animate-pulse"></div>
    <div class="absolute bottom-[5%] right-[-5%] w-[500px] h-[500px] bg-cyan-500/10 rounded-full blur-[160px] pointer-events-none"></div>

    <!-- Header / Navbar Modern -->
    <header class="w-full max-w-7xl mx-auto px-6 py-6 flex justify-between items-center relative z-20">
        <div class="flex items-center gap-3">
            <div class="p-3 bg-gradient-to-br from-brand-neon to-emerald-500 rounded-2xl text-black shadow-xl shadow-brand-neon/20">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.362 5.214A8.252 8.252 0 0 1 12 21 8.25 8.25 0 0 1 6.038 7.047 8.287 8.287 0 0 0 9 9.601a8.983 8.983 0 0 1 3.361-6.867 8.21 8.21 0 0 1 3 2.48Z" />
                </svg>
            </div>
            <div>
                <span class="text-2xl font-black tracking-tight text-white block">KRI <span class="text-brand-neon">MOTOR</span></span>
                <span class="text-[10px] text-emerald-400 font-extrabold tracking-widest uppercase block -mt-1">Digital Command Center</span>
            </div>
        </div>

        <div>
            @auth
                <a href="{{ route('dashboard') }}" class="text-xs font-bold bg-white/5 hover:bg-brand-neon hover:text-black border border-white/10 px-5 py-2.5 rounded-xl transition-all duration-300 uppercase tracking-wider">Dashboard Portal</a>
            @endauth
        </div>
    </header>

    <!-- Hero Section (Grid Layout) -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-6 py-8 lg:py-12 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center relative z-20">
        
        <!-- Sisi Kiri: Ucapan Welcome -->
        <div class="lg:col-span-6 space-y-8 text-center lg:text-left">
            <div class="space-y-4">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-black bg-gradient-to-r from-brand-neon/20 to-cyan-500/20 text-brand-neon border border-brand-neon/30 uppercase tracking-widest">
                    <span class="w-2 h-2 rounded-full bg-brand-neon animate-ping"></span>
                    Sistem Manajemen Bengkel Terbesar
                </span>
                
                <h1 class="text-4xl sm:text-6xl font-black tracking-tighter text-white leading-[1.05] uppercase">
                    SELAMAT DATANG <br>
                    DI PORTAL <span class="bg-gradient-to-r from-brand-neon via-emerald-400 to-cyan-400 bg-clip-text text-transparent">KRI MOTOR</span>
                </h1>
                
                <p class="text-slate-400 text-sm sm:text-base max-w-xl mx-auto lg:mx-0 leading-relaxed">
                    Akses pusat kendali operasional bengkel roda dua paling canggih. Pantau performa mekanik, antrean servis, dan inventaris suku cadang premium secara real-time.
                </p>
            </div>

            <!-- Tombol Masuk / Akses Workspace -->
            <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4">
                @auth
                    <div class="p-2 bg-white/[0.02] backdrop-blur-md rounded-2xl flex flex-col sm:flex-row items-center gap-2 w-full sm:w-auto border border-white/10 shadow-2xl">
                        <a href="{{ route('dashboard') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3.5 rounded-xl bg-brand-neon text-sm font-black text-black shadow-lg hover:scale-[1.02] neon-glow transition duration-300 uppercase tracking-wider">
                            Buka Dashboard
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto">
                            @csrf
                            <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 rounded-xl text-sm font-bold text-slate-400 hover:text-white transition duration-200 uppercase tracking-wider">
                                Log Out
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-12 py-4 rounded-xl bg-gradient-to-r from-brand-neon via-emerald-400 to-cyan-400 text-sm font-black text-black shadow-xl shadow-brand-neon/20 hover:scale-[1.02] neon-glow transition-all duration-300 uppercase tracking-widest">
                        Masuk Ke Workspace
                    </a>
                @endauth
            </div>

            <!-- Panel Fitur Unggulan Bengkel -->
            <div class="grid grid-cols-3 gap-2 max-w-md mx-auto lg:mx-0 pt-4 border-t border-white/5">
                <div class="p-3 bg-white/[0.01] rounded-xl border border-white/5">
                    <span class="block text-xl font-extrabold text-white">Mekanik</span>
                    <span class="text-[10px] text-slate-500 font-bold uppercase">Sertifikasi</span>
                </div>
                <div class="p-3 bg-white/[0.01] rounded-xl border border-white/5">
                    <span class="block text-xl font-extrabold text-brand-neon">Parts</span>
                    <span class="text-[10px] text-slate-500 font-bold uppercase">Original</span>
                </div>
                <div class="p-3 bg-white/[0.01] rounded-xl border border-white/5">
                    <span class="block text-xl font-extrabold text-white">Sistem</span>
                    <span class="text-[10px] text-slate-500 font-bold uppercase">Real-Time</span>
                </div>
            </div>
        </div>

        <!-- Sisi Kanan: Live Automated Image Slider -->
        <div class="lg:col-span-6 relative flex justify-center items-center w-full">
            
            <!-- Frame Kaca Slider Super Mewah -->
            <div class="relative w-full max-w-[500px] aspect-[16/10] sm:aspect-[4/3] rounded-3xl overflow-hidden border border-white/10 shadow-2xl bg-slate-900/40 p-2">
                
                <div class="relative w-full h-full rounded-2xl overflow-hidden">
                    <!-- Slide 1: Motor Sport Gede -->
                    <div class="slide active">
                        <img src="https://images.unsplash.com/photo-1568772585407-9361f9bf3a87?auto=format&fit=crop&q=80&w=800" class="w-full h-full object-cover filter brightness-[0.5] contrast-[1.05]" alt="Sport Bike Workshop">
                    </div>
                    
                    <!-- Slide 2: Detail Mesin Motor -->
                    <div class="slide">
                        <img src="https://images.unsplash.com/photo-1615887023516-9b6bcd559e87?auto=format&fit=crop&q=80&w=800" class="w-full h-full object-cover filter brightness-[0.5] contrast-[1.05]" alt="Motorcycle Engine Customization">
                    </div>
                    
                    <!-- Slide 3: Motor Klasik Keren -->
                    <div class="slide">
                        <img src="https://images.unsplash.com/photo-1558981806-ec527fa84c39?auto=format&fit=crop&q=80&w=800" class="w-full h-full object-cover filter brightness-[0.5] contrast-[1.05]" alt="Garage Lineup">
                    </div>

                    <!-- Overlay Kaca Melayang Di Dalam Slider -->
                    <div class="absolute bottom-4 left-4 right-4 p-4 bg-black/60 backdrop-blur-md rounded-xl border border-white/10 flex items-center justify-between z-10">
                        <div>
                            <!-- Diubah ke inisialisasi awal statis agar sinkron saat pertama load -->
                            <p class="text-[10px] font-black text-brand-neon uppercase tracking-widest" id="slide-tag">MOTO STATION 01</p>
                            <h3 class="text-sm font-bold text-white uppercase tracking-tight" id="slide-title">Tune-Up & Remapping</h3>
                        </div>
                        <!-- Indikator Dot -->
                        <div class="flex gap-1.5 items-center" id="slider-dots">
                            <span class="w-4 h-2 rounded-full bg-brand-neon transition-all duration-300" id="dot0"></span>
                            <span class="w-2 h-2 rounded-full bg-white/20 transition-all duration-300" id="dot1"></span>
                            <span class="w-2 h-2 rounded-full bg-white/20 transition-all duration-300" id="dot2"></span>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </main>

    <!-- Footer -->
    <footer class="w-full max-w-7xl mx-auto px-6 py-4 border-t border-white/[0.03] flex flex-col sm:flex-row justify-between items-center gap-2 relative z-20 text-[10px] text-slate-600 font-bold tracking-wider uppercase">
        <p>&copy; {{ date('Y') }} Kri Motor Terminal Center.</p>
        <p>Framework Laravel v{{ Illuminate\Foundation\Application::VERSION }}</p>
    </footer>

    <!-- Logic Script Jalannya Slider Gambar -->
    <script>
        const slides = document.querySelectorAll('.slide');
        const tags = ["MOTO STATION 01", "ENGINE SERVICE 02", "GARAGE PERFORMANCE 03"];
        const titles = ["Tune-Up & Remapping", "Genuine Parts Supply", "Superbike Handling"];
        
        let currentSlide = 0;

        function updateSlider() {
            // Hilangkan status aktif dari slide lama
            slides.forEach((slide, index) => {
                slide.classList.remove('active');
                const dot = document.getElementById(`dot${index}`);
                if(dot) {
                    dot.classList.remove('w-4', 'bg-brand-neon');
                    dot.classList.add('w-2', 'bg-white/20');
                }
            });

            // Aktifkan slide saat ini
            slides[currentSlide].classList.add('active');
            
            // Update teks dinamis
            document.getElementById('slide-tag').innerText = tags[currentSlide];
            document.getElementById('slide-title').innerText = titles[currentSlide];
            
            // Update dot aktif menjadi lonjong & berwarna neon
            const activeDot = document.getElementById(`dot${currentSlide}`);
            if(activeDot) {
                activeDot.classList.remove('w-2', 'bg-white/20');
                activeDot.classList.add('w-4', 'bg-brand-neon');
            }

            // Atur urutan index berikutnya
            currentSlide = (currentSlide + 1) % slides.length;
        }

        // Jalankan interval slider otomatis (dimulai setelah jeda pertama agar index 0 tidak terlewat langsung)
        setInterval(updateSlider, 3500);
    </script>

</body>
</html>