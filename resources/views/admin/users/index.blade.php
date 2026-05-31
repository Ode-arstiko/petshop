<title>Petshop | Users management</title>

<div class="card w-100">
    <div class="card-body p-4">
        <div class="d-flex align-items-center gap-4">
            <h5 class="card-title fw-semibold mb-4">Petshop users list</h5>
            <a href="/admin/users/add">
                <button type="button" class="btn btn-light mb-4"><i class="ti ti-plus"></i> Add User</button>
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
                <h6 class="fw-semibold mb-0">Email</h6>
              </th>
              <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Role</h6>
              </th>
              <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Actions</h6>
              </th>
            </tr>
          </thead>
          <tbody>
            @foreach ($user as $usr)
            <tr>
              <td class="border-bottom-0">
                <h6 class="fw-semibold mb-0">{{ $loop->iteration }}</h6>
              </td>
              <td class="border-bottom-0">
                  <h6 class="fw-semibold mb-1">{{ $usr->name }}</h6>                       
              </td>
              <td class="border-bottom-0">
                <p class="mb-0 fw-normal">{{ $usr->email }}</p>
              </td>
              <td class="border-bottom-0">
                <div class="d-flex align-items-center gap-2">
                    @if ($usr->role == 'admin')
                    <span class="badge bg-secondary rounded-3 fw-semibold">{{ $usr->role }}</span>
                    @endif
                    @if ($usr->role == 'kasir')
                    <span class="badge bg-warning rounded-3 fw-semibold">{{ $usr->role }}</span>
                    @endif
                    @if ($usr->role == 'dokter')
                    <span class="badge bg-success rounded-3 fw-semibold">{{ $usr->role }}</span>
                    @endif
                    @if ($usr->role == 'customer_service')
                    <span class="badge bg-dark rounded-3 fw-semibold">Customer service</span>
                    @endif
                </div>
              </td>
              <td class="border-bottom-0">
                <div class="d-flex align-items-center gap-2">
                    <a href="/admin/users/edit/{{ $usr->id }}">
                        <button class="btn btn-sm btn-primary rounded-3">
                                Edit
                        </button>
                    </a>
                    <form action="/admin/users/delete/{{ $usr->id }}" method="POST">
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