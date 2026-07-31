@extends('layouts.user-main')

@section('title', 'Layanan - Smart Traffic Management Kab. Bandung')

{{-- Memberitahu navbar bahwa menu yang aktif adalah layanan --}}
@php $activePage = 'layanan'; @endphp

@section('content')
    {{-- HERO SECTION --}}
    <section class="relative bg-gradient-to-b from-blue-50 to-white py-24 overflow-hidden border-b border-gray-100">
        <!-- Elemen Dekorasi Latar -->
        <div class="absolute top-0 right-0 -mt-20 -mr-20 w-80 h-80 bg-blue-100 rounded-full blur-3xl opacity-50"></div>
        <div class="absolute bottom-0 left-0 -mb-20 -ml-20 w-72 h-72 bg-blue-200 rounded-full blur-3xl opacity-30"></div>

        <div class="relative max-w-screen-xl mx-auto px-6 lg:px-8 grid lg:grid-cols-2 gap-12 items-center">
            <div class="z-10">
                <span class="text-blue-600 font-bold tracking-wider uppercase text-sm mb-2 block">Pusat Layanan Terpadu</span>
                <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-6 leading-tight">
                    Solusi Cerdas untuk <span class="text-blue-700">Mobilitas Anda</span>
                </h1>
                <p class="text-gray-600 text-lg mb-8 leading-relaxed">
                    Platform terintegrasi yang memberdayakan masyarakat melalui akses informasi lalu lintas real-time dan pelaporan infrastruktur digital di Kabupaten Bandung.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ url('/cctv') }}"
                       class="inline-flex justify-center items-center bg-blue-700 text-white px-8 py-3.5 rounded-xl font-bold hover:bg-blue-800 transition shadow-lg hover:shadow-blue-700/40">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                        Akses CCTV
                    </a>
                    <a href="{{ url('/pengaduan') }}"
                       class="inline-flex justify-center items-center bg-white text-blue-700 border-2 border-blue-600 px-8 py-3.5 rounded-xl font-bold hover:bg-blue-50 transition shadow-sm">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        Kirim Pengaduan
                    </a>
                </div>
            </div>

            <div class="flex justify-center relative z-10">
                <img src="{{ asset('img/layanan.png') }}"
                     alt="Ilustrasi Layanan"
                     class="w-full max-w-lg rounded-2xl shadow-2xl transform hover:scale-[1.02] transition duration-500" />
            </div>
        </div>
    </section>

    {{-- FITUR UNGGULAN --}}
    <section class="py-24 bg-gray-50">
        <div class="max-w-screen-xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-4">
                    Fitur Unggulan Sistem
                </h2>
                <div class="w-24 h-1 bg-blue-600 mx-auto rounded-full mb-6"></div>
                <p class="text-gray-500 max-w-2xl mx-auto text-lg">
                    Dirancang khusus untuk mendukung transparansi, respons cepat pemerintah, dan keterlibatan aktif masyarakat dalam mewujudkan konsep kota cerdas.
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

                {{-- Card 1: CCTV --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 transform transition-all duration-300 hover:-translate-y-2 hover:shadow-xl group">
                    <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                    </div>
                    <h4 class="text-xl font-bold text-gray-900 mb-3">
                        Pemantauan CCTV
                    </h4>
                    <p class="text-gray-600 leading-relaxed">
                        Pantau kondisi lalu lintas dan titik rawan kemacetan secara langsung (real-time) melalui integrasi kamera dari berbagai sudut strategis.
                    </p>
                </div>

                {{-- Card 2: Pengaduan --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 transform transition-all duration-300 hover:-translate-y-2 hover:shadow-xl group">
                    <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <h4 class="text-xl font-bold text-gray-900 mb-3">
                        Pelaporan Pengaduan
                    </h4>
                    <p class="text-gray-600 leading-relaxed">
                        Masyarakat dapat melampirkan foto dan koordinat untuk melaporkan jalan rusak, banjir, atau fasilitas umum yang bermasalah secara digital.
                    </p>
                </div>

                {{-- Card 3: Rute --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 transform transition-all duration-300 hover:-translate-y-2 hover:shadow-xl group">
                    <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                    </div>
                    <h4 class="text-xl font-bold text-gray-900 mb-3">
                        Rute Alternatif Cerdas
                    </h4>
                    <p class="text-gray-600 leading-relaxed">
                        Sistem navigasi pintar yang memberikan rekomendasi jalur teraman dengan menghindari titik rawan macet dan genangan banjir terverifikasi.
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- CTA (Call To Action) SECTION --}}
    <section class="relative bg-blue-900 py-16 overflow-hidden">
        <!-- Dekorasi CTA -->
        <div class="absolute inset-0 opacity-10">
            <svg class="h-full w-full" xmlns="http://www.w3.org/2000/svg"><defs><pattern id="cta-pattern" width="40" height="40" patternUnits="userSpaceOnUse"><path d="M0 40L40 0H20L0 20M40 40V20L20 40" fill="currentColor" fill-opacity="0.5" /></pattern></defs><rect width="100%" height="100%" fill="url(#cta-pattern)" /></svg>
        </div>

        <div class="relative max-w-4xl mx-auto px-6 text-center text-white z-10">
            <h2 class="text-3xl md:text-4xl font-extrabold mb-6">
                Bersama Wujudkan Mobilitas yang Lebih Baik
            </h2>
            <p class="text-blue-200 text-lg mb-10 max-w-2xl mx-auto">
                Partisipasi Anda sangat berarti. Laporkan setiap kendala di jalan raya dan bantu pemerintah daerah menciptakan lingkungan yang aman bagi semua pengguna jalan.
            </p>
            <a href="{{ url('/pengaduan') }}"
               class="inline-block bg-white text-blue-900 px-10 py-4 rounded-xl font-bold text-lg hover:bg-gray-100 hover:scale-105 transition-all duration-300 shadow-xl">
                Laporkan Sekarang
            </a>
        </div>
    </section>
@endsection