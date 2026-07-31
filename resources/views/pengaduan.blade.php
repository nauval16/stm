@extends('layouts.user-main')

@section('title', 'Layanan Pengaduan - Smart Traffic Management Kab. Bandung')

{{-- Memberitahu navbar bahwa menu yang aktif adalah pengaduan --}}
@php $activePage = 'pengaduan'; @endphp

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10 md:px-6 md:py-12">
    
    <div class="mb-8 text-center max-w-2xl mx-auto">
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Pusat Layanan Pengaduan Warga</h1>
        <p class="text-gray-500 mt-2">Sampaikan laporan mengenai jalan rusak, lampu lalu lintas padam, atau genangan banjir di wilayah Kabupaten Bandung agar segera ditindaklanjuti.</p>
    </div>

    {{-- ALERT SUCCESS --}}
    @if(session('success'))
        <div class="mb-8 max-w-4xl mx-auto bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-2xl flex items-center gap-3 shadow-sm">
            <i class="fas fa-check-circle text-emerald-500 text-xl"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif
    {{-- ALERT ERROR VALIDASI --}}
    @if ($errors->any())
        <div class="mb-6 max-w-4xl mx-auto bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-2xl shadow-sm">
            <div class="flex items-center gap-3 mb-2">
                <i class="fas fa-exclamation-triangle text-red-500 text-xl"></i>
                <span class="font-bold">Gagal Mengirim Pengaduan! Periksa kembali isian berikut:</span>
            </div>
            <ul class="list-disc list-inside text-sm space-y-1 pl-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        {{-- ================= FORMULIR PENGADUAN (5 Kolom) ================= --}}
        <div class="lg:col-span-5 bg-white p-6 md:p-8 rounded-3xl shadow-sm border border-gray-200">
            <div class="flex items-center gap-3 mb-6 border-b pb-4">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold">
                    <i class="fas fa-edit"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900">Buat Laporan Baru</h2>
                    <p class="text-xs text-gray-500">Pastikan informasi dan foto sesuai fakta lapangan.</p>
                </div>
            </div>

            <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                {{-- Nama (Readonly) --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">Nama Pelapor</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400">
                            <i class="fas fa-user"></i>
                        </span>
                        <input type="text" readonly value="{{ auth()->user()->name }}"
                               class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-300 text-gray-600 rounded-xl text-sm font-medium focus:outline-none">
                    </div>
                </div>

                {{-- Judul --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">Judul Pengaduan</label>
                    <input type="text" name="judul" required placeholder="Contoh: Jalan Berlubang Besar di Jl. Raya Baleendah"
                           class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 text-gray-900 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition">
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">Deskripsi Detail</label>
                    <textarea name="deskripsi" rows="3" required placeholder="Jelaskan kondisi kerusakan atau hambatan selengkap mungkin..."
                              class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 text-gray-900 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition"></textarea>
                </div>

                {{-- PILIH JALAN --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">Titik Ruas Jalan</label>
                    <select name="jalan_id" required
                            class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 text-gray-900 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition">
                        <option value="">-- Pilih Ruas Jalan --</option>
                        @foreach ($jalan as $j)
                            <option value="{{ $j->id }}">
                                {{ $j->nama_jalan }} (Kec. {{ $j->kecamatan }})
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Lokasi Detail --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">Patokan / Lokasi Detail</label>
                    <input type="text" name="lokasi" required placeholder="Contoh: Depan Kantor Kelurahan / Dekat Lampu Merah"
                           class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 text-gray-900 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition">
                </div>

                {{-- Lampiran --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">Lampiran Foto Bukti (Bisa > 1)</label>
                    <input type="file" name="lampiran[]" multiple accept="image/*"
                           class="w-full px-4 py-2 bg-gray-50 border border-gray-300 text-gray-700 rounded-xl text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition">
                </div>

                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl transition shadow-md text-sm flex items-center justify-center gap-2 mt-2">
                    <i class="fas fa-paper-plane"></i> Kirim Laporan Pengaduan
                </button>
            </form>
        </div>

        {{-- ================= TABEL RIWAYAT (7 Kolom) ================= --}}
        <div class="lg:col-span-7 bg-white p-6 md:p-8 rounded-3xl shadow-sm border border-gray-200">
            <div class="flex items-center justify-between mb-6 border-b pb-4">
                <div>
                    <h2 class="text-xl font-bold text-gray-900">Riwayat Pengaduan Saya</h2>
                    <p class="text-xs text-gray-500">Pantau perkembangan status penanganan laporan Anda di sini.</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-gray-700 uppercase text-xs font-bold border-b border-gray-200">
                        <tr>
                            <th class="px-4 py-3.5">Judul & Lokasi</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-4 py-3.5">Lampiran</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($pengaduan as $p)
                            @php
                                $statusTerakhir = strtolower($p->status->first()?->status ?? 'menunggu');
                                $badgeColor = match($statusTerakhir) {
                                    'menunggu' => 'bg-amber-100 text-amber-800 border-amber-200',
                                    'diproses' => 'bg-blue-100 text-blue-800 border-blue-200',
                                    'selesai'  => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                    'ditolak'  => 'bg-red-100 text-red-800 border-red-200',
                                    default    => 'bg-gray-100 text-gray-800 border-gray-200'
                                };
                            @endphp

                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="px-4 py-4 align-top">
                                    <p class="font-bold text-gray-900">{{ $p->judul }}</p>
                                    <p class="text-xs text-gray-500 mt-0.5"><i class="fas fa-road text-gray-400"></i> {{ $p->jalan->nama_jalan }}</p>
                                    <p class="text-xs text-gray-400"><i class="fas fa-map-pin text-red-400"></i> {{ $p->lokasi }}</p>
                                </td>

                                <td class="px-4 py-4 align-top">
                                    <span class="inline-block px-3 py-1 rounded-full text-xs font-bold border uppercase tracking-wider {{ $badgeColor }}">
                                        {{ $statusTerakhir }}
                                    </span>
                                </td>

                                <td class="px-4 py-4 align-top">
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach ($p->lampiran as $l)
                                            <a href="{{ asset('storage/'.$l->file_path) }}" target="_blank">
                                                <img src="{{ asset('storage/'.$l->file_path) }}"
                                                     class="h-12 w-12 object-cover rounded-lg border border-gray-200 hover:scale-105 transition shadow-sm">
                                            </a>
                                        @endforeach
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-12 text-gray-400">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <i class="fas fa-folder-open text-4xl text-gray-300"></i>
                                        <p class="font-medium text-gray-500">Belum ada riwayat pengaduan yang dikirimkan.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection