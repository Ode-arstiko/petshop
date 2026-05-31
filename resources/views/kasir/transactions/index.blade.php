<title>Petshop | Transactions</title>

<div class="card w-100">
    <div class="card-body p-4">
        <div class="d-flex align-items-center gap-4">
            <h5 class="card-title fw-semibold mb-4">Petshop transactions list</h5>
            
            <button type="button" class="btn btn-light mb-4" data-bs-toggle="modal" data-bs-target="#staticBackdrop"><i class="ti ti-plus"></i> Add Transaction</button>
            
            <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="staticBackdropLabel">Customer lists</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-0">
                            <div style="max-height: 300px; overflow-y: auto;">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 50px;">No</th>
                                            <th>Customer Name</th>
                                            <th style="width: 100px;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($customers as $cus)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $cus->nama_pelanggan }}</td>
                                            <td>
                                                <form action="/kasir/transactions/add/{{ $cus->id }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-primary">Select</button>
                                                </form>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>                        
                        <div class="modal-footer">
                            <form action="/kasir/transactions/add/0" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-light">Non-customer</button>
                            </form>
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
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
                                <a href="/kasir/transactions/invoice/{{ $tra->kode_penjualan }}">
                                    <button type="submit" class="btn btn-sm btn-primary rounded-3">Invoice</button>
                                </a>
                                <form action="/kasir/transactions/delete/{{ $tra->id }}" method="POST">
                                    @csrf
                                    @method('delete')
                                    <button class="btn btn-sm btn-danger rounded-3" onclick="return confirm('Are you sure want to delete this data?')">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>