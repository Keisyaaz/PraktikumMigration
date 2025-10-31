<!DOCTYPE html>
<html>
<head>
    <title>Data Detail Pesanan</title>
</head>
<body>
    <h1>Daftar Detail Pesanan</h1>
    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>ID Pesanan</th>
            <th>ID Produk</th>
            <th>Jumlah</th>
            <th>Subtotal</th>
        </tr>
        @foreach ($detailPesanans as $d)
        <tr>
            <td>{{ $d->id }}</td>
            <td>{{ $d->pesanan_id }}</td>
            <td>{{ $d->produk_id }}</td>
            <td>{{ $d->jumlah }}</td>
            <td>{{ $d->subtotal }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>
