@extends('layouts.front')

@push('css')
<!-- Google Fonts: Outfit -->
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<!-- Tailwind CSS Play CDN for ultra-premium Glassmorphism styles -->
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                fontFamily: {
                    outfit: ['Outfit', 'sans-serif'],
                }
            }
        }
    }
</script>
<style>
    .font-outfit {
        font-family: 'Outfit', sans-serif !important;
    }
    .hero-gradient {
        background: linear-gradient(135deg, #0f172a 0%, #0c4a47 50%, #0f172a 100%);
    }
    .glass-card {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(16px);
        border: 1px solid rgba(226, 232, 240, 0.8);
    }
</style>
@endpush

@section('content')
<div class="font-outfit min-h-screen py-16 px-4 md:px-8 bg-slate-50 flex flex-col items-center justify-start">
    <div class="w-full max-w-4xl">
        
        <!-- HERO HEADER BANNER -->
        <div class="relative rounded-[3rem] hero-gradient p-8 md:p-12 shadow-2xl overflow-hidden mb-10 text-center animate-fade-in">
            <div class="relative z-10 flex flex-col items-center">
                <div class="w-20 h-20 bg-emerald-500/20 backdrop-blur-xl border border-emerald-400/30 rounded-[1.8rem] flex items-center justify-center text-emerald-400 mb-6 shadow-inner animate-pulse">
                    <i class="fas fa-graduation-cap text-3xl"></i>
                </div>
                <h1 class="text-3xl md:text-5xl font-black text-white tracking-tight leading-none mb-3">Pengecekan Kelulusan Mandiri</h1>
                <p class="text-sm font-medium text-slate-300 max-w-xl mb-0 leading-relaxed">
                    Siswa tingkat akhir MI Tingkat 6, MTS Tingkat 9, dan MA Tingkat 12 dapat mengecek hasil kelulusan secara langsung dengan memasukkan nomor NISN.
                </p>
            </div>
            
            <!-- Glow accents -->
            <div class="absolute right-[-100px] top-[-100px] w-80 h-80 bg-emerald-500/10 rounded-full blur-[100px]"></div>
            <div class="absolute left-[-100px] bottom-[-100px] w-80 h-80 bg-teal-500/10 rounded-full blur-[100px]"></div>
        </div>

        @if(!isset($student))
            <!-- STATE 1: NISN INPUT SEARCH PANEL -->
            <div class="glass-card rounded-[3rem] p-8 md:p-12 shadow-2xl relative overflow-hidden transition-all duration-300">
                <div class="max-w-xl mx-auto">
                    <div class="text-center mb-8">
                        <span class="bg-emerald-50 text-emerald-700 text-[10px] font-black px-4 py-1.5 rounded-full uppercase tracking-widest mb-3 inline-block">Verifikasi Identitas</span>
                        <h2 class="text-2xl md:text-3xl font-black text-slate-800 tracking-tight mb-2">Cek Status Anda</h2>
                        <p class="text-xs font-medium text-slate-400">Masukkan Nomor Induk Siswa Nasional (NISN) Anda di bawah ini.</p>
                    </div>

                    @if(session('error'))
                        <div class="p-4 mb-6 bg-rose-50 border border-rose-100 rounded-2xl flex items-start gap-3 text-rose-700 text-xs font-semibold animate-shake">
                            <i class="fas fa-exclamation-circle text-lg mt-0.5"></i>
                            <div>
                                <span class="block font-bold">Pencarian Gagal</span>
                                <span class="block text-[11px] font-medium text-rose-600 mt-1">{{ session('error') }}</span>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('public.graduation.check') }}" method="POST" class="space-y-6">
                        @csrf
                        <div class="relative group">
                            <label for="nisn" class="block text-xs font-black uppercase text-slate-400 tracking-widest mb-3">Nomor NISN Siswa</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-emerald-500 transition-colors">
                                    <i class="fas fa-id-badge text-lg"></i>
                                </div>
                                <input type="text" id="nisn" name="nisn" value="{{ old('nisn') }}" required
                                    class="w-full pl-12 pr-6 py-4 bg-slate-50 border border-slate-200 text-slate-800 rounded-[1.5rem] font-bold text-lg placeholder-slate-400 focus:outline-none focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all"
                                    placeholder="Masukkan 10 digit NISN Anda">
                            </div>
                            @error('nisn')
                                <span class="block mt-2 text-rose-500 text-xs font-bold">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit" class="w-full py-4 bg-gradient-to-r from-emerald-600 to-teal-600 hover:shadow-emerald-200 hover:-translate-y-0.5 text-white rounded-[1.5rem] text-sm font-black uppercase tracking-widest text-center shadow-lg transition-all flex items-center justify-center gap-3">
                            <i class="fas fa-search"></i> CARI DATA KELULUSAN
                        </button>
                    </form>
                </div>
            </div>
        @else
            <!-- STATE 2: RENDER RESULT / COUNTDOWN -->
            
            <!-- BACK BUTTON -->
            <div class="mb-6 flex justify-start">
                <a href="{{ route('public.graduation') }}" class="px-5 py-2.5 bg-white border border-slate-200 text-slate-500 rounded-full text-xs font-black uppercase tracking-wider flex items-center gap-2 hover:bg-slate-50 transition-colors shadow-sm">
                    <i class="fas fa-arrow-left"></i> Kembali ke Pencarian
                </a>
            </div>

            @php
                $hasDate = !empty($setting->announcement_date);
                $isAnnounced = $hasDate && now()->gte($setting->announcement_date);
            @endphp

            @if(!$hasDate)
                <!-- NO ANNOUNCEMENT DATE SET -->
                <div class="glass-card rounded-[3rem] p-10 shadow-2xl text-center animate-fade-in">
                    <div class="w-16 h-16 bg-amber-50 text-amber-500 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-inner">
                        <i class="fas fa-calendar-times text-xl"></i>
                    </div>
                    <span class="bg-amber-100 text-amber-800 text-[9px] font-black px-4 py-1.5 rounded-full uppercase tracking-widest mb-3 inline-block">Jadwal Rilis</span>
                    <h3 class="text-2xl font-black text-slate-800 mb-2">Tanggal Rilis Belum Ditentukan</h3>
                    <p class="text-xs font-medium text-slate-400 max-w-md mx-auto mb-0 leading-relaxed">
                        Pihak madrasah belum menetapkan tanggal resmi rilis pengumuman kelulusan untuk jenjang kelas Anda. Silakan hubungi wali kelas Anda untuk info lebih lanjut.
                    </p>
                </div>
            @elseif(!$isAnnounced)
                <!-- COUNTDOWN PORTAL -->
                <div class="glass-card rounded-[3rem] p-10 shadow-2xl text-center">
                    <div class="w-16 h-16 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-inner">
                        <i class="fas fa-history text-xl"></i>
                    </div>
                    <span class="bg-emerald-100 text-emerald-800 text-[9px] font-black px-4 py-1.5 rounded-full uppercase tracking-widest mb-3 inline-block">Hasil Ditemukan</span>
                    <h3 class="text-2xl font-black text-slate-800 mb-2">Menghitung Mundur Rilis Kelulusan</h3>
                    <p class="text-xs font-medium text-slate-400 max-w-md mx-auto mb-8">Informasi kelulusan untuk <strong>{{ $student->nama_lengkap }}</strong> akan dibuka dalam:</p>
                    
                    <!-- COUNTDOWN TIMER GRID -->
                    <div class="grid grid-cols-4 gap-4 max-w-xl mx-auto mb-8">
                        <div class="bg-slate-900 text-white rounded-[2rem] p-4 relative overflow-hidden shadow-2xl">
                            <span id="days" class="block text-3xl md:text-5xl font-black text-emerald-400 tracking-tighter mb-1 font-mono">00</span>
                            <span class="block text-[9px] font-black uppercase text-slate-500 tracking-widest">Hari</span>
                        </div>
                        <div class="bg-slate-900 text-white rounded-[2rem] p-4 relative overflow-hidden shadow-2xl">
                            <span id="hours" class="block text-3xl md:text-5xl font-black text-emerald-400 tracking-tighter mb-1 font-mono">00</span>
                            <span class="block text-[9px] font-black uppercase text-slate-500 tracking-widest">Jam</span>
                        </div>
                        <div class="bg-slate-900 text-white rounded-[2rem] p-4 relative overflow-hidden shadow-2xl">
                            <span id="minutes" class="block text-3xl md:text-5xl font-black text-emerald-400 tracking-tighter mb-1 font-mono">00</span>
                            <span class="block text-[9px] font-black uppercase text-slate-500 tracking-widest">Menit</span>
                        </div>
                        <div class="bg-slate-900 text-white rounded-[2rem] p-4 relative overflow-hidden shadow-2xl">
                            <span id="seconds" class="block text-3xl md:text-5xl font-black text-rose-500 tracking-tighter mb-1 font-mono animate-pulse">00</span>
                            <span class="block text-[9px] font-black uppercase text-slate-500 tracking-widest">Detik</span>
                        </div>
                    </div>
                    
                    <div class="inline-flex items-center gap-2 px-6 py-3 bg-emerald-50 text-emerald-700 rounded-full text-xs font-black uppercase tracking-wider">
                        <i class="fas fa-calendar-alt"></i> Tanggal Rilis: {{ $setting->announcement_date->translatedFormat('d F Y - H:i') }} WIB
                    </div>
                </div>

                <!-- COUNTDOWN SCRIPT -->
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        const announcementDate = new Date("{{ $setting->announcement_date->format('Y-m-d H:i:s') }}").getTime();
                        
                        function updateTimer() {
                            const now = new Date().getTime();
                            const difference = announcementDate - now;
                            
                            if (difference <= 0) {
                                clearInterval(timerInterval);
                                location.reload();
                                return;
                            }
                            
                            const days = Math.floor(difference / (1000 * 60 * 60 * 24));
                            const hours = Math.floor((difference % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                            const minutes = Math.floor((difference % (1000 * 60 * 60)) / (1000 * 60));
                            const seconds = Math.floor((difference % (1000 * 60)) / 1000);
                            
                            document.getElementById('days').innerText = String(days).padStart(2, '0');
                            document.getElementById('hours').innerText = String(hours).padStart(2, '0');
                            document.getElementById('minutes').innerText = String(minutes).padStart(2, '0');
                            document.getElementById('seconds').innerText = String(seconds).padStart(2, '0');
                        }
                        
                        updateTimer();
                        const timerInterval = setInterval(updateTimer, 1000);
                    });
                </script>
            @else
                <!-- ANNOUNCEMENT RELEASED -->
                @if($student->student_status_id == 2)
                    <!-- STATUS: GRADUATED (LULUS) -->
                    <div class="glass-card rounded-[3rem] p-1 shadow-2xl overflow-hidden animate-fade-in">
                        <!-- Top Header banner -->
                        <div class="bg-gradient-to-r from-emerald-600 to-teal-600 p-8 text-center text-white relative">
                            <div class="w-16 h-16 bg-white/20 backdrop-blur-xl border border-white/30 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-2xl animate-bounce">
                                <i class="fas fa-award text-2xl text-white"></i>
                            </div>
                            <span class="bg-emerald-800/40 text-[9px] font-black px-4 py-1.5 rounded-full uppercase tracking-widest mb-3 inline-block">Hasil Kelulusan Resmi</span>
                            <h2 class="text-3xl font-black tracking-tight leading-none">DINYATAKAN LULUS</h2>
                            
                            <div class="absolute right-[-50px] top-[-50px] w-48 h-48 bg-white/10 rounded-full blur-2xl"></div>
                        </div>
                        
                        <div class="p-8 md:p-12">
                            <div class="border-2 border-dashed border-slate-200 rounded-[2rem] p-6 md:p-8 bg-slate-50/50 mb-8 text-center">
                                <span class="text-slate-400 text-xs font-bold uppercase tracking-widest block mb-2">Selamat Kepada</span>
                                <div class="text-2xl md:text-3xl font-black text-slate-800 tracking-tight mb-2">{{ $student->nama_lengkap }}</div>
                                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-6">NISN: {{ $student->nisn }} | Kelas: {{ $student->classGroup->group_name ?? '-' }}</p>
                                
                                <div class="h-[1px] bg-slate-200 w-full mb-6"></div>
                                
                                <p class="text-sm font-semibold text-slate-600 italic leading-relaxed max-w-xl mx-auto mb-0">
                                    "{{ $setting->announcement_text ?: 'Selamat! Anda dinyatakan LULUS. Tetap semangat menempuh jenjang berikutnya dan jaga nama baik almamater.' }}"
                                </p>
                            </div>
                            
                            <div class="flex justify-center">
                                <a href="{{ route('public.graduation.print-skl', ['nisn' => $student->nisn]) }}" target="_blank" 
                                    class="px-8 py-4 bg-gradient-to-r from-emerald-600 to-teal-600 hover:shadow-emerald-200 hover:-translate-y-1 text-white rounded-[1.5rem] text-sm font-black uppercase tracking-widest text-center shadow-lg transition-all flex items-center justify-center gap-3">
                                    <i class="fas fa-print"></i> Cetak SKL Digital Resmi <i class="fas fa-arrow-right ml-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- CONFETTI SCRIPT -->
                    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
                    <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            var end = Date.now() + (3 * 1000);
                            var interval = setInterval(function() {
                                if (Date.now() > end) {
                                    return clearInterval(interval);
                                }
                                confetti({
                                    startVelocity: 30,
                                    spread: 360,
                                    ticks: 60,
                                    origin: {
                                        x: Math.random(),
                                        y: Math.random() - 0.2
                                    }
                                });
                            }, 200);
                        });
                    </script>
                @else
                    <!-- STATUS: NOT GRADUATED / DELAYED -->
                    <div class="glass-card rounded-[3rem] p-1 shadow-2xl overflow-hidden animate-fade-in">
                        <!-- Top Header banner -->
                        <div class="bg-gradient-to-r from-rose-600 to-red-600 p-8 text-center text-white relative">
                            <div class="w-16 h-16 bg-white/20 backdrop-blur-xl border border-white/30 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-2xl">
                                <i class="fas fa-exclamation-circle text-2xl text-white"></i>
                            </div>
                            <span class="bg-rose-800/40 text-[9px] font-black px-4 py-1.5 rounded-full uppercase tracking-widest mb-3 inline-block">Hasil Kelulusan</span>
                            <h2 class="text-3xl font-black tracking-tight leading-none">Status: Tertunda / Belum Lulus</h2>
                            
                            <div class="absolute right-[-50px] top-[-50px] w-48 h-48 bg-white/10 rounded-full blur-2xl"></div>
                        </div>
                        
                        <div class="p-8 md:p-12 text-center">
                            <div class="border-2 border-dashed border-slate-200 rounded-[2rem] p-6 md:p-8 bg-slate-50/50 mb-8 max-w-xl mx-auto">
                                <div class="text-xl font-black text-slate-800 mb-2">{{ $student->nama_lengkap }}</div>
                                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-6">NISN: {{ $student->nisn }} | Kelas: {{ $student->classGroup->group_name ?? '-' }}</p>
                                
                                <p class="text-sm font-medium text-slate-600 leading-relaxed mb-0">
                                    {{ $setting->non_graduation_text ?: 'Mohon maaf, Anda dinyatakan BELUM LULUS. Silakan hubungi pihak madrasah atau wali kelas untuk mendapatkan informasi dan pengarahan lebih lanjut.' }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endif
            @endif
        @endif

    </div>
</div>
@endsection
