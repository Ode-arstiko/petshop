<title>Petshop | Pets add form</title>

<div class="card">
    <div class="card-body">
      <form action="/customer-service/pets/create" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="text" name="status" id="" value="tersedia" hidden>
        <div class="mb-3">
          <label for="exampleInputName" class="form-label">Pet Name</label>
          <input type="text" name="nama_hewan" class="form-control" id="exampleInputName">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Type of animal</label>
            <input type="text" name="jenis" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Animal age</label>
            <div class="d-flex align-items-center gap-2">
                <input type="number" min="1" name="umur" class="form-control" required>
                <select name="satuan_umur" class="form-control" id="" required>
                    <option value="" disabled selected>Choose..</option>
                    <option value="tahun">Tahun</option>
                    <option value="bulan">Bulan</option>
                </select>
            </div>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Price</label>
            <input type="number" min="0" name="harga" class="form-control">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Descriptions</label>
            <textarea name="deskripsi" class="form-control" id="" cols="30" rows="6"></textarea>
        </div>
        <div class="mb-3">
            <label for="formFile" class="form-label">Picture</label>
            <input class="form-control" type="file" name="gambar" id="formFile" required>
        </div>
        <a href="/customer-service/pets" class="btn btn-danger">Cancel</a>
        <button type="submit" class="btn btn-primary">Submit</button>
      </form>
    </div>
  </div>