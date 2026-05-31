<title>Petshop | Add form</title>

<div class="card">
    <div class="card-body">
      <form action="/admin/users/add/create" method="POST">
        @csrf
        <div class="mb-3">
          <label for="exampleInputName" class="form-label">Name</label>
          <input type="text" value="{{ old('name') }}" name="name" class="form-control" id="exampleInputName" required>
        </div>
        <div class="mb-3">
          <label for="exampleInputEmail1" class="form-label">Email Address</label>
          <input type="email" value="{{ old('email') }}" name="email" class="form-control" @error('email') style="background-color: rgb(255, 238, 238); border: rgb(255, 180, 180) solid;" @enderror id="exampleInputEmail1" aria-describedby="emailHelp" required>
          <div id="emailHelp" class="form-text">We'll never share your email with anyone else. @error('email') <span style="color: red;">The email has already been taken.</span> @enderror</div>
        </div>
        <div class="mb-3">
          <label for="exampleInputRole" class="form-label">Role</label>
          <select name="role" id="exampleInputRole" class="form-select" required>
            <option value="" disabled selected>Select role</option>
            <option value="admin" @if(old('role') == "admin") selected @endif>Admin</option>
            <option value="kasir" @if(old('role') == "kasir") selected @endif>Kasir</option>
            <option value="dokter" @if(old('role') == "dokter") selected @endif>Dokter</option>
            <option value="customer_service" @if(old('role') == "customer_service") selected @endif>Customer service</option>
          </select>
        </div>
        <div class="mb-3">
          <label for="exampleInputPassword1" class="form-label">Password</label>
          <input type="password" value="{{ old('password') }}" name="password" class="form-control" id="exampleInputPassword1" required>
        </div>
        <a href="{{ route('admin.users') }}" class="btn btn-danger">Cancle</a>
        <button type="submit" class="btn btn-primary">Submit</button>
      </form>
    </div>
  </div>