<!DOCTYPE html>
<html>
<head>
    <title>Laporan Buku</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px;}
        th, td { border: 1px solid #000; padding: 8px; text-align: left;}
        th { background-color: #f2f2f2; }
        h2 { text-align: center; }
    </style>
</head>
<body>
    <h2>Laporan Daftar Buku</h2>
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Penulis</th>
                <th>Penerbit</th>
                <th>Tahun Terbit</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            @foreach($barang as $buku)
                <tr>
                    <td>{{ $buku->kode_barang }}</td>
                    <td>{{ $buku->nama_barang }}</td>
                    <td>{{ $buku->penulis ?? '-' }}</td>
                    <td>{{ $buku->penerbit ?? '-' }}</td>
                    <td>{{ $buku->tahun_terbit ?? '-' }}</td>
                    <td>{{ $buku->stok }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
