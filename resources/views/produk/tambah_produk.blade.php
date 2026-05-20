<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-success text-white text-center">
            <h3>Tambah Produk</h3>
        </div>

        <div class="card-body">

            @if ($errors->any())

            <div class="alert alert-danger">
                <ul>

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>
            </div>

            @endif

            <form action="/produk/store" method="POST">

                @csrf

                <div class="mb-3">
                    <label>Nama Produk</label>

                    <input type="text"
                           name="nama_produk"
                           class="form-control">
                </div>

                <div class="mb-3">
                    <label>Harga</label>

                    <input type="number"
                           name="harga"
                           class="form-control">
                </div>

                <div class="mb-3">
                    <label>Stok</label>

                    <input type="number"
                           name="stok"
                           class="form-control">
                </div>

                <div class="mb-3">
                    <label>Deskripsi</label>

                    <textarea name="deskripsi"
                              class="form-control"></textarea>
                </div>

                <button type="submit"
                        class="btn btn-success">
                    Simpan
                </button>

                <a href="/produk"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>