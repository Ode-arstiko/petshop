<title>Petshop | Invoice</title>

<div class="container">
    <div class="card shadow">
        <div class="card-body">
            <!-- Header -->
            <div class="row">
                <div class="col-6">
                    <h2 class="fw-bold">{{ $konfigurasi->nama_toko }}</h2>
                    <p class="mb-0">{{ $konfigurasi->alamat }}</p>
                    <p class="mb-0">{{ $konfigurasi->telp }}</p>
                </div>
                <div class="col-6 text-end">
                    <h4 class="fw-semibold">Invoice</h4>
                    <p class="mb-0"><strong>Invoice : </strong>#{{ $note }}</p>
                    <p class="mb-0"><strong>Date : </strong>{{ substr($tanggal, 0, 10) }}</p>
                    <p class="mb-0"><strong>Time : </strong>{{ substr($tanggal, 11, 8) }}</p>
                </div>
            </div>

            <hr>

            <!-- Customer Info -->
            <div class="row mb-4">
                <div class="col-3">
                    <h6 class="fw-bold">Customer:</h6>
                    <p class="mb-0">{{ $nama_pelanggan }}</p>
                </div>
                <div class="col-3">
                    <h6 class="fw-bold">Cashier:</h6>
                    <p class="mb-0">{{ $nama_kasir }}</p>
                </div>
            </div>

            <!-- Table Items -->
            <div class="table-responsive mb-4">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Item</th>
                            <th>Qty</th>
                            <th>Price</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($produk as $prd)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $prd->product->nama_produk }}</td>
                                <td>{{ $prd->jumlah }}</td>
                                <td>Rp{{ number_format($prd->product->harga, 0, ',', '.') }}</td>
                                <td>Rp{{ number_format($prd->sub_total, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-end">Total :</th>
                            <th>Rp{{ number_format($total, 0, ',', '.') }}</th>
                        </tr>
                        <tr>
                            <th colspan="4" class="text-end">Paid :</th>
                            <th>Rp{{ number_format($dibayar, 0, ',', '.') }}</th>
                        </tr>
                        <tr>
                            <th colspan="4" class="text-end">Change :</th>
                            <th>Rp{{ number_format($dibayar - $total, 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Print Button -->
            <div class="text-end no-print">
                <a href="/kasir/transactions/note/{{ $note }}" rel="noopener" target="_blank" class="btn btn-primary">Print Note</a>
            </div>
        </div>
    </div>
</div>