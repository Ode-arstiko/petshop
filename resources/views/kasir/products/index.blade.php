<title>Petshop | Products management</title>

<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <a href="/kasir/products/add" class="btn btn-light">
      <i class="ti ti-plus me-2"></i> Add product
    </a>
  </div>

  <div class="d-flex gap-2" style="min-width: 300px;">
    <div class="input-group" style="width: 300px;">
      <input type="search" class="form-control" placeholder="Search product..." aria-label="Search" name="q1" id="searchBox1" value="{{ request('q1') }}">
      <span class="input-group-text bg-primary" style="color: white;">
        <i class="ti ti-search"></i>
      </span>
    </div>

    <div class="input-group" style="width: 300px;">
      <input type="search" class="form-control" placeholder="Search barcode..." aria-label="Search" name="q2" id="searchBox2" value="{{ request('q2') }}">
      <span class="input-group-text bg-primary" style="color: white;">
        <i class="ti ti-barcode"></i>
      </span>
    </div>
  </div>
</div>

<div class="row">
    @foreach($produk as $prd)
    <div class="col-sm-6 col-xl-4" data-kode-produk="{{ strtolower($prd->kode_produk) }}">
      <div class="card overflow-hidden rounded-2">
        <div class="position-relative">
          <a href="/kasir/products/detail/{{ $prd->id }}"><img src="{{ asset('pictures/products/' . $prd->gambar) }}" style="height: 290px; object-fit: cover;" class="card-img-top rounded-0" alt="..."></a>
        </div>
        <div class="card-body pt-3 p-4">
          <h6 class="fw-semibold fs-4">{{ $prd->nama_produk }}</h6>
          <div class="d-flex align-items-center justify-content-between">
            <h6 class="fw-normal text-muted fs-4">Rp. {{ $prd->harga }}</h6>
          </div>
        </div>
      </div>
    </div>
    @endforeach
</div>

<div class="mt-3 d-flex justify-content-center">
  {{ $produk->links() }}
</div>

<script>
  const searchName = document.getElementById('searchBox1');
  const searchBarcode = document.getElementById('searchBox2');
  const productCards = document.querySelectorAll('.row > .col-sm-6');

  function filterProducts() {
    const nameQuery = searchName.value.toLowerCase();
    const barcodeQuery = searchBarcode.value.toLowerCase();

    productCards.forEach(card => {
      const namaProduk = card.querySelector('h6.fw-semibold').textContent.toLowerCase();

      const kodeProduk = card.getAttribute('data-kode-produk')?.toLowerCase() || '';

      const matchName = namaProduk.includes(nameQuery);
      const matchBarcode = kodeProduk.includes(barcodeQuery);

      if (matchName && matchBarcode) {
        card.style.display = '';
      } else {
        card.style.display = 'none';
      }
    });
  }

  searchName.addEventListener('input', filterProducts);
  searchBarcode.addEventListener('input', filterProducts);
</script>