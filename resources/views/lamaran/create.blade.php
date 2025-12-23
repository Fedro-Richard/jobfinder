@extends('layouts.main')

@section('content')
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow-md border border-gray-100">
        <h2 class="text-2xl font-bold mb-2 text-gray-800">Kirim Lamaran</h2>
        <p class="text-gray-600 mb-6">Anda akan melamar untuk posisi <strong class="text-indigo-600">{{ $lowongan->posisi }}</strong> di {{ $lowongan->perusahaan }}.</p>
        
        <form action="{{ route('lamaran.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            <input type="hidden" name="lowongan_id" value="{{ $lowongan->id }}">
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Singkat / Cover Letter</label>
                <textarea name="deskripsi_lamaran" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" rows="4" placeholder="Jelaskan secara singkat mengapa Anda cocok untuk posisi ini..." required></textarea>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Upload CV (PDF/DOC/DOCX)</label>
                <input type="file" name="cv_file" class="w-full border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" accept=".pdf,.doc,.docx" required>
                <p class="text-xs text-gray-500 mt-1">Maksimal ukuran file 2MB.</p>
            </div>
            
            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route('lowongan.index') }}" class="px-5 py-2.5 text-gray-600 hover:text-gray-800 font-medium transition">Batal</a>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-lg font-medium shadow-md transition">Kirim Lamaran</button>
            </div>
        </form>
    </div>
@endsection
