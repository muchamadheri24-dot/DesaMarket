<?php

namespace App\Http\Controllers;

use App\Models\Umkm;
use Illuminate\Http\Request;

class UmkmController extends Controller
{
    public function index()
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('login');
        }

        $umkms = Umkm::latest()->get();

        return view('admin.umkm.index', compact('umkms'));
    }

    public function store(Request $request)
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'nama_usaha' => 'required|string|max:150',
            'nama_pemilik' => 'required|string|max:100',
            'alamat' => 'required|string',
            'no_whatsapp' => 'required|string|max:20',
            'deskripsi_usaha' => 'nullable|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        $validated['tanggal_pendaftaran'] = now()->toDateString();
        $validated['status_verifikasi'] = 'menunggu';

        Umkm::create($validated);

        return redirect()->route('admin.umkm.index')
            ->with('success', 'Data UMKM berhasil ditambahkan dan menunggu verifikasi.');
    }

    public function update(Request $request, $id)
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('login');
        }

        $umkm = Umkm::findOrFail($id);

        $validated = $request->validate([
            'nama_usaha' => 'required|string|max:150',
            'nama_pemilik' => 'required|string|max:100',
            'alamat' => 'required|string',
            'no_whatsapp' => 'required|string|max:20',
            'deskripsi_usaha' => 'nullable|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'status_verifikasi' => 'required|in:menunggu,terverifikasi,ditolak',
        ]);

        $umkm->update($validated);

        return redirect()->route('admin.umkm.index')
            ->with('success', 'Data UMKM berhasil diperbarui.');
    }

    public function destroy($id)
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('login');
        }

        $umkm = Umkm::findOrFail($id);

        if ($umkm->produk()->exists()) {
            return back()->with(
                'error',
                'UMKM tidak dapat dihapus karena masih memiliki produk.'
            );
        }

        $umkm->delete();

        return redirect()->route('admin.umkm.index')
            ->with('success', 'Data UMKM berhasil dihapus.');
    }
}
