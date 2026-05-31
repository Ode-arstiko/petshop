<title>Petshop | Task List</title>

@foreach($reservasi as $res)
<div class="card border rounded-3" style="box-shadow: 0 1px 2px rgba(0,0,0,0.08);">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="card-title fw-bold mb-0 text-primary">{{ $res->customer->nama_pelanggan }}</h5>
      <button class="btn btn-success btn-sm rounded-pill px-4" @if($res->status == "pending") disabled @endif>
        <a href="/dokter/task/finish/{{ $res->id }}" style="color: white;">Finished</a>
      </button>
    </div>
    <p class="mb-2"><strong>Service:</strong> {{ $res->service->nama_layanan }}</p>
    <p class="mb-2"><strong>Duration:</strong> {{ $res->service->durasi }}</p>
    <p class="mb-0">
      <strong>Status:</strong>
      @if($res->status == "pending")
        <span class="badge bg-warning rounded-pill py-1 px-3">{{ $res->status }}</span>
      @else
        <span class="badge bg-primary rounded-pill py-1 px-3">{{ $res->status }}</span>
      @endif
    </p>
  </div>
</div>
@endforeach

<div class="mt-3 d-flex justify-content-center">
  {{ $reservasi->links() }}
</div>