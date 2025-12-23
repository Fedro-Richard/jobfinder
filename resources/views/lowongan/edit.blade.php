@extends('layouts.main')

@section('content')
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow-md border border-gray-100">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Edit Lowongan</h2>
        
        <form action="{{ route('lowongan.update', $lowongan->id) }}" method="POST" class="space-y-5">
            @csrf @method('PUT')
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Posisi Jabatan</label>
                <input type="text" name="posisi" value="{{ $lowongan->posisi }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Perusahaan</label>
                <input type="text" name="perusahaan" value="{{ $lowongan->perusahaan }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Lokasi Kerja</label>
                <input type="text" name="lokasi_kerja" value="{{ $lowongan->lokasi_kerja }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Gaji (IDR)</label>
                <input type="number" name="gaji" value="{{ $lowongan->gaji }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Pekerjaan</label>
                <textarea name="deskripsi" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" rows="5" required>{{ $lowongan->deskripsi }}</textarea>
            </div>
            
            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route('lowongan.index') }}" class="px-5 py-2.5 text-gray-600 hover:text-gray-800 font-medium transition">Batal</a>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-lg font-medium shadow-md transition">Update Lowongan</button>
            </div>
        </form>
    </div>
@endsection
