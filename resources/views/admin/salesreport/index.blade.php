<title>Petshop | Sales Report</title>

<div class="card w-100">
    <div class="card-body p-4">
        <div class="d-flex align-items-center gap-4">
            <h5 class="card-title fw-semibold mb-4">Petshop sales report</h5>

            <button type="button" class="btn btn-light mb-4" data-bs-toggle="modal" data-bs-target="#staticBackdrop"><i class="ti ti-plus"></i> Add Report</button>

            <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="staticBackdropLabel">Select period</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="/admin/sales-report/create" method="POST">
                                @csrf
                                <label for="" class="form-label">Period</label>
                                <input type="month" class="form-control" name="periode" id="" required>
                        </div>                        
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-light">Create</button>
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
                <h6 class="fw-semibold mb-0">Period</h6>
              </th>
              <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Total income</h6>
              </th>
              <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Transaction amount</h6>
              </th>
              <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Actions</h6>
              </th>
            </tr>
          </thead>
          <tbody>
            @foreach ($sales_report as $sal)
            <tr>
              <td class="border-bottom-0">
                <h6 class="fw-semibold mb-0">{{ $loop->iteration }}</h6>
              </td>
              <td class="border-bottom-0">
                  <h6 class="fw-semibold mb-1">{{ $sal->periode }}</h6>                       
              </td>
              <td class="border-bottom-0">
                <p class="mb-0 fw-normal">Rp{{ number_format($sal->total_pendapatan, 0, ',', '.') }}</p>
              </td>
              <td class="border-bottom-0">
                <p class="mb-0 fw-normal">{{ $sal->jumlah_transaksi }}</p>
              </td>
              <td class="border-bottom-0">
                <div class="d-flex align-items-center gap-2">
                    <a href="/admin/sales-report/details/{{ $sal->periode }}">
                        <button class="btn btn-sm btn-primary rounded-3">
                                Details
                        </button>
                    </a>
                    <form action="/admin/sales-report/delete/{{ $sal->id }}" method="POST">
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