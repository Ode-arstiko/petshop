<title>Petshop | Services</title>

<div class="card w-100">
    <div class="card-body p-4">
        <div class="d-flex align-items-center gap-4">
            <h5 class="card-title fw-semibold mb-4">Petshop service list</h5>
            <a href="/admin/services/add">
                <button type="button" class="btn btn-light mb-4"><i class="ti ti-plus"></i> Add Service</button>
            </a>
        </div>
      <div class="table-responsive">
        <table class="table text-nowrap mb-0 align-middle">
          <thead class="text-dark fs-4">
            <tr>
              <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">No</h6>
              </th>
              <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Name</h6>
              </th>
              <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Price</h6>
              </th>
              <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Duration</h6>
              </th>
              <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Description</h6>
              </th>
              <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Actions</h6>
              </th>
            </tr>
          </thead>
          <tbody>
            @foreach ($services as $srv)
            <tr>
              <td class="border-bottom-0">
                <h6 class="fw-semibold mb-0">{{ $loop->iteration }}</h6>
              </td>
              <td class="border-bottom-0">
                  <h6 class="fw-semibold mb-1">{{ $srv->nama_layanan }}</h6>                       
              </td>
              <td class="border-bottom-0">
                <p class="mb-0 fw-normal">Rp{{ number_format($srv->harga, 0, ',', '.') }}</p>
              </td>
              <td class="border-bottom-0">
                <p class="mb-0 fw-normal">{{ $srv->durasi }}</p>
              </td>
              <td class="border-bottom-0">
                <!-- Button trigger modal -->
                <button type="button" class="btn btn-sm btn-dark" data-bs-toggle="modal" data-bs-target="#exampleModal{{ $srv->id }}">
                    See description
                </button>
                
                <!-- Modal -->
                <div class="modal fade" id="exampleModal{{ $srv->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Description</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p class="text-wrap">{{ $srv->deskripsi }}</p>
                        </div>
                        <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                    </div>
                </div>
              </td>
              <td class="border-bottom-0">
                <div class="d-flex align-items-center gap-2">
                    <a href="/admin/services/edit/{{ $srv->id }}">
                        <button class="btn btn-sm btn-primary rounded-3">
                                Edit
                        </button>
                    </a>
                    <form action="/admin/services/delete/{{ $srv->id }}" method="POST">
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