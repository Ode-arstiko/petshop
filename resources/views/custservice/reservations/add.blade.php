<title>Petshop | Add reservation</title>

<div class="card">
    <div class="card-body">
      <form action="/customer-service/reservations/create" method="POST">
        @csrf
        <div class="mb-3">
          <label for="exampleInputName" class="form-label">Customer</label>
          <input type="text" class="form-control" id="exampleInputName" value="{{ $customer->nama_pelanggan }}" disabled>
          <input type="text" name="id_pelanggan" class="form-control" id="exampleInputName" value="{{ $customer->id }}" hidden>
        </div>
        <div class="mb-3">
          <label for="" class="form-label">Services</label>
          <select name="id_layanan" id="" class="form-control">
            <option value="" disabled selected>Select service...</option>
            @foreach($services as $ser)
            <option value="{{ $ser->id }}">
                {{ $ser->nama_layanan }} | {{ $ser->durasi }} | Rp{{ number_format($ser->harga, 0, ',', '.') }}
            </option>
            @endforeach
          </select>
        </div>
        <div class="mb-3">
            <label for="exampleInputName" class="form-label">Schedule</label>
            <input type="datetime-local" name="jadwal_reservasi" class="form-control" id="exampleInputName" required>
        </div>
        <a href="/customer-service/reservations" class="btn btn-danger">Cancel</a>
        <button type="submit" class="btn btn-primary">Submit</button>
      </form>
    </div>
  </div>