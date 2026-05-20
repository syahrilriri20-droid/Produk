<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-warning text-dark text-center">
            <h3>Edit Buku</h3>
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

            <form action="/books/update/{{ $data->id }}" method="POST">

                @csrf

                <div class="mb-3">
                    <label>Nama Buku</label>

                    <input type="text"
                           name="title"
                           class="form-control"
                           value="{{ $data->title }}">
                </div>

                <div class="mb-3">
                    <label>publish_year</label>

                    <input type="number"
                           name="publish_year"
                           class="form-control"
                           value="{{ $data->publish_year }}">
                </div>

                <div class="mb-3">
                    <label>author</label>

                    <input type="number"
                           name="author"
                           class="form-control"
                           value="{{ $data->author }}">
                </div>

                <div class="mb-3">
                    <label>Deskripsi</label>

                    <textarea name="deskripsi"
                              class="form-control">{{ $data->deskripsi }}</textarea>
                </div>

                <button type="submit"
                        class="btn btn-warning">
                    Update
                </button>

                <a href="/books"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>