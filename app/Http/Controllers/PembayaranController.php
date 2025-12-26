<?php
namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index()
    {
        $items = Pembayaran::latest()->paginate(10);
        return view('backend.v_pembayaran.index', compact('items'));
    }

    public function create()
    {
        return view('backend.v_pembayaran.create');
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'payer_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'method' => 'required|in:cash,transfer,ewallet',
            'status' => 'required|in:unpaid,paid,refunded',
            'payment_date' => 'nullable|date',
            'booking_id' => 'nullable|integer',
        ]);
        Pembayaran::create($data);
        return redirect()->route('backend.user.pembayaran.index')->with('success','Pembayaran berhasil dibuat');
    }

    public function edit(Pembayaran $pembayaran)
    {
        return view('backend.v_pembayaran.edit', compact('pembayaran'));
    }

    public function update(Request $r, Pembayaran $pembayaran)
    {
        $data = $r->validate([
            'payer_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'method' => 'required|in:cash,transfer,ewallet',
            'status' => 'required|in:unpaid,paid,refunded',
            'payment_date' => 'nullable|date',
            'booking_id' => 'nullable|integer',
        ]);
        $pembayaran->update($data);
        return redirect()->route('backend.user.pembayaran.index')->with('success','Pembayaran berhasil diperbarui');
    }

    public function destroy(Pembayaran $pembayaran)
    {
        $pembayaran->delete();
        return redirect()->route('backend.user.pembayaran.index')->with('success','Pembayaran berhasil dihapus');
    }
}
