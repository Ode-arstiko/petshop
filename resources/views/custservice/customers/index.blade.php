<title>Petshop | Customers</title>

<div class="card w-100">
    <div class="card-body p-4">
        <div class="d-flex align-items-center gap-4">
            <h5 class="card-title fw-semibold mb-4">Petshop customers list</h5>
            <a href="/customer-service/customers/add">
                <button type="button" class="btn btn-light mb-4"><i class="ti ti-plus"></i> Add Customer</button>
            </a>
        </div>
      <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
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
                <h6 class="fw-semibold mb-0">Email</h6>
              </th>
              <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Phone</h6>
              </th>
              <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Address</h6>
              </th>
              <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Actions</h6>
              </th>
            </tr>
          </thead>
          <tbody>
            @foreach ($customers as $cus)
            <tr>
              <td class="border-bottom-0">
                <h6 class="fw-semibold mb-0">{{ $loop->iteration }}</h6>
              </td>
              <td class="border-bottom-0">
                  <h6 class="fw-semibold mb-1">{{ $cus->nama_pelanggan }}</h6>                       
              </td>
              <td class="border-bottom-0">
                <p class="mb-0 fw-normal">{{ $cus->email }}</p>
              </td>
              <td class="border-bottom-0">
                <p class="mb-0 fw-normal">{{ $cus->telepon }}</p>
              </td>
              <td class="border-bottom-0">
                <p class="mb-0 fw-normal">{{ $cus->alamat }}</p>
              </td>
              <td class="border-bottom-0">
                <div class="d-flex align-items-center gap-2">
                    <a href="/customer-service/customers/edit/{{ $cus->id }}">
                        <button class="btn btn-sm btn-primary rounded-3">
                                Edit
                        </button>
                    </a>
                    <form action="/customer-service/customers/delete/{{ $cus->id }}" method="POST">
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