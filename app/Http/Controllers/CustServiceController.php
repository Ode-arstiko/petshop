<?php

namespace App\Http\Controllers;

use App\Models\Customers;
use App\Models\Pets;
use App\Models\Reservations;
use App\Models\Services;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
use RealRashid\SweetAlert\Facades\Alert;

class CustServiceController extends Controller
{
    public function index() {
        $konten = [
            'content' => 'custservice.dashboard.index',
            'periode' => Carbon::now()->format('Y-m'),
            'total_pets_tersedia' => Pets::where('status', 'tersedia')->count(),
            'total_pets_teradopsi' => Pets::where('status', 'teradopsi')->count(),
            'total_reservasi' => Reservations::count(),
            'total_reservasi_berhasil' => Reservations::where('status', 'completed')->count(),
            'total_reservasi_batal' => Reservations::where('status', 'canceled')->count(),
            'total_pendapatan_reservasi' => Reservations::where('status', 'completed')->sum('total_harga'),
            'newest_pets' => Pets::where('status', 'tersedia')->orderBy('created_at', 'DESC')->limit(4)->get()
        ];

        return view('layouts.wrapper', $konten);
    }

    public function pets() {
        $konten = [
            'content' => 'custservice.pets.index',
            'pets' => Pets::orderBy('created_at', 'DESC')->paginate(12)
        ];

        return view('layouts.wrapper', $konten);
    }

    public function pets_add() {
        $konten = [
            'content' => 'custservice.pets.add'
        ];

        return view('layouts.wrapper', $konten);
    }

    public function pets_create(Request $request) {
        if(is_null($request->input('nama_hewan'))) {
            $nama_hewan = 'Unknown';
        } else {
            $nama_hewan = $request->input('nama_hewan');
        }

        if(is_null($request->input('harga'))) {
            $harga = 0;
        } else {
            $harga = $request->input('harga');
        }

        if($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = date('YmdHis') . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('pictures/pets/'), $filename);

            $input = [
                'nama_hewan' => $nama_hewan,
                'jenis' => $request->input('jenis'),
                'umur' => $request->input('umur') . ' ' . $request->input('satuan_umur'),
                'harga' => $harga,
                'status' => $request->input('status'),
                'deskripsi' => $request->input('deskripsi'),
                'gambar' => $filename
            ];
            $data = Pets::create($input);
            $data->save();
        }

