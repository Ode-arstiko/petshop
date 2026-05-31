<title>Petshop | Edit form</title>
<div class="card">
    <div class="card-body">
      <form action="/admin/users/update/{{ $user->id }}" method="POST">
        @csrf
        @method('put')
        <div class="mb-3">
          <label for="exampleInputName" class="form-label">Name</label>
          <input type="text" name="name" class="form-control" id="exampleInputName" value="{{ $user->name }}" required>
        </div>
        <div class="mb-3">
          <label for="exampleInputEmail1" class="form-label">Email Address</label>
          <input type="email" name="email" class="form-control" @error('email') style="background-color: rgb(255, 238, 238); border: rgb(255, 180, 180) solid;" @enderror id="exampleInputEmail1" aria-describedby="emailHelp" value="{{ $user->email }}" required>
          @error('email') <div id="emailHelp" class="form-text" style="color: red;">The email has already been taken.</div> @enderror
        </div>
        <div class="mb-3">
          <label for="exampleInputRole" class="form-label">Role</label>
          <select name="role" id="exampleInputRole" class="form-select" required>
            <option value="admin" @if($user->role == 'admin') selected @endif>Admin</option>
            <option value="kasir" @if($user->role == 'kasir') selected @endif>Kasir</option>
            <option value="dokter" @if($user->role == 'dokter') selected @endif>Dokter</option>
            <option value="customer_service" @if($user->role == 'customer_service') selected @endif>Customer service</option>
          </select>
        </div>
        <a href="/admin/users" class="btn btn-danger">Cancle</a>
        <button type="submit" class="btn btn-primary">Update</button>
      </form>
    </div>
  </div>