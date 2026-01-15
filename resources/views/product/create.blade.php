<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk Baru</title>
</head>
<body>
    <h1>Tambah Produk Baru</h1>
    <a href="{{ route('product.index') }}">Kembali ke Daftar</a>
    <hr>

    @if ($errors->any())
        <div style="padding: 10px; background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; margin-bottom: 15px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('product.store') }}" method="POST">
        @csrf

        <label for="nama_produk">Nama Produk:</label><br>
        <input type="text" id="nama_produk" name="nama_produk" value="{{ old('nama_produk') }}" required style="width: 100%; padding: 8px;"><br><br>

        <label for="stok">Stok:</label><br>
        <input type="number" id="stok" name="stok" value="{{ old('stok') }}" required style="width: 100%; padding: 8px;"><br><br>

        <label for="harga_satuan">Harga Satuan:</label><br>
        <input type="number" id="harga_satuan" name="harga_satuan" step="any" value="{{ old('harga_satuan') }}" required style="width: 100%; padding: 8px;"><br><br>

        <label for="deskripsi_produk">Deskripsi:</label><br>
        <textarea id="deskripsi_produk" name="deskripsi_produk" style="width: 100%; padding: 8px;">{{ old('deskripsi_produk') }}</textarea><br><br>

        <button type="submit" style="padding: 10px 15px; background-color: blue; color: white; border: none; cursor: pointer;">Simpan Produk</button>
    </form>
</body>
</html>