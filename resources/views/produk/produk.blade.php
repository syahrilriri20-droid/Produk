<!DOCTYPE html>
<html>
<head>
    <title>Data Produk</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white text-center">
            <h3>Data Produk</h3>
        </div>

        <div class="card-body">

            <a href="/produk/create" class="btn btn-success mb-3">
                + Tambah Produk
            </a>

            <table class="table table-bordered table-striped text-center">

                <tr>
                    <th>ID</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>

                @foreach($data as $d)

                <tr>
                    <td>{{ $d->id }}</td>
                    <td>{{ $d->nama_produk }}</td>
                    <td>{{ $d->harga }}</td>
                    <td>{{ $d->stok }}</td>
                    <td>{{ $d->deskripsi }}</td>

                    <td>

                        <a href="/produk/edit/{{ $d->id }}"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <a href="/produk/delete/{{ $d->id }}"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin mau hapus data ini?')">
                            Hapus
                        </a>

                    </td>

                </tr>

                @endforeach

            </table>

        </div>

    </div>

</div>

</body>
</html>