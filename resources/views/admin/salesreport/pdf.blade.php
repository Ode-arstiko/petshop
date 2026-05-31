<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan</title>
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
    <h2 style="margin-bottom: 40px;">{{ $configurasi->nama_toko }} SALES REPORT PERIODE {{ $periode }}</h2>
    <p>{{ $configurasi->alamat }}, {{ $configurasi->telp }}</p>
    <hr class="mb">
    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Note</th>
                <th>Customer Name</th>
                <th>Date</th>
                <th class="text-right">Total Price</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $tra)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $tra->kode_penjualan }}</td>
                <td>{{ $tra->nama_pelanggan }}</td>
                <td>{{ \Carbon\Carbon::parse($tra->created_at)->format('d-m-Y') }}</td>
                <td class="text-right">Rp{{ number_format($tra->total_harga, 0, ',', '.') }}</td>
            </tr>
                @endforeach
            <tr>
                <td colspan="4">Total Income :</td>
                <td>Rp{{ number_format($total, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>
