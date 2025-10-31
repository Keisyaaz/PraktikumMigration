<!DOCTYPE html>
<html>
<head>
    <title>Data Pesanan</title>
</head>
<body>
    <h1>Daftar Pesanan</h1>
    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>ID Pelanggan</th>
            <th>Tanggal</th>
            <th>Status</th>
        </tr>
        @foreach ($pesanans as $pesanan)
        <tr>
            <td>{{ $pesanan->id }}</td>
            <td>{{ $pesanan->pelanggan_id }}</td>
            <td>{{ $pesanan->tanggal_pesanan }}</td>
            <td>{{ $pesanan->status }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>
