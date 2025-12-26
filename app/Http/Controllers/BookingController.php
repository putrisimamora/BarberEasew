<?php
namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $items = Booking::latest()->paginate(10);
        return view('backend.v_booking.index', compact('items'));
    }

    public function create()
    {
        return view('backend.v_booking.create');
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'customer_name' => 'required|string|max:255',
            'service_name' => 'required|string|max:255',
            'booking_date' => 'required|date',
            'status' => 'required|in:pending,confirmed,completed,cancelled',
            'notes' => 'nullable|string',
        ]);
        Booking::create($data);
        return redirect()->route('backend.user.booking.index')->with('success','Booking berhasil dibuat');
    }

    public function edit(Booking $booking)
    {
        return view('backend.v_booking.edit', compact('booking'));
    }

    public function update(Request $r, Booking $booking)
    {
        $data = $r->validate([
            'customer_name' => 'required|string|max:255',
            'service_name' => 'required|string|max:255',
            'booking_date' => 'required|date',
            'status' => 'required|in:pending,confirmed,completed,cancelled',
            'notes' => 'nullable|string',
        ]);
        $booking->update($data);
        return redirect()->route('backend.user.booking.index')->with('success','Booking berhasil diperbarui');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();
        return redirect()->route('backend.user.booking.index')->with('success','Booking berhasil dihapus');
    }
}
