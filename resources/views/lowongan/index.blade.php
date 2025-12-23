@extends('layouts.main')

@section('content')
    <div class="mb-4 flex justify-between items-center">
        <h2 class="text-xl font-bold">Daftar Lowongan Pekerjaan</h2>
        @if(Auth::user()->role === 'admin')
            <a href="{{ route('lowongan.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded text-sm">+ Tambah Lowongan</a>
        @endif
    </div>

    @if(session('success'))
        <div class="bg-green-200 text-green-800 p-3 mb-4 rounded border border-green-300">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white border rounded p-4">
        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr class="bg-gray-100 text-left">
                    <th class="border border-gray-300 p-2">Posisi</th>
                    <th class="border border-gray-300 p-2">Perusahaan</th>
                    <th class="border border-gray-300 p-2">Lokasi</th>
                    <th class="border border-gray-300 p-2">Gaji</th>
                    <th class="border border-gray-300 p-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lowongans as $l)
                    <tr>
                        <td class="border border-gray-300 p-2 font-bold">{{ $l->posisi }}</td>
                        <td class="border border-gray-300 p-2">{{ $l->perusahaan }}</td>
                        <td class="border border-gray-300 p-2">{{ $l->lokasi_kerja }}</td>
                        <td class="border border-gray-300 p-2">Rp {{ number_format($l->gaji, 0, ',', '.') }}</td>
                        <td class="border border-gray-300 p-2">
                             <div class="flex items-center gap-2">
                                <a href="{{ route('lowongan.show', $l->id) }}" class="text-blue-600 underline text-sm">Detail</a>
                                
                                @if(Auth::user()->role === 'admin')
                                    <a href="{{ route('lowongan.edit', $l->id) }}" class="text-blue-600 underline text-sm">Edit</a>
                                    <form action="{{ route('lowongan.destroy', $l->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 underline text-sm">Hapus</button>
                                    </form>
                                @else
                                    <a href="{{ route('lamaran.create', ['lowongan_id' => $l->id]) }}" class="bg-blue-600 text-white px-3 py-1 rounded text-xs no-underline hover:bg-blue-700">Lamar</a>
                                @endif
                             </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
