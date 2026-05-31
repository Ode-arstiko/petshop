<script src="https://cdn.jsdelivr.net/npm/qz-tray@2.2.1/qz-tray.js"></script>
<title>Petshop | Note</title>

<style>
    .content {
        display: flex;
        justify-content: center;
    }
    .main {
        padding: 15px;
    }
    .space-between {
        display: flex;
        justify-content: space-between;
    }
    .text-center {
        text-align: center;
    }
    .pos-right {
        display: flex;
        justify-content: end;
    }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    
    </style>

<div class="content">
    <div class="main">
        ================================================== <br>
        <div class="text-center">
            {{ $konfigurasi->nama_toko }}. <br>
            <span style="display: inline-block; max-width: 300px; word-wrap: break-word; white-space: normal;">
                {{ $konfigurasi->alamat }}.
            </span> <br>
            Telp. {{ $konfigurasi->telp }}
        </div>
        ================================================== <br>
        <div class="space-between">
            <p>No. Nota : #{{ $note }}</p>
            <p>{{ substr($tanggal, 0, 10) }} / {{ $nama_kasir }}</p>
        </div>
        ================================================== <br>
        <table>
            <thead>
                <tr>
                    <th></th>
                    <th></th>
                    <th></th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($produk as $prd)
                <tr>
                    <td>{{ $prd->product->nama_produk }}</td>
                    <td>{{ $prd->jumlah }}</td>
                    <td style="text-align: right;">{{ number_format($prd->product->harga, 0, ',', ',') }}</td>
                    <td style="text-align: right;">{{ number_format($total, 0, ',', ',') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="pos-right">
            ------------------------------------------------ <br>
        </div>
        <table>
            <tr>
                <th></th>
                <th colspan="2"></th>
            </tr>
            <tr>
                <td style="width: 200px;"></td>
                <td style="width: 100px;">Total : </td>
                <td style="text-align: right;">{{ number_format($total, 0, ',', ',') }}</td>
            </tr>
            <tr>
                <td style="width: 200px;"></td>
                <td style="width: 100px;">Tunai : </td>
                <td style="text-align: right;">{{ number_format($dibayar, 0, ',', ',') }}</td>
            </tr>
            <tr>
                <td style="width: 200px;"></td>
                <td style="width: 100px;">Kembali : </td>
                <td style="text-align: right;">{{ number_format($dibayar - $total, 0, ',', ',') }}</td>
            </tr>
        </table> <br>
        ================================================== <br>
        <div class="text-center">
            == TERIMA KASIH ==
        </div>
    </div>
</div>

<script>
    window.onload = function() {
        window.print();
    };
</script>