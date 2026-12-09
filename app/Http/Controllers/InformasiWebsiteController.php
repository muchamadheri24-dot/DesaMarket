<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InformasiWebsite;

class InformasiWebsiteController extends Controller
{
    public function index()
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('login');
        }

        $informasi = InformasiWebsite::first();

        return view('admin.informasi.index', compact('informasi'));
    }

    public function update(Request $request)
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'nama_website' => 'required|string|max:100',
            'deskripsi_website' => 'nullable|string',
            'whatsapp_admin' => 'nullable|string|max:20',
        ]);

        $informasi = InformasiWebsite::first();

        if ($informasi) {
            $informasi->update($validated);
        } else {
            InformasiWebsite::create($validated);
        }

        return redirect()
            ->route('admin.informasi.index')
            ->with('success', 'Informasi website berhasil diperbarui.');
    }
}
