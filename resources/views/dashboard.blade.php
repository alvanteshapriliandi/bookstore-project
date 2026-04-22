@extends('layouts.master')

@section('content')
<style>
    .stat-card {
        border: 1px solid #e9eefc;
        border-radius: 14px;
        background: linear-gradient(140deg, #ffffff, #f8faff);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(41, 82, 255, 0.08);
    }

    .stat-label {
        color: #64748b;
        font-size: 0.82rem;
        margin-bottom: 6px;
    }

    .stat-value {
        font-size: 1.5rem;
        font-weight: 700;
        margin: 0;
        color: #1e293b;
    }

    .stock-badge.low {
        background: #fee2e2;
        color: #b91c1c;
    }

    .stock-badge.good {
        background: #dcfce7;
        color: #166534;
    }
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-3 col-sm-6">
            <div class="card stat-card">
                <div class="card-body">
                    <p class="stat-label">Total Jenis Bunga</p>
                    <p class="stat-value">{{ number_format($totalFlowers) }}</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6">
            <div class="card stat-card">
                <div class="card-body">
                    <p class="stat-label">Total Stok</p>
                    <p class="stat-value">{{ number_format($totalStock) }}</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6">
            <div class="card stat-card">
                <div class="card-body">
                    <p class="stat-label">Harga Rata-rata</p>
                    <p class="stat-value">Rp {{ number_format($avgPrice, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6">
            <div class="card stat-card">
                <div class="card-body">
                    <p class="stat-label">Stok Menipis (<= 10)</p>
                    <p class="stat-value">{{ number_format($lowStockCount) }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-4">Top 5 Stok Bunga</h5>
                    <div id="stock-overview-chart"></div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-4">Aksi Cepat</h5>
                    <div class="d-grid gap-2">
                        <a href="{{ route('flowers.create') }}" class="btn btn-primary d-flex align-items-center justify-content-center gap-2">
                            <iconify-icon icon="mdi:plus"></iconify-icon>
                            Tambah Bunga
                        </a>
                        <a href="{{ route('flowers.index') }}" class="btn btn-outline-primary d-flex align-items-center justify-content-center gap-2">
                            <iconify-icon icon="mdi:flower"></iconify-icon>
                            Lihat List Bunga
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
                        <h5 class="card-title mb-0">Data Bunga Terbaru</h5>
                        <input type="text" id="flowerSearch" class="form-control w-auto" placeholder="Cari nama/deskripsi...">
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle table-hover" id="latestFlowerTable">
                            <thead>
                                <tr class="table-light">
                                    <th>Nama Bunga</th>
                                    <th>Harga</th>
                                    <th>Stok</th>
                                    <th>Dibuat</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($latestFlowers as $flower)
                                    <tr>
                                        <td>{{ $flower->name }}</td>
                                        <td>Rp {{ number_format($flower->price, 0, ',', '.') }}</td>
                                        <td>
                                            <span class="badge stock-badge {{ $flower->stock <= 10 ? 'low' : 'good' }}">
                                                {{ $flower->stock }}
                                            </span>
                                        </td>
                                        <td>{{ $flower->created_at->format('d M Y') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-3">Belum ada data bunga.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('flowerSearch');
        const tableRows = document.querySelectorAll('#latestFlowerTable tbody tr');

        searchInput?.addEventListener('input', function () {
            const keyword = this.value.toLowerCase().trim();

            tableRows.forEach((row) => {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(keyword) ? '' : 'none';
            });
        });

        const stockNames = @json($topStockFlowers->pluck('name'));
        const stockValues = @json($topStockFlowers->pluck('stock'));

        if (document.querySelector('#stock-overview-chart')) {
            const options = {
                chart: {
                    type: 'bar',
                    height: 320,
                    toolbar: { show: false }
                },
                series: [{
                    name: 'Stok',
                    data: stockValues
                }],
                xaxis: {
                    categories: stockNames
                },
                colors: ['#2952ff'],
                plotOptions: {
                    bar: {
                        borderRadius: 6,
                        columnWidth: '45%'
                    }
                },
                dataLabels: {
                    enabled: false
                }
            };

            new ApexCharts(document.querySelector('#stock-overview-chart'), options).render();
        }
    });
</script>

@endsection