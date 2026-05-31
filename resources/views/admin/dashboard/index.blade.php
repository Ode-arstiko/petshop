<title>Petshop | Dashboard</title>
<div class="d-flex flex-column flex-md-row gap-3">
  <!-- Kartu 1 -->
  <div class="card flex-fill border-0" style="min-height: 200px">
    <div class="card-body">
      <div class="d-flex align-items-center mb-3">
        <i class="ti ti-cash text-success fs-3 me-2"></i>
        <h5 class="card-title fw-bold text-primary mb-0">{{ $periode }}</h5>
      </div>
      <p class="mb-2 text-muted">Cashier Income</p>
      <h4 class="fw-semibold mb-3 text-success">Rp{{ number_format($total_pendapatan, 0, ',', '.') }}</h4>
      <p class="mb-0 text-muted">Total Transactions: <strong>{{ $total_transaksi }}</strong></p>
    </div>
  </div>

  <!-- Kartu 2 -->
  <div class="card flex-fill border-0" style="min-height: 200px">
    <div class="card-body">
      <div class="d-flex align-items-center mb-3">
        <i class="ti ti-tools text-warning fs-3 me-2"></i>
        <h5 class="card-title fw-bold text-primary mb-0">{{ $periode }}</h5>
      </div>
      <p class="mb-2 text-muted">Service Income</p>
      <h4 class="fw-semibold mb-3 text-warning">Rp{{ number_format($total_pendapatan_service, 0, ',', '.') }}</h4>
      <p class="mb-0 text-muted">Total Reservations: <strong>{{ $total_reservasi }}</strong></p>
    </div>
  </div>
</div>