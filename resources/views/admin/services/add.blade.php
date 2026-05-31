<title>Petshop | Services add form</title>

<div class="card">
    <div class="card-body">
      <form action="/admin/services/create" method="POST">
        @csrf
        <div class="mb-3">
          <label for="exampleInputName" class="form-label">Name</label>
          <input type="text" name="nama_layanan" class="form-control" id="exampleInputName" required>
        </div>
        <div class="mb-3">
          <label for="exampleInputEmail1" class="form-label">Price</label>
          <input type="number" min="1" name="harga" class="form-control" id="exampleInputEmail1" required>
        </div>
        <div class="mb-3">
          <label for="exampleInputPassword1" class="form-label">Duration</label>
          <div class="d-flex align-items-center gap-2">
            <input class="form-control" name="day" type="number" min="0" max="30" placeholder="Day">
            <input class="form-control" name="hour" type="number" min="0" max="24" placeholder="Hour">
            <input class="form-control" name="minute" type="number" min="0" max="60" placeholder="Minute">
          </div>
        </div>
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Description</label>
            <textarea class="form-control" name="deskripsi" id="" cols="30" rows="6" required></textarea>
          </div>
        <a href="/admin/services" class="btn btn-danger">Cancle</a>
        <button type="submit" class="btn btn-primary">Submit</button>
      </form>
    </div>
  </div>