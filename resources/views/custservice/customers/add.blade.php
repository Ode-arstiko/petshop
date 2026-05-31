<title>Petshop | Customer add form</title>

<div class="card">
    <div class="card-body">
      <form action="/customer-service/customers/create" method="POST">
        @csrf
        <div class="mb-3">
          <label for="exampleInputName" class="form-label">Name</label>
          <input type="text" name="nama_pelanggan" class="form-control" id="exampleInputName" required>
        </div>
        <div class="mb-3">
          <label for="exampleInputEmail1" class="form-label">Email Address</label>
          <input type="email" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" required>
          <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
        </div>
        <div class="mb-3">
            <label for="exampleInputName" class="form-label">Phone</label>
            <input type="number" name="telepon" class="form-control" id="exampleInputName" required>
          </div>
        <div class="mb-3">
            <label for="exampleInputName" class="form-label">Address</label>
            <input type="text" name="alamat" class="form-control" id="exampleInputName" required>
          </div>
        <a href="/customer-service/customers" class="btn btn-danger">Cancel</a>
        <button type="submit" class="btn btn-primary">Submit</button>
      </form>
    </div>
  </div>