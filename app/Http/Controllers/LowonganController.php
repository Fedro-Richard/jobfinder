<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lowongan;
use Illuminate\Support\Facades\Auth;

class LowonganController extends Controller
{
    public function index()
    {
        $lowongans = Lowongan::all();
        return view('lowongan.index', compact('lowongans'));
    }

    public function create()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        return view('lowongan.create');
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'posisi' => 'required|string',
            'perusahaan' => 'required|string',
            'lokasi_kerja' => 'required|string',
            'gaji' => 'nullable|integer',
            'deskripsi' => 'nullable|string'
        ]);

        Lowongan::create($validated);
        return redirect()->route('lowongan.index')->with('success', 'Lowongan berhasil dibuat');
    }

    public function edit($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        $lowongan = Lowongan::findOrFail($id);
        return view('lowongan.edit', compact('lowongan'));
    }

    public function update(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'posisi' => 'required|string',
            'perusahaan' => 'required|string',
            'lokasi_kerja' => 'required|string',
            'gaji' => 'nullable|integer',
            'deskripsi' => 'nullable|string'
        ]);

        $lowongan = Lowongan::findOrFail($id);
        $lowongan->update($validated);
        return redirect()->route('lowongan.index')->with('success', 'Lowongan berhasil diperbarui');
    }

    public function destroy($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        
        $lowongan = Lowongan::findOrFail($id);
        $lowongan->delete();
        return redirect()->route('lowongan.index')->with('success', 'Lowongan berhasil dihapus');
    }
    public function show(Lowongan $lowongan)
    {
        return view('lowongan.show', compact('lowongan'));
    }
}
