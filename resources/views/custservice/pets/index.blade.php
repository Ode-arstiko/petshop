<title>Petshop | Pets management</title>

<div class="d-flex gap-5 align-items-center mb-4">
    <div>
      <a href="/customer-service/pets/add" class="btn btn-light">
        <i class="ti ti-plus me-2"></i> Add pets
      </a>
    </div>
  
    <div class="input-group" style="width: 300px;">
        <input type="search" class="form-control" placeholder="Search by animal type..." id="searchJenis">
        <span class="input-group-text bg-primary" style="color: white;">
          <i class="ti ti-search"></i>
        </span>
    </div>
  </div>

<div class="row">
    @foreach($pets as $pet)
    @if($pet->status == 'teradopsi')
    <style>
        .status{{ $pet->id }}::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6); /* Lapisan merah transparan */
            mix-blend-mode: multiply;
            pointer-events: none;
        }
        </style>
@endif
<div class="col-lg-3 col-md-4 col-sm-12" data-jenis="{{ strtolower($pet->jenis) }}">
    <a href="/customer-service/pets/detail/{{ $pet->id }}" class="">
        <div class="card overflow-hidden rounded-2 status{{ $pet->id }}">
            <img src="{{ asset('pictures/pets/' . $pet->gambar) }}" class="card-img-top img-fluid" style="height: 220px; object-fit: cover;" alt="">
            @if($pet->status == 'teradopsi')
            <div class="card-img-overlay d-flex justify-content-center align-items-center">
                <h5 class="" style="color: white;">Teradopsi</h5>
            </div>
            @endif
        </div>
    </a>
</div>
@endforeach
</div>

<div class="mt-3 d-flex justify-content-center">
    {{ $pets->links() }}
</div>

<script>
    const searchInput = document.getElementById('searchJenis');
    const petCards = document.querySelectorAll('.row > .col-lg-3.col-md-4.col-sm-12');
  
    searchInput.addEventListener('input', function() {
      const query = this.value.toLowerCase();
  
      petCards.forEach(card => {
        const jenis = card.dataset.jenis || '';
        const match = jenis.includes(query);
  
        card.style.display = match ? '' : 'none';
      });
    });
</script>  
  