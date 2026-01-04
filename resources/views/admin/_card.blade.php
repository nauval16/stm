<div class="row">
    @forelse ($data as $item)
        <div class="col-md-6 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">

                    <span class="badge bg-{{ $badge }} mb-2">
                        {{ strtoupper($item->statusTerakhir->status) }}
                    </span>

                    <h6 class="fw-bold">{{ $item->judul }}</h6>

                    <small class="text-muted">
                        👤 {{ $item->user->name }} <br>
                        📍 {{ $item->lokasi }}
                    </small>

                    <p class="mt-2">
                        {{ Str::limit($item->deskripsi, 100) }}
                    </p>

                    <a href="{{ route('admin.pengaduan.show', $item->id) }}"
                       class="btn btn-sm btn-outline-primary">
                        Detail Pengaduan
                    </a>
                </div>
            </div>
        </div>
    @empty
        <p class="text-muted">Tidak ada data</p>
    @endforelse
</div>
