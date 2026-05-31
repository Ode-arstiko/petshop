<?php

namespace App\Http\Controllers;

use App\Models\Configurations;
use App\Models\Customers;
use App\Models\Products;
use App\Models\Temporarys;
use App\Models\Transaction_details;
use App\Models\Transactions;
use Carbon\Carbon;
use GuzzleHttp\Handler\Proxy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class KasirController extends Controller
{
    public function index() {
        $thisYear = Carbon::now()->format('Y');
        $thisMonth = Carbon::now()->format('m');
        $data = [
            'content' => 'kasir.dashboard.index',
            'periode' => Carbon::now()->format('Y-m'),
            'total_pendapatan' =>  Transactions::whereYear('created_at', $thisYear)
                                            ->whereMonth('created_at', $thisMonth)
                                            ->sum('total_harga'),
            'total_transaksi' => Transactions::whereYear('created_at', $thisYear)
                                            ->whereMonth('created_at', $thisMonth)
                                            ->count(),
            'total_customer' => Customers::all()->count()
        ];

        return view('layouts.wrapper', $data);
    }

    public function products() {
        $konten = [
            'content' => 'kasir.products.index',
            'produk' => Products::paginate(9)
        ];

        return view('layouts.wrapper', $konten);
    }

    public function add() {
        $konten = [
            'content' => 'kasir.products.add'
        ];

        return view('layouts.wrapper', $konten);
    }

    public function create(Request $request) {
        $request->validate([
            'nama_produk' => 'required|unique:products',
            'kode_produk' => 'required|unique:products'
        ]);
        $data = Products::create($request->all());
        if($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $fileName = date('YmdHis') . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('pictures/products/'), $fileName);

            $data->gambar = $fileName;
            $data->save();
        }

        Alert::success('success', 'Product added successfully.');
        return redirect('/kasir/products');
    }

    public function detail($id) {
        $data = Products::find($id);
        $konten = [
            'content' => 'kasir.products.detail',
            'produk' => $data
        ];

        return view('layouts.wrapper', $konten);
    }

    public function delete($id) {
        $data = Products::find($id);
        $gambarlama = public_path('pictures/products/' . $data->gambar);
        unlink($gambarlama);
        $data->delete();
        Alert::success('success', 'Product has been successfully deleted.');
        return redirect('/kasir/products');
    }

    public function edit($id) {
        $konten = [
            'content' => 'kasir.products.edit',
            'produk' => Products::find($id)
        ];

        return view('layouts.wrapper', $konten);
    }

    public function update(Request $request, $id) {
        $where = Products::find($id);
        $request->validate([
            'nama_produk' => 'required|unique:products,nama_produk,' . $where->id,
            'kode_produk' => 'required|unique:products,kode_produk,' . $where->id
        ]);
        if($request->hasFile('gambar')) {
            $gambarlama = public_path('pictures/products/' . $where->gambar);
            unlink($gambarlama);

            $file = $request->file('gambar');
            $fileName = date('YmdHis') . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('pictures/products/'), $fileName);

            $data = [
                'nama_produk' => $request->input('nama_produk'),
                'kode_produk' => $request->input('kode_produk'),
                'kategori' => $request->input('kategori'),
                'harga' => $request->input('harga'),
                'stok' => $request->input('stok'),
                'deskripsi' => $request->input('deskripsi'),
                'gambar' => $fileName
            ];

            $where->update($data);
            Alert::success('success', 'Product has been successfully updated.');
            return redirect('/kasir/products/detail/' . $id);
        } else {
            $data = [
                'nama_produk' => $request->input('nama_produk'),
                'kode_produk' => $request->input('kode_produk'),
                'kategori' => $request->input('kategori'),
                'harga' => $request->input('harga'),
                'stok' => $request->input('stok'),
                'deskripsi' => $request->input('deskripsi'),
            ];
            $where->update($data);
            Alert::success('success', 'Product has been successfully updated.');
            return redirect('/kasir/products/detail/' . $id);
        }
    }

    public function customers() {
        $konten = [
            'content' => 'kasir.customers.index',
            'customers' => Customers::all()
        ];

        return view('layouts.wrapper', $konten);
    }

    public function customers_add() {
        $konten = [
            'content' => 'kasir.customers.add'
        ];

        return view('layouts.wrapper', $konten);
    }

    public function customers_create(Request $request) {
        $data = $request->validate([
            'nama_pelanggan' => 'required',
            'email' => 'required|email|unique:customers',
            'telepon' => 'required',
            'alamat' => 'required',
        ]);

        Customers::create($data);
        Alert::success('success', 'New customer added successfully.');
        return redirect('/kasir/customers');
    }

    public function customers_edit($id) {
        $konten = [
            'content' => 'kasir.customers.edit',
            'customers' => Customers::find($id)
        ];

        return view('layouts.wrapper', $konten);
    }

    public function customers_update(Request $request, $id) {
        $where = Customers::find($id);
        $data = $request->validate([
            'nama_pelanggan' => 'required',
            'email' => 'required|email|unique:customers,email,' . $where->id,
            'telepon' => 'required',
            'alamat' => 'required'
        ]);
        $where->update($data);
        Alert::success('success', 'The customer has been successfully updated.');
        return redirect('/kasir/customers');
    }

    public function customers_delete($id) {
        $where = Customers::find($id);
        $where->delete();
        Alert::success('success', 'The customer has been successfully deleted.');
        return redirect()->back();
    }

    public function transactions() {
        $konten = [
            'content' => 'kasir.transactions.index',
            'transactions' => Transactions::orderBy('id', 'desc')->get(),
            'customers' => Customers::all()
        ];
        return view('layouts.wrapper', $konten);
    }

    public function transactions_add($id) {
        if ($id == 0) {
            session()->put('isCustomer', 'no');
        } else {
            session()->put('isCustomer', 'yes');
            session()->put('id', $id);
        }
        return redirect('/kasir/transactions/penjualan');
    }

    public function transactions_penjualan(Request $request) {
        if(session('customer') == 'bukan') {
            $data = [
                'content' => 'kasir.transactions.add-transaction',
                'produk' => Products::all(),
                'items' => Temporarys::all(),
                'total_harga' => Temporarys::sum(DB::raw('harga * jumlah')),
                'isCustomer' => session('isCustomer'),
                'nota' => Carbon::now()->format('YmdHis'),
            ];
        } else {
            $data = [
                'content' => 'kasir.transactions.add-transaction',
                'produk' => Products::all(),
                'items' => Temporarys::all(),
                'total_harga' => Temporarys::sum(DB::raw('harga * jumlah')),
                'isCustomer' => session('isCustomer'),
                'nota' => Carbon::now()->format('YmdHis'),
                'customer' => Customers::find(session('id'))
            ];
        }

        return view('layouts.wrapper', $data);
    }

    public function transactions_cancle() {
        DB::table('temporarys')->truncate();
        return redirect('/kasir/transactions');
    }

    public function transactions_cart(Request $request) {
        $id = $request->input('id');
        $produk = Products::find($id);
        $cartItem = Temporarys::where('kode_produk', $produk->kode_produk)->first();

        if ($cartItem) {
            if ($cartItem->jumlah < $produk->stok) {
                $cartItem->increment('jumlah', 1);
            } else {
                Alert::error('Failed', 'Quantity exceeds stock limit!');
            }
        } else {
            if ($produk->stok == 0) {
                Alert::error('Failed', 'The selected product is out of stock');
            } else {
                Temporarys::create([
                    'kode_produk' => $produk->kode_produk,
                    'nama_produk' => $produk->nama_produk,
                    'jumlah' => 1,
                    'harga' => $produk->harga
                ]);
            }
        }
        return redirect()->back();
    }

    public function transactions_delete_items($id) {
        $item = Temporarys::find($id);
        $item->delete();
        return redirect()->back();
    }

    public function transactions_update_amount(Request $request, $id) {
        $item = Temporarys::find($id);
        $produk = Products::where('kode_produk', $item->kode_produk)->first();

        if ($request->input('jumlah') <= 0) {
            Alert::error('Failed', 'The quantity cannot be less than one!');
            return redirect()->back();
        } else {
            if ($request->input('jumlah') > $produk->stok) {
                Alert::error('Failed', 'The selected product is out of stock');
                return redirect()->back();
            } else {
                $data = [
                    'jumlah' => $request->input('jumlah')
                ];
                $item->update($data);
                return redirect()->back();
            }
        }
        return redirect()->back();
    }

    public function transactions_payment(Request $request) {
        $data_transaksi = [
            'kode_penjualan' => $request->input('nota'),
            'nama_pelanggan' => $request->input('nama_pelanggan'),
            'total_harga' => $request->input('sub_total')
        ];
        Transactions::create($data_transaksi);

        $cart = Temporarys::all();

        foreach ($cart as $crt) {
            $data_detail = [
                'kode_penjualan' => $request->input('nota'),
                'id_produk' => Products::where('kode_produk', $crt->kode_produk)->first('id')->id,
                'jumlah' => $crt->jumlah,
                'sub_total' => $crt->harga * $crt->jumlah,
                'dibayar' => $request->input('dibayar'),
                'nama_kasir' => auth()->user()->name
            ];
            Transaction_details::create($data_detail);

            $produk = Products::where('kode_produk', $crt->kode_produk)->first();
            $produk_keluar = [
                'stok' => $produk->stok - $crt->jumlah
            ];
            $produk->update($produk_keluar);
        }

        DB::table('temporarys')->truncate();
        Alert::success('success', 'Transaction successful');
        return redirect('/kasir/transactions/invoice/' . $request->input('nota'));
    }

    public function transactions_delete($id) {
        $transaction = Transactions::find($id);
        $transaction_details = Transaction_details::where('kode_penjualan', $transaction->kode_penjualan);

        $transaction_details->delete();
        $transaction->delete();
        return redirect()->back();
    }

    public function transactions_invoice($note) {
        $data = [
            'content' => 'kasir.transactions.invoice',
            'produk' => Transaction_details::where('kode_penjualan', $note)->with('product')->get(),
            'konfigurasi' => Configurations::first(),
            'nama_kasir' => Transaction_details::where('kode_penjualan', $note)->first('nama_kasir')->nama_kasir,
            'nama_pelanggan' => Transactions::where('kode_penjualan', $note)->first('nama_pelanggan')->nama_pelanggan,
            'tanggal' => Transaction_details::where('kode_penjualan', $note)->first('created_at')->created_at,
            'total' => Transaction_details::where('kode_penjualan', $note)->sum(DB::raw('sub_total')),
            'dibayar' => Transaction_details::where('kode_penjualan', $note)->first('dibayar')->dibayar,
            'note' => $note
        ];

        return view('layouts.wrapper', $data);
    }

    public function transaction_note($note) {
        $data = [
            'produk' => Transaction_details::where('kode_penjualan', $note)->with('product')->get(),
            'konfigurasi' => Configurations::first(),
            'nama_kasir' => Transaction_details::where('kode_penjualan', $note)->first('nama_kasir')->nama_kasir,
            'tanggal' => Transaction_details::where('kode_penjualan', $note)->first('created_at')->created_at,
            'total' => Transaction_details::where('kode_penjualan', $note)->sum(DB::raw('sub_total')),
            'dibayar' => Transaction_details::where('kode_penjualan', $note)->first('dibayar')->dibayar,
            'note' => $note
        ];

        return view('kasir.transactions.note', $data);
    }
}
