<title>Petshop | Reservations</title>

<div class="card w-100">
    <div class="card-body p-4">
        <div class="d-flex align-items-center gap-4">
            <h5 class="card-title fw-semibold mb-4">Petshop reservations list</h5>

            <button type="button" class="btn btn-light mb-4" data-bs-toggle="modal" data-bs-target="#staticBackdrop"><i class="ti ti-plus"></i> Add Reservation</button>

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
                                                <form action="/customer-service/reservations/select/{{ $cus->id }}" method="POST">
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
                            <a href="/customer-service/customers/add" class="btn btn-light">New customer</a>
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
                <h6 class="fw-semibold mb-0">Customer</h6>
              </th>
              <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Service</h6>
              </th>
              <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Schedule</h6>
              </th>
              <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Price</h6>
              </th>
              <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Status</h6>
              </th>
              <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Action</h6>
              </th>
            </tr>
          </thead>
          <tbody>
            @foreach ($reservasi as $res)
            <tr>
              <td class="border-bottom-0">
                <h6 class="fw-semibold mb-0">{{ $loop->iteration }}</h6>
              </td>
              <td class="border-bottom-0">
                  <h6 class="fw-semibold mb-1">{{ $res->customer->nama_pelanggan }}</h6>                       
              </td>
              <td class="border-bottom-0">
                <p class="mb-0 fw-normal">{{ $res->service->nama_layanan }}</p>
              </td>
              <td class="border-bottom-0">
                <p class="mb-0 fw-normal">{{ substr($res->jadwal_reservasi, 0, 10) . ' ~ ' . substr($res->jadwal_reservasi, 11, 5) }}</p>
              </td>
              <td class="border-bottom-0">
                <p class="mb-0 fw-normal">Rp{{ number_format($res->total_harga, 0, ',', '.') }}</p>
              </td>
              <td class="border-bottom-0">
                <div class="d-flex align-items-center gap-2">
                    @if ($res->status == 'pending')
                        <span class="badge bg-warning rounded-3 fw-semibold">{{ $res->status }}</span>
                    @endif
                    @if ($res->status == 'confirmed')
                        <span class="badge rounded-3 fw-semibold" style="background-color: rgb(76, 76, 255);">{{ $res->status }}</span>
                    @endif
                    @if ($res->status == 'completed')
                        <span class="badge bg-success rounded-3 fw-semibold">{{ $res->status }}</span>
                    @endif
                    @if ($res->status == 'canceled')
                        <span class="badge rounded-3 fw-semibold" style="background-color: red;">{{ $res->status }}</span>
                    @endif
                </div>
              </td>
              <td class="border-bottom-0">
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-sm btn-primary rounded-3" @if($res->status == "completed") disabled @endif>
                      <a href="/customer-service/reservations/edit/{{ $res->id }}" style="color: white;">
                        Edit
                      </a>
                    </button>
                    <form action="" method="POST">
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