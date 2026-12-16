@extends('layouts.app')

@section('title', 'Dashboard Peminjam - AsetKampus')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold mb-0">Dashboard Peminjam</h3>
    <p class="text-muted mb-0">Halo, {{ auth()->user()->name }} (NIM/NIP: {{ auth()->user()->nim_nip }})</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Aset Siap Dipinjam</div>
                <div class="fs-3 fw-bold text-success">{{ $stats['aset_tersedia'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Total Pengajuan Saya</div>
                <div class="fs-3 fw-bold">{{ $stats['pinjaman_saya'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Menunggu Persetujuan Admin</div>
                <div class="fs-3 fw-bold text-warning">{{ $stats['menunggu_persetujuan'] }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-bold">Cek Ketersediaan Aset Real-Time (REST API <code>/api/v1/aset</code>)</span>
        <span class="badge bg-info text-dark" id="apiStatusBadge">Memuat API...</span>
    </div>
    <div class="card-body">
        <div class="row g-2 mb-3">
            <div class="col-md-8">
                <input type="text" id="apiSearchInput" class="form-control" placeholder="Ketik nama atau kode aset (contoh: Proyektor, Kamera, AST)...">
            </div>
            <div class="col-md-4">
                <select id="apiStatusSelect" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="tersedia" selected>Tersedia</option>
                    <option value="dipinjam">Dipinjam</option>
                    <option value="rusak">Rusak</option>
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-sm table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Nama Aset</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody id="apiAsetTableBody">
                    <tr><td colspan="5" class="text-center text-muted py-3">Memuat data dari API...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('apiSearchInput');
    const statusSelect = document.getElementById('apiStatusSelect');
    const tableBody = document.getElementById('apiAsetTableBody');
    const statusBadge = document.getElementById('apiStatusBadge');

    async function loadAsetFromApi() {
        const params = new URLSearchParams({
            search: searchInput.value.trim(),
            status: statusSelect.value,
            per_page: 5
        });

        statusBadge.textContent = 'Mengambil data...';
        statusBadge.className = 'badge bg-warning text-dark';

        try {
            const response = await fetch(`/api/v1/aset?${params.toString()}`, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || 'Gagal memuat API');
            }

            statusBadge.textContent = `HTTP 200 OK (${result.meta.total} data)`;
            statusBadge.className = 'badge bg-success';

            if (result.data.length === 0) {
                tableBody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-3">Tidak ada aset sesuai filter.</td></tr>';
                return;
            }

            tableBody.innerHTML = result.data.map(item => `
                <tr>
                    <td class="fw-semibold">${item.kode_aset}</td>
                    <td>${item.nama_aset} <span class="text-muted small">${item.merk ?? ''}</span></td>
                    <td>${item.lokasi?.nama_lokasi ?? '-'}</td>
                    <td><span class="badge ${item.status === 'tersedia' ? 'bg-success' : 'bg-secondary'}">${item.status.toUpperCase()}</span></td>
                    <td class="text-end">
                        ${item.status === 'tersedia'
                            ? `<a href="/peminjaman/create?aset_id=${item.id}" class="btn btn-sm btn-primary">Pinjam</a>`
                            : '<span class="text-muted small">-</span>'}
                    </td>
                </tr>
            `).join('');
        } catch (error) {
            statusBadge.textContent = 'Error API';
            statusBadge.className = 'badge bg-danger';
            tableBody.innerHTML = `<tr><td colspan="5" class="text-center text-danger py-3">${error.message}</td></tr>`;
        }
    }

    let debounceTimer;
    searchInput.addEventListener('input', () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(loadAsetFromApi, 300);
    });
    statusSelect.addEventListener('change', loadAsetFromApi);

    loadAsetFromApi();
});
</script>
@endpush