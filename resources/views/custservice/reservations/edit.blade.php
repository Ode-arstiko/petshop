<title>Petshop | Reservation edit form</title>

<div class="card">
    <div class="card-body">
      <form action="/customer-service/reservations/update/{{ $reservasi->id }}" method="POST">
        @csrf
        @method('put')
        <div class="mb-3">
          <label for="exampleInputName" class="form-label">Customer</label>
          <input type="text" class="form-control" id="exampleInputName" value="{{ $reservasi->customer->nama_pelanggan }}" disabled>
        </div>
        <div class="mb-3">
          <label for="" class="form-label">Services</label>
          <select name="id_layanan" id="" class="form-control">
            <option value="" disabled selected>Select service...</option>
            @foreach($services as $ser)
            <option value="{{ $ser->id }}" @if($reservasi->id_layanan == $ser->id) selected @endif>
                {{ $ser->nama_layanan }} | {{ $ser->durasi }} | Rp{{ number_format($ser->harga, 0, ',', '.') }}
            </option>
            @endforeach
          </select>
        </div>
        <div class="mb-3">
            <label for="exampleInputName" class="form-label">Schedule</label>
            <input type="datetime-local" name="jadwal_reservasi" class="form-control" id="exampleInputName" value="{{ $reservasi->jadwal_reservasi }}" required>
        </div>
        <div class="mb-3">
            <label for="exampleInputName" class="form-label">Status</label> <br>
            <label for="exampleInputName" class="me-3"><input type="radio" name="status" value="pending" id="" @if($reservasi->status == "pending") checked @endif> Pending</label>
            <label for="exampleInputName" class=""><input type="radio" name="status" value="confirmed" id="" @if($reservasi->status == "confirmed") checked @endif> Confirmed</label>
        </div>
        <a href="/customer-service/reservations" class="btn btn-danger">Cancel</a>
        <a href="/customer-service/reservation/cancelReser/{{ $reservasi->id }}" class="btn btn-danger">Cancel reservation</a>
        <button type="submit" class="btn btn-primary">Submit</button>
      </form>
    </div>
  </div>