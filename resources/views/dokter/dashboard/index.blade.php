<title>Petshop | Dashboard</title>

<div class="card border-0">
  <div class="card-body">
    <h5 class="card-title fw-semibold text-primary mb-3">
      Service Summary - {{ $periode }}
    </h5>
    <p class="mb-0 fs-4">
      <i class="ti ti-alert-triangle text-warning me-2"></i> {{ $total_service_pending }} delayed service
    </p>
    <p class="mb-0 fs-4">
      <i class="ti ti-clock text-primary me-2"></i> {{ $total_service_confirmed }} services confirmed
    </p>
    <p class="mb-0 fs-4">
      <i class="ti ti-check text-success me-2"></i> {{ $total_service_selesai }} services completed
    </p>
  </div>
</div>
