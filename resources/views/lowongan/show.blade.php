@extends('layouts.main')

@section('content')
    <div class="max-w-3xl mx-auto bg-white p-8 rounded-xl shadow-md border border-gray-100">
        <div class="mb-6">
            <h2 class="text-3xl font-bold text-gray-800 mb-2">{{ $lowongan->posisi }}</h2>
            <div class="flex items-center text-gray-600 gap-4">
                <span class="font-medium flex items-center gap-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    {{ $lowongan->perusahaan }}
                </span>
                <span class="flex items-center gap-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    {{ $lowongan->lokasi_kerja }}
                </span>
            </div>
        </div>

        <div class="mb-8 p-5 bg-indigo-50 rounded-lg border border-indigo-100 flex justify-between items-center">
            <div>
                <p class="text-sm text-indigo-600 font-medium uppercase tracking-wide">Gaji Ditawarkan</p>
                <p class="text-2xl font-bold text-gray-800">
                    @if($lowongan->gaji)
                        Rp {{ number_format($lowongan->gaji, 0, ',', '.') }}
                    @else
                        Disembunyikan
                    @endif
                </p>
            </div>
            
            @if(Auth::user()->role === 'pelamar')
                <a href="{{ route('lamaran.create', ['lowongan_id' => $lowongan->id]) }}" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-lg shadow-md transition transform hover:scale-105">
                    Lamar Sekarang
                </a>
            @endif
        </div>

        <div class="mb-8">
            <h3 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Deskripsi Pekerjaan</h3>
            <div class="prose max-w-none text-gray-700 whitespace-pre-line leading-relaxed">
                {{ $lowongan->deskripsi }}
            </div>
        </div>

        <div class="flex justify-between pt-6 border-t">
            <a href="{{ route('lowongan.index') }}" class="px-5 py-2 text-gray-600 hover:text-gray-800 font-medium flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Daftar
            </a>

            @if(Auth::user()->role === 'admin')
                <div class="flex gap-2">
                    <a href="{{ route('lowongan.edit', $lowongan->id) }}" class="px-5 py-2 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg font-medium shadow-sm transition">
                        Edit
                    </a>
                    <form action="{{ route('lowongan.destroy', $lowongan->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus lowongan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-5 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium shadow-sm transition">
                            Hapus
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
@endsection
