<title>Petshop | Services edit form</title>

<div class="card">
    <div class="card-body">
      <form action="/admin/services/edit/{{ $services->id }}" method="POST">
        @csrf
        @method('put')
        <div class="mb-3">
          <label for="exampleInputName" class="form-label">Name</label>
          <input type="text" name="nama_layanan" class="form-control" id="exampleInputName" value="{{ $services->nama_layanan }}" required>
        </div>
        <div class="mb-3">
          <label for="exampleInputEmail1" class="form-label">Price</label>
          <input type="number" min="1" name="harga" class="form-control" id="exampleInputEmail1" value="{{ $services->harga }}" required>
        </div>
        <div class="mb-3">
          <label for="exampleInputPassword1" class="form-label">Duration</label>
          <div class="d-flex align-items-center gap-2">
            <input class="form-control" name="day" type="number" min="0" max="30" value="{{ $day }}" placeholder="Day">
            <input class="form-control" name="hour" type="number" min="0" max="24" value="{{ $hour }}" placeholder="Hour">
            <input class="form-control" name="minute" type="number" min="0" max="60" value="{{ $minute }}" placeholder="Minute">
          </div>
        </div>
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Description</label>
            <textarea class="form-control" name="deskripsi" id="" cols="30" rows="6" required>{{ $services->deskripsi }}</textarea>
          </div>
        <a href="/admin/services" class="btn btn-danger">Cancle</a>
        <button type="submit" class="btn btn-primary">Submit</button>
      </form>
    </div>
  </div>