<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div id="app">
        <div class="main-content">
            <div class="container">
                <form action="{{ route('barang.store') }}" method="post">
                    @csrf
                    <div class="card mt-5">
                        <div class="card-header">
                            <h3>Tambah Barang</h3>
                        </div>
                        <div class="card-body">
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <div class="alert-title">
                                        <h4>ada kesalahan</h4>
                                    </div>
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            @if (session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif
                            @if (session('error'))
                                <div class="alert alert-danger">
                                    {{ session('error') }}
                                </div>
                            @endif

                            <div class="mb-3">
                                <label for="" class="form-label">SKU</label>
                                <input type="text" name="sku" value="{{ old('sku') }}" class="form-control"
                                    placeholder="Masukkan SKU">
                            </div>
                            <div class="mb-3">
                                <label for="" class="form-label">Nama Barang</label>
                                <input type="text" name="nama" value="{{ old('nama') }}" class="form-control"
                                    placeholder="Masukkan Nama Barang">
                            </div>
                            <div class="mb-3">
                                <label for="" class="form-label">Price</label>
                                <input type="text" name="price" value="{{ old('price') }}" class="form-control"
                                    placeholder="Masukkan Harga Barang">
                            </div>

                            <div class="mb-3">
                                <label for="" class="form-label">Stock</label>
                                <input type="text" name="stock" value="{{ old('stock') }}" class="form-control"
                                    placeholder="Masukkan Jumlah Stock Barang">
                            </div>

                            <div class="card-footer d-flex gap-2">
                                <button type="submit" class="btn btn-primary">Simpan</button>
                                <a href="{{ route('barang.index') }}" class="btn btn-secondary">Kembali</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>
