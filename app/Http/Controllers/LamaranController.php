<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lamaran;
use App\Models\Lowongan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LamaranController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->role === 'admin') {
            $lamarans = Lamaran::with(['user', 'lowongan'])->get();
        } else {
            $lamarans = Lamaran::with(['lowongan'])->where('user_id', $user->id)->get();
        }

        return view('lamaran.index', compact('lamarans'));
    }

    public function create(Request $request)
    {
        if (Auth::user()->role !== 'pelamar') {
            abort(403, 'Hanya pelamar yang dapat melamar.');
        }

        $lowongan_id = $request->query('lowongan_id');
        $lowongan = Lowongan::findOrFail($lowongan_id);
        
        return view('lamaran.create', compact('lowongan'));
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'pelamar') {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'lowongan_id' => 'required|exists:lowongans,id',
            'deskripsi_lamaran' => 'required|string',
            'cv_file' => 'required|file|mimes:pdf,doc,docx|max:2048',
        ]);

        $path = $request->file('cv_file')->store('public/cv');

        Lamaran::create([
            'user_id' => Auth::id(),
            'lowongan_id' => $validated['lowongan_id'],
            'deskripsi_lamaran' => $validated['deskripsi_lamaran'],
            'cv_file' => $path,
            'status' => 'pending',
        ]);

        return redirect()->route('lamaran.index')->with('success', 'Lamaran berhasil dikirim!');
    }

    public function destroy($id)
    {
        if (Auth::user()->role !== 'admin') {
             abort(403, 'Unauthorized action.');
        }

        $lamaran = Lamaran::findOrFail($id);
        
        if ($lamaran->cv_file) {
            Storage::delete($lamaran->cv_file);
        }
        
        $lamaran->delete();
        return redirect()->route('lamaran.index')->with('success', 'Lamaran berhasil dihapus');
    }

    public function edit(Lamaran $lamaran)
    {
        if (Auth::user()->id !== $lamaran->user_id) {
            abort(403, 'Unauthorized action.');
        }
        
        return view('lamaran.edit', compact('lamaran'));
    }

    public function update(Request $request, Lamaran $lamaran)
    {
        if (Auth::user()->id !== $lamaran->user_id) {
             abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'deskripsi_lamaran' => 'required|string',
            'cv_file' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        if ($request->hasFile('cv_file')) {
            if ($lamaran->cv_file) {
                Storage::delete($lamaran->cv_file);
            }
            $path = $request->file('cv_file')->store('public/cv');
            $lamaran->cv_file = $path;
        }

        $lamaran->deskripsi_lamaran = $validated['deskripsi_lamaran'];
        $lamaran->save();

        return redirect()->route('lamaran.index')->with('success', 'Lamaran berhasil diperbarui');
    }
    public function show(Lamaran $lamaran)
    {
        if (Auth::user()->role !== 'admin' && Auth::user()->id !== $lamaran->user_id) {
            abort(403, 'Unauthorized action.');
        }

        return view('lamaran.show', compact('lamaran'));
    }
}
