<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lamaran;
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

        return response()->json(['data' => $lamarans]);
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'pelamar') {
            return response()->json(['message' => 'Unauthorized. Only pelamar can apply.'], 403);
        }

        $validated = $request->validate([
            'lowongan_id' => 'required|exists:lowongans,id',
            'deskripsi_lamaran' => 'required|string',
            'cv_file' => 'required|file|mimes:pdf,doc,docx|max:2048',
        ]);

        if ($request->hasFile('cv_file')) {
            $path = $request->file('cv_file')->store('public/cv');
           
        } else {
             return response()->json(['message' => 'CV File required'], 422);
        }

        $lamaran = Lamaran::create([
            'user_id' => Auth::id(),
            'lowongan_id' => $validated['lowongan_id'],
            'deskripsi_lamaran' => $validated['deskripsi_lamaran'],
            'cv_file' => $path,
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Lamaran submitted successfully',
            'data' => $lamaran
        ], 201);
    }
}
