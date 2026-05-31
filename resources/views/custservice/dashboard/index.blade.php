<title>Petshop | Customer service</title>

<div class="d-flex flex-column flex-md-row gap-3">

  <div class="card flex-fill border-0" style="min-height: 200px">
    <div class="card-body">
      <div class="d-flex align-items-center mb-3">
        <i class="ti ti-cash text-success fs-3 me-2"></i>
        <h5 class="card-title fw-bold text-primary mb-0">{{ $periode }}</h5>
      </div>
      <p class="mb-2 text-muted">Total Income</p>
      <h4 class="fw-semibold mb-3 text-success">Rp{{ number_format($total_pendapatan_reservasi, 0, ',', '.') }}</h4>
      <p class="mb-0 text-muted">Total Reservations: <strong>{{ $total_reservasi }}</strong></p>
      <p class="mb-0 text-muted">Total Reservations Completed: <strong class="text-success">{{ $total_reservasi_berhasil }}</strong></p>
      <p class="mb-0 text-muted">Total Reservations Canceled: <strong class="text-danger">{{ $total_reservasi_batal }}</strong></p>
    </div>
  </div>

  <div class="card flex-fill border-0" style="min-height: 200px">
    <div class="card-body">
      <h5 class="card-title fw-bold text-success mb-4">
        <i class="ti ti-paw me-2"></i> Pets Data
      </h5>
  
      <p class="mb-3 fs-5 d-flex align-items-center">
        <i class="ti ti-home-heart text-info me-3 fs-4"></i>
        <span><strong>{{ $total_pets_tersedia }}</strong> pets available</span>
      </p>
  
      <p class="mb-0 fs-5 d-flex align-items-center">
        <i class="ti ti-heart text-danger me-3 fs-4"></i>
        <span><strong>{{ $total_pets_teradopsi }}</strong> adopted pets</span>
      </p>
    </div>
  </div>  

</div>

<h3 class="fw-semibold mb-3">Newest Pets</h3>
<div class="row">
    @foreach($newest_pets as $new)
    <div class="col-sm-6 col-xl-3">
        <a href="/customer-service/pets/detail/{{ $new->id }}" class="">
            <div class="card overflow-hidden rounded-2">
                <img src="{{ asset('pictures/pets/' . $new->gambar) }}" class="card-img-top img-fluid" style="height: 220px; object-fit: cover;" alt="">
            </div>
        </a>
    </div>
    @endforeach
</div>