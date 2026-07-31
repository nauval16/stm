@extends('layouts.user-main')

@section('title', 'Beranda - Smart Traffic Management Kab. Bandung')

{{-- Memberitahu navbar bahwa menu yang aktif adalah beranda --}}
@php $activePage = 'beranda'; @endphp

@section('content')
    <!-- HERO SECTION STM -->
    <div class="relative bg-gradient-to-b from-blue-50 overflow-hidden">
      <!-- Dekorasi Background -->
      <div class="hidden sm:block sm:absolute sm:inset-y-0 sm:h-full sm:w-full" aria-hidden="true">
        <div class="relative h-full max-w-7xl mx-auto">
          <svg class="absolute right-full transform translate-y-1/4 translate-x-1/4 lg:translate-x-1/2" width="404" height="784" fill="none" viewBox="0 0 404 784">
            <defs>
              <pattern id="f210dbf6-a58d-4871-961e-36d5016a0f49" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse">
                <rect x="0" y="0" width="4" height="4" class="text-gray-200" fill="currentColor" />
              </pattern>
            </defs>
            <rect width="404" height="784" fill="url(#f210dbf6-a58d-4871-961e-36d5016a0f49)" />
          </svg>
        </div>
      </div>

      <div class="relative pt-16 pb-20 px-4 sm:px-6 lg:pt-24 lg:pb-28 lg:px-8 max-w-screen-xl mx-auto">
        <div class="text-center">
          
          <!-- Badge/Label Pemanis -->
          <span class="inline-flex items-center px-4 py-1.5 rounded-full text-sm font-semibold bg-blue-100 text-blue-800 mb-6 border border-blue-200 shadow-sm">
            <span class="flex w-2.5 h-2.5 bg-blue-600 rounded-full mr-2 animate-pulse"></span>
            Sistem Terintegrasi Kab. Bandung
          </span>

          <!-- Judul Utama -->
          <h1 class="text-4xl tracking-tight font-extrabold text-gray-900 sm:text-5xl md:text-6xl">
            <span class="block">Smart Traffic Management</span>
            <span class="block text-blue-700 mt-2">Perjalanan Aman & Lancar</span>
          </h1>
          
          <!-- Deskripsi -->
          <p class="mt-4 max-w-2xl mx-auto text-base text-gray-500 sm:text-lg md:text-xl">
            Pantau kondisi lalu lintas secara real-time, temukan rute alternatif hindari banjir, dan jadilah pahlawan jalanan dengan melaporkan kerusakan infrastruktur langsung ke instansi terkait.
          </p>
          
          <!-- CONTAINER TOMBOL -->
          <div class="mt-8 sm:mt-10 max-w-md mx-auto flex flex-col sm:flex-row justify-center gap-4 sm:gap-6">
            <!-- Tombol Utama (CCTV) -->
            <a href="{{ url('/cctv') }}" class="w-full sm:w-auto flex items-center justify-center px-8 py-3.5 border border-transparent text-base font-bold rounded-xl text-white bg-blue-700 hover:bg-blue-800 transition shadow-lg hover:shadow-blue-700/30">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
              </svg>
              Pantau CCTV
            </a>
            
            <!-- Tombol Sekunder (Pengaduan) -->
            <a href="{{ url('/pengaduan') }}" class="w-full sm:w-auto flex items-center justify-center px-8 py-3.5 border-2 border-gray-300 text-base font-bold rounded-xl text-gray-700 bg-white hover:bg-gray-50 hover:border-blue-600 hover:text-blue-700 transition shadow-sm">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
              </svg>
              Buat Pengaduan
            </a>
          </div>
        </div>
      </div>
    </div>

    {{-- TRANSPARANSI PENANGANAN (PENGGANTI FITUR) --}}
    <section class="py-20 px-6 bg-white">
        <div class="max-w-screen-xl mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Transparansi Penanganan</h2>
                <p class="text-gray-500 max-w-2xl mx-auto">Bukti nyata komitmen kami dalam merespons dan menindaklanjuti laporan infrastruktur dari masyarakat secara cepat dan tepat.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse ($pengaduan_selesai ?? [] as $item)
    @php
        // Ambil foto laporan awal warga (SEBELUM)
        $fotoSebelum = $item->lampiran->first() ? asset('storage/' . $item->lampiran->first()->file_path) : null;
        
        // Ambil foto bukti dari admin (SESUDAH) - Asumsi dari relasi status terbaru yang berstatus selesai
        $statusSelesai = $item->status->where('status', 'selesai')->first();
        $fotoSesudah = ($statusSelesai && $statusSelesai->foto_bukti) ? asset('storage/' . $statusSelesai->foto_bukti) : null;
    @endphp

    <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition duration-300 border border-gray-100 overflow-hidden flex flex-col">
        
        <!-- GRID FOTO BEFORE & AFTER -->
        <div class="grid grid-cols-2 gap-1 bg-gray-200">
            <!-- SEBELUM -->
            <div class="relative h-40">
                <div class="absolute top-2 left-2 bg-red-500 text-white text-[10px] font-bold px-2 py-1 rounded shadow-md z-10">SEBELUM</div>
                @if($fotoSebelum)
                    <img src="{{ $fotoSebelum }}" class="w-full h-full object-cover filter brightness-90">
                @else
                    <div class="w-full h-full flex items-center justify-center bg-gray-100 text-gray-400"><i class="fas fa-image"></i></div>
                @endif
            </div>

            <!-- SESUDAH -->
            <div class="relative h-40">
                <div class="absolute top-2 left-2 bg-emerald-500 text-white text-[10px] font-bold px-2 py-1 rounded shadow-md z-10">SESUDAH</div>
                @if($fotoSesudah)
                    <img src="{{ $fotoSesudah }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center bg-emerald-50 text-emerald-400"><i class="fas fa-check-circle text-2xl"></i></div>
                @endif
            </div>
        </div>

        <!-- KONTEN -->
        <div class="p-5 flex-1 flex flex-col">
            <h3 class="text-base font-bold mb-2 text-gray-900 line-clamp-2">{{ $item->judul }}</h3>
            
            <div class="mt-auto space-y-1.5 text-xs text-gray-600">
                <p class="flex items-start gap-2">
                    <i class="fas fa-map-marker-alt text-red-500 mt-0.5 w-4 text-center"></i> 
                    <span class="line-clamp-1 font-medium">{{ $item->jalan->nama_jalan ?? '-' }}</span>
                </p>
                <p class="flex items-start gap-2">
                    <i class="fas fa-check-circle text-emerald-500 mt-0.5 w-4 text-center"></i> 
                    <span class="line-clamp-2">{{ $statusSelesai->deskripsi ?? 'Masalah telah diselesaikan oleh instansi terkait.' }}</span>
                </p>
            </div>
        </div>
    </div>
