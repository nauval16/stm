<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Pengaduan - Smart Traffic Bandung</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

@include('include.navbar', ['activePage' => 'pengaduan'])

<div class="px-4 py-6 md:px-8 md:py-10">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        {{-- ================= FORM ================= --}}
        <div class="bg-white p-6 rounded-xl shadow-lg">
            <h2 class="text-2xl font-semibold text-center mb-6 text-blue-800">
                Formulir Pengaduan
            </h2>

            <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Nama --}}
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium">Nama</label>
                    <input type="text" readonly
                        value="{{ auth()->user()->name }}"
                        class="w-full px-4 py-2 bg-gray-100 border rounded-lg">
                </div>

                {{-- Judul --}}
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium">Judul Pengaduan</label>
                    <input type="text" name="judul" required
                        class="w-full px-4 py-2 border rounded-lg">
                </div>

                {{-- Deskripsi --}}
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium">Deskripsi</label>
                    <textarea name="deskripsi" rows="4" required
                        class="w-full px-4 py-2 border rounded-lg"></textarea>
                </div>

                {{-- PILIH JALAN (DARI DATABASE) --}}
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium">Lokasi / Jalan</label>
                    <select name="jalan_id" required
                        class="w-full px-4 py-2 border rounded-lg">
                        <option value="">-- Pilih Jalan --</option>
                        @foreach ($jalan as $j)
                            <option value="{{ $j->id }}">
                                {{ $j->nama_jalan }} - {{ $j->kecamatan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Lokasi Detail --}}
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium">Detail Lokasi</label>
                    <input type="text" name="lokasi" required
                        placeholder="Contoh: dekat lampu merah"
                        class="w-full px-4 py-2 border rounded-lg">
                </div>

                {{-- Lampiran --}}
                <div class="mb-6">
                    <label class="block text-gray-700 font-medium">
                        Lampiran Foto (boleh lebih dari 1)
                    </label>
                    <input type="file" name="lampiran[]" multiple
                        class="w-full px-4 py-2 border rounded-lg">
                </div>

                <button type="submit"
                    class="w-full bg-blue-800 text-white py-2 rounded-lg hover:bg-blue-700">
                    Kirim Pengaduan
                </button>
            </form>
        </div>

        {{-- ================= TABEL ================= --}}
        <div class="bg-white p-4 rounded-xl shadow-lg overflow-auto">
            <h2 class="text-xl font-semibold text-blue-800 mb-4 text-center">
                Riwayat Pengaduan Saya
            </h2>

            <table class="w-full border">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3">Judul</th>
                        <th class="px-4 py-3">Jalan</th>
                        <th class="px-4 py-3">Lokasi</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Lampiran</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengaduan as $p)
                        @php
                            $statusTerakhir = $p->status->last();
                            $warna = match($statusTerakhir?->nama_status) {
                                'Diproses' => 'bg-red-600',
                                'Diterima' => 'bg-yellow-500',
                                'Selesai' => 'bg-green-600',
                                default => 'bg-gray-500'
                            };
                        @endphp

                        <tr class="border-t">
                            <td class="px-4 py-3">{{ $p->judul }}</td>
                            <td class="px-4 py-3">{{ $p->jalan->nama_jalan }}</td>
                            <td class="px-4 py-3">{{ $p->lokasi }}</td>

                            <td class="px-4 py-3">
                                <span class="{{ $warna }} text-white px-3 py-1 rounded text-sm">
                                    {{ $statusTerakhir?->nama_status ?? 'Menunggu' }}
                                </span>
                            </td>

                            <td class="px-4 py-3">
                                @foreach ($p->lampiran as $l)
                                    <img src="{{ asset('storage/'.$l->file_path) }}"
                                         class="h-14 w-14 inline-block rounded mr-2 mb-2">
                                @endforeach
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-6 text-gray-500">
                                Belum ada pengaduan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

@include('include.footer')

</body>
</html>
