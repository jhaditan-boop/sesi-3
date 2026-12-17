<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5" style="max-width: 600px;">
    <div class="card shadow-sm">
        <div class="card-header bg-warning">
            <h4 class="mb-0">Edit Menu</h4>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('menus.update', $menu->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Menu</label>
                    <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama', $menu->nama) }}" required>
                </div>

                <div class="mb-3">
                    <label for="kategori" class="form-label">Kategori</label>
                    <select name="kategori" id="kategori" class="form-select" required>
                        <option value="Makanan" {{ old('kategori', $menu->kategori) == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                        <option value="Minuman" {{ old('kategori', $menu->kategori) == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                        <option value="Snack" {{ old('kategori', $menu->kategori) == 'Snack' ? 'selected' : '' }}>Snack</option>
                        <option value="Dessert" {{ old('kategori', $menu->kategori) == 'Dessert' ? 'selected' : '' }}>Dessert</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="harga" class="form-label">Harga (Rp)</label>
                    <input type="number" name="harga" id="harga" class="form-control" value="{{ old('harga', $menu->harga) }}" min="0" required>
                </div>

                <div class="mb-3">
                    <label for="tersedia" class="form-label">Status Ketersediaan</label>
                    <select name="tersedia" id="tersedia" class="form-select" required>
                        <option value="1" {{ old('tersedia', $menu->tersedia) == 1 ? 'selected' : '' }}>Tersedia</option>
                        <option value="0" {{ old('tersedia', $menu->tersedia) == 0 ? 'selected' : '' }}>Habis</option>
                    </select>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('menus.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-warning">Update Menu</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
