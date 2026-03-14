<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Barang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        @media print {

            nav,
            header,
            .btn,
            .card-header {
                display: none !important;
            }

            body {
                font-size: 12pt;
            }

            .print-area {
                margin-top: 0 !important;
            }

            .card {
                border: none !important;
            }
        }

        /* RESPONSIVE MOBILE TANPA UBAH DESAIN */
        @media (max-width: 576px) {
            h2 {
                font-size: 1.4rem;
            }

            .card-body h5 {
                font-size: 1rem;
            }

            .card-body h3 {
                font-size: 1.2rem;
            }

            .btn {
                width: 100%;
            }

            table {
                font-size: 0.85rem;
            }

            th,
            td {
                white-space: nowrap;
            }
        }
    </style>

</head>

<body>

    @include('shared.header')

    <div class="container mt-5">

        <h2 class="mb-4 text-center text-md-start">Dashboard Barang</h2>

        <div class="mb-3 d-flex justify-content-md-end justify-content-center">
            <button class="btn btn-danger" onclick="window.print()">Cetak Laporan</button>
        </div>

        <div class="print-area">

            {{-- Statistik --}}
            <div class="row mb-4 g-3">
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="card text-white bg-primary">
                        <div class="card-body text-center text-md-start">
                            <h5>Total Barang</h5>
                            <h3>{{ $barangs->count() }}</h3>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-3">
                    <div class="card text-white bg-success">
                        <div class="card-body text-center text-md-start">
                            <h5>Total Stok</h5>
                            <h3>{{ $barangs->sum('stock') }}</h3>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-3">
                    <div class="card text-white bg-warning">
                        <div class="card-body text-center text-md-start">
                            <h5>Barang Keluar Hari Ini</h5>
                            <h3>{{ $barangKeluarToday ?? 0 }}</h3>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-3">
                    <div class="card text-white bg-danger">
                        <div class="card-body text-center text-md-start">
                            <h5>Transaksi Terakhir</h5>
                            <h6>{{ $lastTransaction?->nama ?? '-' }}</h6>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tabel Barang --}}
            <div class="card">
                <div class="card-header text-center text-md-start">
                    <h4>Daftar Barang</h4>
                </div>

                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="text-center">
                            <tr>
                                <th>ID</th>
                                <th>SKU</th>
                                <th>Nama Barang</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Aktivitas Terakhir</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($barangs as $barang)
                                <tr>
                                    <td class="text-center">{{ $barang->id }}</td>
                                    <td>{{ $barang->sku }}</td>
                                    <td>{{ $barang->nama }}</td>
                                    <td>{{ $barang->price }}</td>
                                    <td class="text-center">{{ $barang->stock }}</td>
                                    <td>
                                        @if ($barang->updated_at != $barang->created_at)
                                            Diupdate: {{ $barang->updated_at->diffForHumans() }}
                                        @else
                                            Baru Ditambahkan: {{ $barang->created_at->diffForHumans() }}
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">Tidak ada data barang.</td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

            </div>

        </div>
    </div>
    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>
