@extends('layouts.main')

@section('content')
    <div class="max-w-3xl mx-auto bg-white p-8 rounded-xl shadow-md border border-gray-100">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Detail Lamaran</h2>
                <p class="text-gray-500">Diajukan pada {{ $lamaran->created_at->format('d M Y, H:i') }}</p>
            </div>
            <span class="px-3 py-1 rounded-full text-sm font-medium
                {{ $lamaran->status === 'approved' ? 'bg-green-100 text-green-800' : 
                   ($lamaran->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                {{ ucfirst($lamaran->status) }}
            </span>
        </div>

       
        <div class="mb-8 p-5 bg-blue-50 rounded-lg border border-blue-100">
            <h3 class="text-lg font-semibold text-blue-900 mb-3">Informasi Pekerjaan</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-blue-600 font-medium">Posisi</p>
                    <p class="text-gray-800 font-semibold text-lg">{{ $lamaran->lowongan->posisi }}</p>
                </div>
                <div>
                    <p class="text-sm text-blue-600 font-medium">Perusahaan</p>
                    <p class="text-gray-800">{{ $lamaran->lowongan->perusahaan }}</p>
                </div>
                <div>
                    <p class="text-sm text-blue-600 font-medium">Lokasi</p>
                    <p class="text-gray-800">{{ $lamaran->lowongan->lokasi_kerja }}</p>
                </div>
                <div>
                    <p class="text-sm text-blue-600 font-medium">Gaji</p>
                    <p class="text-gray-800">Rp {{ number_format($lamaran->lowongan->gaji, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

      
        <div class="mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-3 border-b pb-2">Data Pelamar</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500">Nama Pelamar</p>
                    <p class="font-medium">{{ $lamaran->user->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Email</p>
                    <p class="font-medium">{{ $lamaran->user->email }}</p>
                </div>
            </div>
        </div>

       
        <div class="mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-3 border-b pb-2">Deskripsi / Cover Letter</h3>
            <div class="bg-gray-50 p-4 rounded-lg text-gray-700 whitespace-pre-wrap leading-relaxed">
                {{ $lamaran->deskripsi_lamaran }}
            </div>
        </div>

       
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-gray-800 mb-3 border-b pb-2">Dokumen Pendukung</h3>
            @if($lamaran->cv_file)
                <div class="flex items-center p-4 border rounded-lg hover:bg-gray-50 transition">
                    <svg class="w-8 h-8 text-red-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                    </svg>
                    <div class="flex-grow">
                        <p class="font-medium text-gray-800">Curriculum Vitae</p>
                        <p class="text-sm text-gray-500">Klik tombol di kanan untuk mengunduh</p>
                    </div>
                    <a href="{{ Storage::url($lamaran->cv_file) }}" target="_blank" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-700 transition">
                        Download CV
                    </a>
                </div>
            @else
                <p class="text-gray-500 italic">Tidak ada CV yang dilampirkan.</p>
            @endif
        </div>

      
        <div class="flex justify-between pt-6 border-t">
            <a href="{{ route('lamaran.index') }}" class="px-5 py-2 text-gray-600 hover:text-gray-800 font-medium flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali
            </a>
            
            <div class="flex gap-3">
                @if(Auth::user()->id === $lamaran->user_id)
                    <a href="{{ route('lamaran.edit', $lamaran->id) }}" class="px-5 py-2 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg font-medium shadow-sm transition">
                        Edit Lamaran
                    </a>
                @endif
            </div>
        </div>
    </div>
@endsection
