<?php

namespace App\Http\Controllers;

use App\Models\Configurations;
use App\Models\Customers;
use App\Models\Reservations;
use App\Models\Sales_reports;
use App\Models\Service_reports;
use App\Models\Services;
use App\Models\Transaction_details;
use App\Models\Transactions;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class AdminController extends Controller
{
    //users controllers
    public function index() {
        $thisYear = Carbon::now()->format('Y');
        $thisMonth = Carbon::now()->format('m');
        $data = [
            'content' => 'admin.dashboard.index',
            'periode' => Carbon::now()->format('Y-m'),
            'total_pendapatan' =>  Transactions::whereYear('created_at', $thisYear)
                                            ->whereMonth('created_at', $thisMonth)
                                            ->sum('total_harga'),
            'total_transaksi' => Transactions::whereYear('created_at', $thisYear)
                                            ->whereMonth('created_at', $thisMonth)
                                            ->count(),
            'total_pendapatan_service' => Reservations::whereYear('created_at', $thisYear)
                                                        ->whereMonth('created_at', $thisMonth)
                                                        ->whereNotIn('status', ['pending', 'canceled'])
                                                        ->sum('total_harga'),
            'total_reservasi' => Reservations::whereYear('created_at', $thisYear)
                                            ->whereMonth('created_at', $thisMonth)
                                            ->count(),
        ];

        return view('layouts.wrapper', $data);
    }

    public function users() {
        $konten = [
            'content' => 'admin.users.index',
            'user' => User::orderBy('name', 'ASC')->get()
        ];

        return view('layouts.wrapper', $konten);
    }

    public function add() {
        $konten = [
            'content' => 'admin.users.add'
        ];

        return view('layouts.wrapper', $konten);
    }

    public function create(Request $request) {
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'role' => 'required',
            'password' => 'required'
        ]);

        User::create($data);
        Alert::success('Success', 'User added successfully.');
        return redirect()->route('admin.users');
    }

    public function edit($id) {
        $data = [
            'content' => 'admin.users.edit',
            'user' => User::find($id)
        ];

        return view('layouts.wrapper', $data);
    }

    public function update(Request $request, $id) {
        $user = User::find($id);
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required',
        ]);
        $user->update($data);
        Alert::success('Success', 'The user has successfully updated.');
        return redirect()->route('admin.users');
    }

    public function delete($id) {
        $data = User::find($id);
        $data->delete();
        Alert::success('Success', 'User has been successfully deleted.');
        return redirect()->back();
    }

    //services controllers
    public function services() {
        $konten = [
            'content' => 'admin.services.index',
            'services' => Services::all()
        ];

        return view('layouts.wrapper', $konten);
    }

    public function services_add() {
        $konten = [
            'content' => 'admin.services.add'
        ];

        return view('layouts.wrapper', $konten);
    }

    public function services_create(Request $request) {
        if(is_null($request->input('day'))) {
            $day = '00d';
        } else {
            if($request->input('day') < 10) {
                $day = '0' . $request->input('day') . 'd';
            } else {
                $day = $request->input('day') . 'd';
            }
        }

        if(is_null($request->input('hour'))) {
            $hour = '00h';
        } else {
            if($request->input('hour') < 10) {
                $hour = '0' . $request->input('hour') . 'h';
            } else {
                $hour = $request->input('hour') . 'h';
            }
        }

        if(is_null($request->input('minute'))) {
            $minute = '00m';
        } else {
            if($request->input('minute') < 10) {
                $minute = '0' . $request->input('minute') . 'm';
            } else {
                $minute = $request->input('minute') . 'm';
            }
        }
        $data = [
            'nama_layanan' => $request->input('nama_layanan'),
            'deskripsi' => $request->input('deskripsi'),
            'harga' => $request->input('harga'),
            'durasi' => $day . ' ' . $hour . ' ' . $minute
        ];

        Services::create($data);
        Alert::success('Success', 'New service added successfully.');
        return redirect('/admin/services');
    }

    public function services_delete($id) {
        $where = Services::find($id);
        $where->delete();
        Alert::success('Success', 'Service has been successfully deleted.');
        return redirect()->back();
    }

    public function services_edit($id) {
        $data = Services::find($id);
        $day = substr($data->durasi, 0, 2);
        $hour = substr($data->durasi, 4, 2);
        $minute = substr($data->durasi, 8, 2);
        $konten = [
            'content' => 'admin.services.edit',
            'services' => $data,
            'day' => intval($day),
            'hour' => intval($hour),
            'minute' => intval($minute),
        ];

        return view('layouts.wrapper', $konten);
    }

    public function services_update(Request $request, $id) {
        $where = Services::find($id);
        if(is_null($request->input('day'))) {
            $day = '00d';
        } else {
            if($request->input('day') < 10) {
                $day = '0' . $request->input('day') . 'd';
            } else {
                $day = $request->input('day') . 'd';
            }
        }

        if(is_null($request->input('hour'))) {
            $hour = '00h';
        } else {
            if($request->input('hour') < 10) {
                $hour = '0' . $request->input('hour') . 'h';
            } else {
                $hour = $request->input('hour') . 'h';
            }
        }

        if(is_null($request->input('minute'))) {
            $minute = '00m';
        } else {
            if($request->input('minute') < 10) {
                $minute = '0' . $request->input('minute') . 'm';
            } else {
                $minute = $request->input('minute') . 'm';
            }
        }
        $data = [
            'nama_layanan' => $request->input('nama_layanan'),
            'deskripsi' => $request->input('deskripsi'),
            'harga' => $request->input('harga'),
            'durasi' => $day . ' ' . $hour . ' ' . $minute
        ];

        $where->update($data);
        Alert::success('Success', 'The service has successfully updated.');
        return redirect('/admin/services');
    }

    public function config_update(Request $request) {
        $where = Configurations::find(1);
        $where->update($request->all());
        Alert::success('success', 'Configuration has successfully updated');
        return redirect()->back();
    }

    public function salesreport() {
        $data = [
            'content' => 'admin.salesreport.index',
            'sales_report' => Sales_reports::orderBy('created_at', 'DESC')->get()
        ];

        return view('layouts.wrapper', $data);
    }

    public function salesreport_create(Request $request) {
        $data = [
            'periode' => $request->periode,
            'total_pendapatan' => Transactions::whereYear('created_at', substr($request->periode, 0, 4))
                                                ->whereMonth('created_at', substr($request->periode, 5, 2))
                                                ->sum('total_harga'),
            'jumlah_transaksi' => Transactions::whereYear('created_at', substr($request->periode, 0, 4))
                                                ->whereMonth('created_at', substr($request->periode, 5, 2))
                                                ->count()
        ];
        Sales_reports::create($data);
        Alert::success('success', 'Report added successfully');
        return redirect()->back();
    }

    public function salesreport_details($periode) {
        $data = [
            'content' => 'admin.salesreport.transactions',
            'periode' => $periode,
            'transactions' => Transactions::whereYear('created_at', substr($periode, 0, 4))
                                            ->whereMonth('created_at', substr($periode, 5, 2))
                                            ->get()
        ];

        return view('layouts.wrapper', $data);
    }

    public function salesreport_invoice($note) {
        $data = [
            'content' => 'admin.salesreport.invoice',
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

    public function salesreport_delete($id) {
        $where = Sales_reports::find($id);
        $where->delete();
        Alert::success('success', 'Report has been successfully deleted');
        return redirect()->back();
    }

    public function print_pdf($periode) {
        $data = [
            'periode' => $periode,
            'transactions' => Transactions::whereYear('created_at', substr($periode, 0, 4))
                                            ->whereMonth('created_at', substr($periode, 5, 2))
                                            ->get(),
            'configurasi' => Configurations::first(),
            'total' => Transactions::whereYear('created_at', substr($periode, 0, 4))
                                    ->whereMonth('created_at', substr($periode, 5, 2))
                                    ->sum(DB::raw('total_harga'))
        ];

        $pdf = Pdf::loadView('admin.salesreport.pdf', $data);

        return $pdf->stream('laporan-penjualan-' . $periode . '.pdf');
    }

    public function servicereport() {
        $data = [
            'content' => 'admin.servicereport.index',
            'service_report' => Service_reports::orderBy('created_at', 'DESC')->get()
        ];

        return view('layouts.wrapper', $data);
    }

    public function servicereport_create(Request $request) {
        $data = [
            'periode' => $request->periode,
            'total_pendapatan' => Reservations::whereYear('created_at', substr($request->periode, 0, 4))
                                                ->whereMonth('created_at', substr($request->periode, 5, 2))
                                                ->whereNotIn('status', ['pending', 'canceled'])
                                                ->sum('total_harga'),
            'jumlah_reservasi' => Reservations::whereYear('created_at', substr($request->periode, 0, 4))
                                                ->whereMonth('created_at', substr($request->periode, 5, 2))
                                                ->count()
        ];
        Service_reports::create($data);
        Alert::success('success', 'Report added successfully');
        return redirect()->back();
    }

    public function servicereport_details($periode) {
        $data = [
            'content' => 'admin.servicereport.reservations',
            'reservasi' => Reservations::with('customer', 'service')
                                        ->whereYear('created_at', substr($periode, 0, 4))
                                        ->whereMonth('created_at', substr($periode, 5, 2))
                                        ->get(),
            'customers' => Customers::all(),
            'periode' => $periode
        ];

        return view('layouts.wrapper', $data);
    }

    public function servicereport_delete($id) {
        $where = Service_reports::find($id);
        $where->delete();
        Alert::success('success', 'Report has been successfully deleted');
        return redirect()->back();
    }

    public function print_pdf_ser($periode) {
        $data = [
            'periode' => $periode,
            'reservations' => Reservations::with('customer', 'service')
                                            ->whereYear('created_at', substr($periode, 0, 4))
                                            ->whereMonth('created_at', substr($periode, 5, 2))
                                            ->get(),
            'configurasi' => Configurations::first(),
            'total' => Reservations::whereYear('created_at', substr($periode, 0, 4))
                                    ->whereMonth('created_at', substr($periode, 5, 2))
                                    ->sum(DB::raw('total_harga'))
        ];

        $pdf = Pdf::loadView('admin.servicereport.pdf', $data);

        return $pdf->stream('laporan-reservasi-' . $periode . '.pdf');
    }
}
