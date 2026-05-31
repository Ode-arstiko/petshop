<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Layanan</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .mb {
            margin-bottom: 20px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .table th,
        .table td {
            border: 1px solid #dee2e6;
            padding: 8px;
            vertical-align: top;
            text-align: left;
        }
        .table thead {
            background-color: #f8f9fa;
        }
        .table th {
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
    </style>
</head>
<body>
    <h2 style="margin-bottom: 40px;">{{ $configurasi->nama_toko }} RESERVATION REPORT PERIODE {{ $periode }}</h2>
    <p>{{ $configurasi->alamat }}, {{ $configurasi->telp }}</p>
    <hr class="mb">
    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Customer</th>
                <th>Service</th>
                <th>Schedule</th>
                <th>Status</th>
                <th class="text-right">Total Price</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reservations as $res)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $res->customer->nama_pelanggan }}</td>
                <td>{{ $res->service->nama_layanan }}</td>
                <td>{{ substr($res->jadwal_reservasi, 0, 10) . ' ~ ' . substr($res->jadwal_reservasi, 11, 5) }}</td>
                <td class="text-right">{{ $res->status }}</td>
                <td>Rp{{ number_format($res->total_harga, 0, ',', '.') }}</td>
            </tr>
                @endforeach
            <tr>
                <td colspan="5">Total Income :</td>
                <td>Rp{{ number_format($total, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>