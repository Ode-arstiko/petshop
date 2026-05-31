<title>Petshop | Edit form</title>

<div class="card">
    <div class="card-body">
      <form action="/kasir/products/update/{{ $produk->id }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('put')
        <div class="mb-3">
          <label for="exampleInputName" class="form-label">Products Name</label>
          <input type="text" name="nama_produk" class="form-control" @error('nama_produk') style="background-color: rgb(255, 238, 238); border: rgb(255, 180, 180) solid;" @enderror id="exampleInputName" value="{{ $produk->nama_produk }}" required>
          @error('nama_produk') <div class="form-text" style="color: red;">The product name is already in use</div> @enderror
        </div>
        <div class="mb-3">
          <label for="exampleInputName" class="form-label">Products Code</label>
          <input type="text" name="kode_produk" class="form-control" @error('kode_produk') style="background-color: rgb(255, 238, 238); border: rgb(255, 180, 180) solid;" @enderror id="exampleInputName" value="{{ $produk->kode_produk }}" required>
          @error('kode_produk') <div class="form-text" style="color: red;">The product code already exists</div> @enderror
        </div>
        <div class="mb-3">
          <label for="exampleInputRole" class="form-label">Categorie</label>
          <select name="kategori" id="exampleInputRole" class="form-select" required>
            <option value="" disabled selected>Select Categories</option>
            <option value="pakan" @if($produk->kategori == 'pakan') selected @endif>Pakan</option>
            <option value="aksesoris" @if($produk->kategori == 'aksesoris') selected @endif>Aksesoris</option>
            <option value="obat" @if($produk->kategori == 'obat') selected @endif>Obat</option>
          </select>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Price</label>
            <input type="number" min="1" name="harga" class="form-control" value="{{ $produk->harga }}" required>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Stock</label>
            <input type="number" min="0" name="stok" class="form-control" value="{{ $produk->stok }}" required>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Descriptions</label>
            <textarea class="form-control" name="deskripsi" id="" cols="30" rows="7" required>{{ $produk->deskripsi }}</textarea>
        </div>
        <div class="mb-3">
            <label for="formFile" class="form-label">Picture</label>
            <input class="form-control" type="file" name="gambar" id="formFile">
        </div>
        <a href="/kasir/products/detail/{{ $produk->id }}" class="btn btn-danger">Cancel</a>
        <button type="submit" class="btn btn-primary">Submit</button>
      </form>
    </div>
  </div>