        Alert::success('Success', 'Pet added successfully.');
        return redirect('/customer-service/pets');
    }

    public function pets_detail($id) {
        $where = Pets::find($id);
        $jenis = $where->jenis;
        $konten = [
            'content' => 'custservice.pets.detail',
            'pets' => $where,
            'other_pets' => Pets::where('jenis', 'like', '%' . $jenis . '%')->where('status', 'tersedia')->where('id', '!=', $id)->paginate(8)
        ];

        return view('layouts.wrapper', $konten);
    }

    public function pets_delete($id) {
        $where = Pets::find($id);
        $gambarlama = public_path('pictures/pets/' . $where->gambar);
        unlink($gambarlama);
        $where->delete();
        Alert::success('Success', 'The pat has been successfully deleted.');
        return redirect('/customer-service/pets');
    }

    public function pets_edit($id) {
        $data = Pets::find($id);
        $umur = substr($data->umur, 0, 5);
        $satuan_umur = substr($data->umur, -2);
        $konten = [
            'content' => 'custservice.pets.edit',
            'pets' => $data,
            'umur' => intval($umur),
            'satuan_umur' => $satuan_umur
        ];

        return view('layouts.wrapper', $konten);
    }

    public function pets_update(Request $request, $id) {
        $where = Pets::find($id);
        if(is_null($request->input('nama_hewan'))) {
            $nama_hewan = 'Unknown';
        } else {
            $nama_hewan = $request->input('nama_hewan');
        }

        if(is_null($request->input('harga'))) {
            $harga = 0;
        } else {
            $harga = $request->input('harga');
        }

        if($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = date('YmdHis') . '.' . $file->getClientOriginalExtension();
            $gambarlama = public_path('pictures/pets/' . $where->gambar);
            unlink($gambarlama);
            $file->move(public_path('pictures/pets/'), $filename);

            $input = [
                'nama_hewan' => $nama_hewan,
                'jenis' => $request->input('jenis'),
                'umur' => $request->input('umur') . ' ' . $request->input('satuan_umur'),
                'harga' => $harga,
                'status' => $request->input('status'),
                'deskripsi' => $request->input('deskripsi'),
                'gambar' => $filename
            ];

            $where->update($input);
            
        } else {
            $input = [
                'nama_hewan' => $nama_hewan,
                'jenis' => $request->input('jenis'),
                'umur' => $request->input('umur') . ' ' . $request->input('satuan_umur'),
                'harga' => $harga,
                'status' => $request->input('status'),
                'deskripsi' => $request->input('deskripsi'),
            ];

            $where->update($input);
        }

        Alert::success('Success', 'The pet has been successfully updated.');
        return redirect('/customer-service/pets/detail/' . $where->id);
    }

    public function pets_img_detail($id) {
        $pets = Pets::find($id);
        $konten = [
            'gambar' => $pets->gambar
        ];

        return view('custservice.pets.img-detail', $konten);
    }

    public function customers() {
        $konten = [
            'content' => 'custservice.customers.index',
            'customers' => Customers::all()
        ];

        return view('layouts.wrapper', $konten);
    }

    public function customers_add() {
        $konten = [
            'content' => 'custservice.customers.add'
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
        return redirect('/customer-service/customers');
    }

    public function customers_edit($id) {
        $konten = [
            'content' => 'custservice.customers.edit',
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
        return redirect('/customer-service/customers');
    }

    public function customers_delete($id) {
        $where = Customers::find($id);
        $where->delete();
        Alert::success('success', 'The customer has been successfully deleted.');
        return redirect()->back();
    }

    public function reservations() {
        $data = [
            'content' => 'custservice.reservations.index',
            'reservasi' => Reservations::with('customer', 'service')->orderBy('created_at', 'DESC')->get(),
            'customers' => Customers::all()
        ];

        return view('layouts.wrapper', $data);
    }

    public function reservations_select(Request $request, $id) {
        $data = [
            'content' => 'custservice.reservations.add',
            'customer' => Customers::find($id),
            'services' => Services::all()
        ];

        return view('layouts.wrapper', $data);
    }

    public function reservations_create(Request $request) {
        $data = [
            'id_pelanggan' => $request->id_pelanggan,
            'id_layanan' => $request->id_layanan,
            'jadwal_reservasi' => $request->jadwal_reservasi,
            'status' => 'pending',
            'total_harga' => Services::where('id', $request->id_layanan)->value('harga')
        ];

        Reservations::create($data);
        Alert::success('success', 'Reservation successful');
        return redirect('/customer-service/reservations');
    }

    public function reservations_edit($id) {
        $data = [
            'content' => 'custservice.reservations.edit',
            'reservasi' => Reservations::with('customer', 'service')->find($id),
            'services' => Services::all()
        ];

        return view('layouts.wrapper', $data);
    }

    public function reservations_update(Request $request, $id) {
        $where = Reservations::find($id);
        $data = [
            'id_layanan' => $request->id_layanan,
            'jadwal_reservasi' => $request->jadwal_reservasi,
            'status' => $request->status,
            'total_harga' => Services::where('id', $request->id_layanan)->value('harga')
        ];

        $where->update($data);
        Alert::success('success', 'Reservations has successfully been updated');
        return redirect('/customer-service/reservations');
    }

    public function reservations_cancelReser($id) {
        $where = Reservations::find($id);
        $data = [
            'status' => 'canceled'
        ];
        $where->update($data);
        Alert::error('Reservation cancelled');
        return redirect('/customer-service/reservations');
    }
}
