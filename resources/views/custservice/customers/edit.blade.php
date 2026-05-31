<title>Petshop | Customer edit form</title>

<div class="card">
    <div class="card-body">
      <form action="/customer-service/customers/update/{{ $customers->id }}" method="POST">
        @csrf
        @method('put')
        <div class="mb-3">
          <label for="exampleInputName" class="form-label">Name</label>
          <input type="text" name="nama_pelanggan" class="form-control" id="exampleInputName" value="{{ $customers->nama_pelanggan }}" required>
        </div>
        <div class="mb-3">
          <label for="exampleInputEmail1" class="form-label">Email Address</label>
          <input type="email" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" value="{{ $customers->email }}" required>
          <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
        </div>
        <div class="mb-3">
            <label for="exampleInputName" class="form-label">Phone</label>
            <input type="number" name="telepon" class="form-control" id="exampleInputName" value="{{ $customers->telepon }}" required>
          </div>
        <div class="mb-3">
            <label for="exampleInputName" class="form-label">Address</label>
            <input type="text" name="alamat" class="form-control" id="exampleInputName" value="{{ $customers->alamat }}" required>
          </div>
        <a href="/customer-service/customers" class="btn btn-danger">Cancle</a>
        <button type="submit" class="btn btn-primary">Submit</button>
      </form>
    </div>
  </div>