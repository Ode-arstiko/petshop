<?php

namespace App\Http\Controllers;

use App\Models\Reservations;
use Carbon\Carbon;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class DokterController extends Controller
{
    public function index() {
        $thisYear = Carbon::now()->format('Y');
        $thisMonth = Carbon::now()->format('m');
        $konten = [
            'content' => 'dokter.dashboard.index',
            'periode' => Carbon::now()->format('Y-m'),
            'total_service_selesai' => Reservations::whereYear('created_at', $thisYear)
                                                        ->whereMonth('created_at', $thisMonth)
                                                        ->where('status', 'completed')
                                                        ->count(),
            'total_service_pending' => Reservations::whereYear('created_at', $thisYear)
                                                        ->whereMonth('created_at', $thisMonth)
                                                        ->where('status', 'pending')
                                                        ->count(),
            'total_service_confirmed' => Reservations::whereYear('created_at', $thisYear)
                                                        ->whereMonth('created_at', $thisMonth)
                                                        ->where('status', 'confirmed')
                                                        ->count(),
        ];

        return view('layouts.wrapper', $konten);
    }

    public function task() {
        $data = [
            'content' => 'dokter.task.index',
            'reservasi' => Reservations::whereNotIn('status', ['canceled', 'completed'])->with('customer', 'service')->orderBy('created_at', 'DESC')->paginate(5)
        ];

        return view('layouts.wrapper', $data);
    }

    public function task_finish($id) {
        $where = Reservations::find($id);
        $data = [
            'status' => 'completed'
        ];
        $where->update($data);
        Alert::success('success', 'Task has been completed');
        return redirect()->back();  
    }
}
