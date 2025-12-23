@extends('layouts.main')

@section('content')
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow-md border border-gray-100">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Edit Lamaran</h2>
        
        <div class="mb-6 p-4 bg-gray-50 rounded-lg">
            <h3 class="font-semibold text-gray-700">Detail Lowongan</h3>
            <p class="text-gray-600"><span class="font-medium">Posisi:</span> {{ $lamaran->lowongan->posisi }}</p>
            <p class="text-gray-600"><span class="font-medium">Perusahaan:</span> {{ $lamaran->lowongan->perusahaan }}</p>
        </div>

        <form action="{{ route('lamaran.update', $lamaran->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi / Cover Letter</label>
                <textarea name="deskripsi_lamaran" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" rows="5" required>{{ old('deskripsi_lamaran', $lamaran->deskripsi_lamaran) }}</textarea>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Upload CV Baru (Opsional)</label>
                <input type="file" name="cv_file" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" accept=".pdf,.doc,.docx">
                <p class="text-sm text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengubah CV.</p>
                @if($lamaran->cv_file)
                    <p class="text-sm text-blue-600 mt-1">CV Saat ini: <a href="{{ Storage::url($lamaran->cv_file) }}" target="_blank" class="underline">Lihat CV</a></p>
                @endif
            </div>
            
            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route('lamaran.index') }}" class="px-5 py-2.5 text-gray-600 hover:text-gray-800 font-medium transition">Batal</a>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-lg font-medium shadow-md transition">Update Lamaran</button>
            </div>
        </form>
    </div>
@endsection
