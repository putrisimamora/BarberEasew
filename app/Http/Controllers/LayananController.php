<?php
namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LayananController extends Controller
{
    public function index()
    {
        $items = Layanan::latest()->paginate(10);
        return view('backend.v_layanan.index', compact('items'));
    }

    public function create()
    {
        return view('backend.v_layanan.create');
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'durasi_menit' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string',
            'status' => 'required|boolean',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        if ($r->hasFile('gambar')) {
            $data['gambar'] = $r->file('gambar')->store('layanan', 'public');
        }
        Layanan::create($data);
        return redirect()->route('backend.layanan.index')->with('success','Layanan berhasil dibuat');
    }

    public function edit(Layanan $layanan)
    {
        return view('backend.v_layanan.edit', compact('layanan'));
    }

    public function update(Request $r, Layanan $layanan)
    {
        // Validasi data
        $data = $r->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'durasi_menit' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string',
            'status' => 'required|boolean',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        if ($r->hasFile('gambar')) {
            if ($layanan->gambar) {
                Storage::disk('public')->delete($layanan->gambar);
            }
            $data['gambar'] = $r->file('gambar')->store('layanan', 'public');
        }
        $layanan->update($data);
        return redirect()->route('backend.layanan.index')->with('success','Layanan berhasil diperbarui');
    }

    public function destroy(Layanan $layanan)
    {
        if ($layanan->gambar) {
            Storage::disk('public')->delete($layanan->gambar);
        }
        $layanan->delete();
        return redirect()->route('backend.layanan.index')->with('success','Layanan berhasil dihapus');
    }
}
