<?php
namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index()
    {
        $items = Pelanggan::latest()->paginate(10);
        return view('backend.v_pelanggan.index', compact('items'));
    }

    public function create()
    {
        return view('backend.v_pelanggan.create');
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'nama' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'hp' => 'nullable|string|max:20',
            'gender' => 'nullable|in:laki-laki,perempuan',
            'alamat' => 'nullable|string|max:255',
            'catatan' => 'nullable|string',
            'status' => 'required|boolean',
        ]);
        Pelanggan::create($data);
        return redirect()->route('backend.pelanggan.index')->with('success','Pelanggan berhasil dibuat');
    }

    public function edit(Pelanggan $pelanggan)
    {
        return view('backend.v_pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $r, Pelanggan $pelanggan)
    {
        $data = $r->validate([
            'nama' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'hp' => 'nullable|string|max:20',
            'gender' => 'nullable|in:laki-laki,perempuan',
            'alamat' => 'nullable|string|max:255',
            'catatan' => 'nullable|string',
            'status' => 'required|boolean',
        ]);
        $pelanggan->update($data);
        return redirect()->route('backend.pelanggan.index')->with('success','Pelanggan berhasil diperbarui');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        $pelanggan->delete();
        return redirect()->route('backend.pelanggan.index')->with('success','Pelanggan berhasil dihapus');
    }
}

