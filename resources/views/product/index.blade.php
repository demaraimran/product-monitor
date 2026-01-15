<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daftar Produk (Data Barang)</title>
    </head>
<body>
    <h1>Daftar Produk</h1>
    <a href="{{ route('product.create') }}" style="padding: 5px 10px; background-color: green; color: white; text-decoration: none; border-radius: 4px;">+ Tambah Produk Baru</a>
    <hr>

    @if ($message = Session::get('success'))
        <div style="padding: 10px; background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; margin-bottom: 15px;">
            {{ $message }}
        </div>
    @endif

    <table border="1" style="width: 100%; border-collapse: collapse; margin-top: 20px;">
        <thead>
            <tr>
                <th style="padding: 8px;">No</th>
                <th style="padding: 8px;">Nama Produk</th>
                <th style="padding: 8px;">Stok</th>
                <th style="padding: 8px;">Harga Satuan</th>
                <th style="padding: 8px;">Deskripsi</th>
                <th style="padding: 8px;" width="180px">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
            <tr>
                <td style="padding: 8px;">{{ $loop->iteration }}</td>
                <td style="padding: 8px;">{{ $product->nama_produk }}</td>
                <td style="padding: 8px;">{{ $product->stok }}</td>
                <td style="padding: 8px;">Rp {{ number_format($product->harga_satuan, 0, ',', '.') }}</td>
                <td style="padding: 8px;">{{ $product->deskripsi_produk }}</td>
                <td style="padding: 8px;">
                    <a href="{{ route('product.edit', $product->id) }}" style="color: blue; margin-right: 10px;">Edit</a>
                    
                    <form action="{{ route('product.destroy', $product->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Yakin ingin menghapus {{ $product->nama_produk }}?')" style="color: red; background: none; border: none; cursor: pointer;">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>