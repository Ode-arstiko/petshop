<title>Petshop | Details</title>
<h3>Product details</h3><br>
<div class="card mb-3" style="max-width: 1000px;">
    <div class="row g-0">
      <div class="col-md-4">
        <img src="{{ asset('pictures/products/' . $produk->gambar) }}" style="height: 350px; object-fit: cover;" class="img-fluid rounded-start" alt="...">
      </div>
      <div class="col-md-8">
        <div class="card-body">
          <h5 class="card-title mb-4">{{ $produk->nama_produk }}</h5>
          <p class="card-text">Product code : {{ $produk->kode_produk }}</p>
          <p class="card-text">Price : Rp{{ number_format($produk->harga, 0, ',', '.') }}</p>
          <p class="card-text">Stocks : {{ $produk->stok }}</p>
          <p class="card-text">Categorie : {{ $produk->kategori }}</p>
          {{-- <p class="card-text"><small class="text-body-secondary">{{ $produk->deskripsi }}</small></p> --}}
          <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable">
              <div class="modal-content">
                  <div class="modal-header">
                  <h1 class="modal-title fs-5" id="exampleModalLabel">Description</h1>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                      <p class="text-wrap">{{ $produk->deskripsi }}</p>
                  </div>
                  <div class="modal-footer">
                  <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Close</button>
                  </div>
              </div>
              </div>
          </div>
          <div class="d-flex align-items-center gap-2">
            <button class="btn btn-sm btn-dark" data-bs-toggle="modal" data-bs-target="#exampleModal">See the descriptions </button>
              <a href="/kasir/products/edit/{{ $produk->id }}" class="btn btn-sm btn-primary"><i class="ti ti-pencil"></i> Edit</a>
              <form action="/kasir/products/delete/{{ $produk->id }}" method="POST">
                @csrf
                @method('delete')
                <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure want to delete this data?')"><i class="ti ti-trash"></i> Delete</button>
                </form>
          </div>
        </div>
      </div>
    </div>
  </div>