<title>Petshop | Reservations</title>

<div class="card w-100">
    <div class="card-body p-4">
        <div class="d-flex align-items-center gap-4">
            <h5 class="card-title fw-semibold mb-4">Petshop reservations list</h5>
            <a href="/admin/service-report/printPDF/{{ $periode }}" class="btn btn-light mb-4">Print PDF</a>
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
                @if($res->status == 'completed') <p class="mb-0 fw-normal">Rp{{ number_format($res->total_harga, 0, ',', '.') }}</p>
                @else <p class="mb-0 fw-bold text-danger">Rp{{ number_format($res->total_harga, 0, ',', '.') }}</p>
                @endif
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
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>