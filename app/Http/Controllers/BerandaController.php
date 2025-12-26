<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Pelanggan;
use App\Models\Layanan;
use App\Models\Booking;
use App\Models\Pembayaran;

class BerandaController extends Controller
{
    public function index()
    {
        $days = 7;
        $labels = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $labels[] = Carbon::now()->subDays($i)->format('Y-m-d');
        }
        $pelangganData = [];
        $layananData = [];
        $bookingData = [];
        $pembayaranData = [];
        foreach ($labels as $d) {
            $pelangganData[] = Pelanggan::whereDate('created_at', $d)->count();
            $layananData[] = Layanan::whereDate('created_at', $d)->count();
            $bookingData[] = Booking::whereDate('created_at', $d)->count();
            $pembayaranData[] = Pembayaran::whereDate('created_at', $d)->count();
        }
        $chart = [
            'labels' => $labels,
            'pelanggan' => $pelangganData,
            'layanan' => $layananData,
            'booking' => $bookingData,
            'pembayaran' => $pembayaranData,
        ];
        return view('backend.v_beranda.index', compact('chart'));
    }
}