@empty
    <!-- ... (Bagian empty state tetap sama seperti sebelumnya) ... -->
@endforelse
            </div>
            
            <div class="text-center mt-10">
                <a href="{{ url('/pengaduan') }}" class="text-blue-600 font-bold hover:text-blue-800 transition inline-flex items-center gap-2">
                    Lihat Cara Melapor <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    {{-- ULASAN PENGGUNA --}}
    <section class="bg-blue-50 py-20">
        <div class="max-w-7xl mx-auto px-5">
            <h2 class="text-3xl font-extrabold text-blue-800 text-center mb-4">Apa Kata Pengguna?</h2>
            <p class="text-center text-gray-600 mb-12">Ulasan jujur dari masyarakat yang telah menggunakan layanan STM.</p>

            <div class="grid md:grid-cols-3 gap-6">
                @forelse ($ulasan as $item)
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition flex flex-col h-full">
                        <div class="flex mb-4">
                            @for ($i = 1; $i <= 5; $i++)
                                <span class="{{ $i <= $item->nilai ? 'text-amber-400' : 'text-gray-200' }} text-lg">★</span>
                            @endfor
                        </div>
                        <p class="italic mb-6 text-gray-600 line-clamp-4 flex-grow">"{{ $item->deskripsi }}"</p>

                        <div class="flex items-center mt-auto pt-4 border-t border-gray-50">
                            <img src="{{ asset('uploads/profil/'.$item->user->foto_profil) }}"
                                 class="h-12 w-12 rounded-full mr-4 object-cover border border-gray-200">
                            <div>
                                <h6 class="font-bold text-gray-800">{{ $item->user->nama }}</h6>
                                <p class="text-xs text-gray-400 font-medium">{{ $item->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center text-gray-500 bg-white py-12 rounded-2xl border border-gray-200 border-dashed">
                        <i class="fas fa-star text-4xl text-gray-300 mb-3"></i>
                        <p class="font-medium">Belum ada ulasan. Jadilah yang pertama memberikan ulasan!</p>
                    </div>
                @endforelse
            </div>

            <div class="text-center mt-12">
                <a href="{{ url('/ulasan') }}"
                   class="inline-flex items-center justify-center gap-2 px-8 py-3.5 bg-blue-700 text-white font-bold rounded-xl hover:bg-blue-800 shadow-lg hover:shadow-blue-700/30 transition">
                    <i class="fas fa-comment-dots"></i> Berikan Ulasan Anda
                </a>
            </div>
        </div>
    </section>
@endsection