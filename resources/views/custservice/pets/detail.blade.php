<style>
    .hoper {
        transition: 0.1s;
        position: relative;
        display: inline-block;
        text-align: center;
    }
    .hoper p {
        transition: 0.1s;
        opacity: 0;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        margin: 0;
        font-size: 30px;
        pointer-events: none;
        color: white;
    }
    .hoper:hover p {
        opacity: 1;
        transition: 0.1s;
    }
    .hoper:hover {
        filter: brightness(0.5);
        transition: 0.1s;
    }
</style>

<title>Petshop | Pet details</title>

<div class="col-sm-6 col-xl-12">
    <div class="card overflow-hidden rounded-2">
        <div class="row g-4">
            <div class="col-md-4">
                <a href="/customer-service/pets/detail-gambar/{{ $pets->id }}" target="_blank" class="hoper">
                    <img src="{{ asset('pictures/pets/' . $pets->gambar) }}" class="card-img-center img-fluid" style="height: 300px; object-fit: cover;" alt="">
                    <p><i class="ti ti-search"></i></p>
                </a>
            </div>
            <div class="col-md-6 card-body">
                <div class="d-flex justify-content-between">
                    <div><p>Pet name : {{ $pets->nama_hewan }}</p></div>
                    <div>
                        <a href="/customer-service/pets/edit/{{ $pets->id }}" class="btn btn-sm btn-light"><i class="ti ti-pencil"></i></a>
                        {{-- <form action="" method="POST" class="mt-2">
                            @csrf
                            @method('delete')
                            <button type="submit" class="btn btn-sm btn-light"><i class="ti ti-trash"></i></button>
                        </form> --}}
                        <a href="/customer-service/pets/delete/{{ $pets->id }}" onclick="return confirm('Are you sure want to delete this data?')" class="btn btn-sm btn-light"><i class="ti ti-trash"></i></a>
                    </div>
                </div>
                <p>Type of animal : {{ $pets->jenis }}</p>
                <p>Animal age : {{ $pets->umur }}</p>
                <p>Status : @if($pets->status == 'tersedia') Available @else Adopted @endif </p>
                <p>Price : @if($pets->harga > 0) Rp{{ number_format($pets->harga, 0, ',', '.') }} @else Free @endif</p>
                <button class="btn btn-sm btn-dark mt-4" data-bs-toggle="modal" data-bs-target="#exampleModal">Click here for more descriptions</button>
                <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Description</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p class="text-wrap">{{ $pets->deskripsi }}</p>
                        </div>
                        <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<hr>
<h3 class="fw-semibold mb-3">Similar Pets</h3>
<div class="row">
    @foreach($other_pets as $oth)
    <div class="col-sm-6 col-xl-3">
        <a href="/customer-service/pets/detail/{{ $oth->id }}" class="">
            <div class="card overflow-hidden rounded-2">
                <img src="{{ asset('pictures/pets/' . $oth->gambar) }}" class="card-img-top img-fluid" style="height: 220px; object-fit: cover;" alt="">
            </div>
        </a>
    </div>
    @endforeach
</div>

<div class="mt-3 d-flex justify-content-center">
    {{ $other_pets->links() }}
</div>