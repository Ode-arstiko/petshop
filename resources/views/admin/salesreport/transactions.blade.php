<title>Petshop | Transactions</title>

<div class="card w-100">
    <div class="card-body p-4">
        <div class="d-flex align-items-center gap-4">
            <h5 class="card-title fw-semibold mb-4">Petshop transactions list</h5>
            <a href="/admin/sales-report/printPDF/{{ $periode }}" class="btn btn-light mb-4">Print PDF</a>
        </div>
        <div class="table-responsive">
            <table class="table text-nowrap mb-0 align-middle">
                <thead class="text-dark fs-4">
                    <tr>
                        <th class="border-bottom-0">
                            <h6 class="fw-semibold mb-0">No</h6>
                        </th>
                        <th class="border-bottom-0">
                            <h6 class="fw-semibold mb-0">Note</h6>
                        </th>
                        <th class="border-bottom-0">
                            <h6 class="fw-semibold mb-0">Customer name</h6>
                        </th>
                        <th class="border-bottom-0">
                            <h6 class="fw-semibold mb-0">Date</h6>
                        </th>
                        <th class="border-bottom-0">
                            <h6 class="fw-semibold mb-0">Total price</h6>
                        </th>
                        <th class="border-bottom-0">
                            <h6 class="fw-semibold mb-0">Actions</h6>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transactions as $tra)
                    <tr>
                        <td class="border-bottom-0">
                            <h6 class="fw-semibold mb-0">{{ $loop->iteration }}</h6>
                        </td>
                        <td class="border-bottom-0">
                            <h6 class="fw-semibold mb-1">#{{ $tra->kode_penjualan }}</h6>                       
                        </td>
                        <td class="border-bottom-0">
                            <p class="mb-0 fw-normal">{{ $tra->nama_pelanggan }}</p>
                        </td>
                        <td class="border-bottom-0">
                            <p class="mb-0 fw-normal">{{ substr($tra->created_at, 0, 10) }}</p>
                        </td>
                        <td class="border-bottom-0">
                            <p class="mb-0 fw-normal">Rp{{ number_format($tra->total_harga, 0, ',', '.') }}</p>
                        </td>
                        <td class="border-bottom-0">
                            <div class="d-flex align-items-center gap-2">
                                <a href="/admin/sales-report/details/invoice/{{ $tra->kode_penjualan }}">
                                    <button type="submit" class="btn btn-sm btn-primary rounded-3">Invoice</button>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>