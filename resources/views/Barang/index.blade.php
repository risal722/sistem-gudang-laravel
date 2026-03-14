<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Barang</title>

    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">

    <style>
        body {
            background: #f5f7fb;
            font-family: 'Segoe UI', sans-serif;
        }

        .card {
            border: none;
            border-radius: 18px;
            box-shadow: 0px 8px 25px rgba(0, 0, 0, 0.08);
        }

        .card-header {
            background: linear-gradient(135deg, #0d6efd, #4c9bff);
            color: white;
            border-radius: 18px 18px 0 0;
            padding: 18px;
        }

        .btn-primary {
            border-radius: 12px;
            font-weight: 600;
        }

        .table th {
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
        }

        .table-responsive {
            border-radius: 14px;
            overflow-x: auto;
        }

        /* tombol aksi tetap aman */
        .aksi-btn {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            justify-content: center;
        }

        @media (max-width: 576px) {
            .card-header h4 {
                font-size: 1.1rem;
            }

            .btn {
                font-size: 0.85rem;
                padding: 7px 10px;
            }

            .table td,
            .table th {
                font-size: 0.85rem;
                padding: 8px;
            }

            /* di mobile tombol dibuat turun ke bawah biar ga ketiban */
            .aksi-btn {
                flex-direction: column;
                align-items: stretch;
            }

            .aksi-btn a,
            .aksi-btn button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    @include('shared.header')

    <div class="container mt-4 mb-5">

        <div class="card">

            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h4 class="mb-0 fw-bold"> Daftar Barang Masuk</h4>

                <a href="{{ route('barangs.create') }}" class="btn btn-light text-primary fw-semibold">
                    + Tambah Barang
                </a>
            </div>

            <div class="card-body">

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>Sukses!</strong> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Gagal!</strong> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-striped table-bordered align-middle mb-0">

                        <thead class="table-dark text-center">
                            <tr>
                                <th style="min-width: 60px;">ID</th>
                                <th style="min-width: 130px;">SKU</th>
                                <th style="min-width: 200px;">Nama Barang</th>
                                <th style="min-width: 120px;">Harga</th>
                                <th style="min-width: 100px;">Stok</th>
                                <th style="min-width: 160px;">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($barangs as $barang)
                                <tr>
                                    <td class="text-center fw-semibold">{{ $barang->id }}</td>
                                    <td>{{ $barang->sku }}</td>
                                    <td class="fw-semibold">{{ $barang->nama }}</td>
                                    <td>Rp {{ number_format($barang->price, 0, ',', '.') }}</td>
                                    <td class="text-center">{{ $barang->stock }}</td>

                                    <td>
                                        <div class="aksi-btn">

                                            <!-- EDIT -->
                                            <a href="{{ route('barang.edit', $barang->id) }}"
                                                class="btn btn-sm btn-warning fw-semibold">
                                                Edit
                                            </a>

                                            <!-- HAPUS -->
                                            <form action="{{ route('barang.destroy', $barang->id) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger fw-semibold">
                                                    Hapus
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        Tidak ada data barang.
                                    </td>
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
