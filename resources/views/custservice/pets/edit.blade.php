<title>Petshop | Pets edit form</title>

<div class="card">
    <div class="card-body">
      <form action="/customer-service/pets/update/{{ $pets->id }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('put')
        <div class="mb-3">
          <label for="exampleInputName" class="form-label">Pet Name</label>
          <input type="text" name="nama_hewan" class="form-control" value="{{ $pets->nama_hewan }}" id="exampleInputName">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Type of animal</label>
            <input type="text" name="jenis" class="form-control" value="{{ $pets->jenis }}" required>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Animal age</label>
            <div class="d-flex align-items-center gap-2">
                <input type="number" min="1" name="umur" class="form-control" value="{{ $umur }}" required>
                <select name="satuan_umur" class="form-control" id="" required>
                    <option value="" disabled selected>Choose..</option>
                    <option value="tahun" @if($satuan_umur == 'un') selected @endif>Tahun</option>
                    <option value="bulan" @if($satuan_umur == 'an') selected @endif>Bulan</option>
                </select>
            </div>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Price</label>
            <input type="number" min="0" name="harga" class="form-control" value="{{ $pets->harga }}">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Status</label>
            <select name="status" id="" class="form-control">
                <option value="tersedia" @if($pets->status == 'tersedia') selected @endif>Tersedia</option>
                <option value="teradopsi" @if($pets->status == 'teradopsi') selected @endif>Teradopsi</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Descriptions</label>
            <textarea name="deskripsi" class="form-control" id="" cols="30" rows="6" required>{{ $pets->deskripsi }}</textarea>
        </div>
        <div class="mb-3">
            <label for="formFile" class="form-label">Picture</label>
            <input class="form-control" type="file" name="gambar" id="formFile">
        </div>
        <a href="/customer-service/pets/detail/{{ $pets->id }}" class="btn btn-danger">Cancel</a>
        <button type="submit" class="btn btn-primary">Submit</button>
      </form>
    </div>
  </div>