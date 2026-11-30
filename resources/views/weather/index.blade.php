@extends('layouts.app')

@section('title', 'Data Cuaca')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-table"></i> Data Monitoring Cuaca</h4>
    <a href="{{ route('weather.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Data
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="weatherTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Lokasi</th>
                        <th>Suhu (°C)</th>
                        <th>Kelembapan (%)</th>
                        <th>Angin (km/jam)</th>
                        <th>Kondisi</th>
                        <th>Waktu Pencatatan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($weathers as $w)
                        <tr id="weather-row-{{ $w->id }}">
                            <td>{{ $loop->iteration + ($weathers->currentPage() - 1) * $weathers->perPage() }}</td>
                            <td>{{ $w->location }}</td>
                            <td>{{ number_format($w->temperature, 1) }}</td>
                            <td>{{ $w->humidity }}</td>
                            <td>{{ number_format($w->wind_speed, 1) }}</td>
                            <td><span class="badge {{ $w->conditionBadgeClass() }}">{{ $w->condition }}</span></td>
                            <td>{{ $w->recorded_at->translatedFormat('d M Y H:i') }}</td>
                            <td class="text-end">
                                <a href="{{ route('weather.show', $w) }}" class="btn btn-sm btn-outline-secondary" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('weather.edit', $w) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger btn-delete-weather"
                                        data-id="{{ $w->id }}" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Belum ada data cuaca.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3">
    {{ $weathers->links() }}
</div>
@endsection

@push('scripts')
<script>
// Hapus data cuaca via AJAX (tanpa reload halaman)
document.addEventListener('click', function (e) {
    const btn = e.target.closest('.btn-delete-weather');
    if (!btn) return;

    const id = btn.dataset.id;
    if (!confirm('Yakin ingin menghapus data cuaca ini?')) return;

    fetch(`/cuaca/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN,
            'Accept': 'application/json',
        },
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const row = document.getElementById(`weather-row-${id}`);
            if (row) row.remove();
            showToast(data.message, true);
        } else {
            showToast('Gagal menghapus data.', false);
        }
    })
    .catch(() => showToast('Terjadi kesalahan saat menghapus data.', false));
});
</script>
@endpush
