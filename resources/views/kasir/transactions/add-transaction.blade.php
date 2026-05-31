<title>Petshop | Transaction</title>

<div class="row">
    <div class="col-md-3">
        <div class="card">
            <div class="card-header">
                <div class="card-title"><b>Select Products</b></div>
            </div>
            <div class="card-body">

                <div class="form-group">
                    <div class="form-text">Customer</div>
                    <input name="" class="form-control mt-2" id="" value="@if($isCustomer == "no") Bukan Pelanggan @else {{ $customer->nama_pelanggan }} @endif" disabled>
                </div>

                <div class="form-group">
                    <div class="form-text mt-3">Note</div>
                    <input name="" class="form-control mt-2" id="" value="#{{ $nota }}" disabled>
                </div>

                <div class="form-group">
                    <div class="form-text mt-3">Products</div>
                    <form action="/kasir/transactions/cart" method="POST">
                        @csrf
                        <select name="id" class="form-control mt-2" id="produk" onchange="this.form.submit()">
                          <option value="" selected disabled>Pilih Produk..</option>
                          @foreach ($produk as $prd)
                            <option value="{{ $prd->id }}">{{ $prd->nama_produk }} - ({{ $prd->stok }})</option>
                          @endforeach
                        </select>
                    </form>                                            
                </div>

            </div>
            <div class="card-footer mx-auto">
                <a href="/kasir/transactions/cancle" class="btn btn-danger btn-block">Cancle Payment</a>
            </div>
        </div>
    </div>
    <div class="col-md-9">
        <div class="card">
            <div class="card-body table-responsive p-0" style="height: 324px;">
                <table class="table table-head-fixed" id="produkTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Products</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $itm)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ substr($itm->nama_produk, 0, 20) }}</td>
                            <td>
                                <form action="/kasir/transactions/update_amount/{{ $itm->id }}" id="formJumlah{{ $itm->id }}" method="POST">
                                    @csrf
                                    @method('put')
                                    <input type="number" name="jumlah" value="{{ $itm->jumlah }}" min="1" class="form-control" onblur="document.getElementById('formJumlah{{ $itm->id }}').submit()" style="width: 60px; height: 30px;">
                                </form>
                            </td>
                            <td>Rp{{ number_format($itm->harga, 0, ',', '.') }}</td>
                            <td>Rp{{ number_format($itm->harga * $itm->jumlah, 0, ',', '.') }}</td>
                            <td>
                                <form action="/kasir/transactions/delete_items/{{ $itm->id }}" method="POST">
                                    @csrf
                                    @method('delete')
                                    <button type="submit" class="btn btn-sm"><span style="color: red;"><i class="fas fa-trash mr-2"></i>Hapus</span></button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                <form action="/kasir/transactions/payment" method="POST">
                    @csrf
                    <input type="text" name="nama_pelanggan" value="@if($isCustomer == "no") Bukan Pelanggan @else {{ $customer->nama_pelanggan }} @endif" id="" hidden>
                    <input type="text" name="nota" value="{{ $nota }}" id="" hidden>
                    <div class="form-group mb-2">
                        <input name="sub_total" type="text" class="form-control" id="harga" value="{{ $total_harga }}" hidden>
                        Total harga yang harus dibayar - Rp{{ number_format($total_harga, 0, ',', '.') }}
                    </div>
                    <div class="form-group mb-2">
                        <input class="form-control" type="number" name="dibayar" id="input" placeholder="Jumlah uang diterima" onkeyup="hitung()">
                    </div>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" value="" id="hasil" disabled>
                        <div class="input-group-append">
                        <span class="input-group-text" style="background-color: #007bff; color: white;">Jumlah Kembalian</span>
                        </div>
                    </div>
                    <div class="form-group">
                        <button id="bayar" type="submit" class="btn btn-primary btn-block" disabled>Bayar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Number(document.getElementById('input')) --}}
<script>
    function hitung() {
        let input = document.getElementById('input');
        let harga = document.getElementById('harga');
        let hasil = document.getElementById('hasil');
        let bayar = document.getElementById('bayar');

        let doHitung = Number(input.value) - Number(harga.value);

        if (doHitung < 0) {
            hasil.value = "Jumlah uang anda kurang";
            bayar.disabled = true;
        } else {
            let formatedOutput = new Intl.NumberFormat('id-ID').format(doHitung)
            hasil.value = "Rp. " + formatedOutput;
            bayar.disabled = false;
        }

    }
    
    $(document).ready(function () {
        $('#produk').select2({
            placeholder: 'Pilih Produk..',
            width: '100%',
        });

        $('#produk').on('change', function () {
            this.form.submit();
        });
    });
</script>