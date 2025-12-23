@extends('layouts.main')

@section('content')
    <h2 class="text-2xl font-bold mb-4">Daftar Lamaran</h2>

    @if(session('success'))
        <div class="bg-green-200 text-green-800 p-3 mb-4 rounded border border-green-300">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white border p-4">
        @if($lamarans->count() > 0)
            <table class="w-full border-collapse border border-gray-300">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border border-gray-300 p-2 text-left">Posisi</th>
                        <th class="border border-gray-300 p-2 text-left">Perusahaan</th>
                        <th class="border border-gray-300 p-2 text-left">Pelamar</th>
                        <th class="border border-gray-300 p-2 text-left">Status</th>
                        <th class="border border-gray-300 p-2 text-left">CV</th>
                        <th class="border border-gray-300 p-2 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($lamarans as $lamaran)
                        <tr>
                            <td class="border border-gray-300 p-2">{{ $lamaran->lowongan->posisi }}</td>
                            <td class="border border-gray-300 p-2">{{ $lamaran->lowongan->perusahaan }}</td>
                            <td class="border border-gray-300 p-2">{{ $lamaran->user->name }}</td>
                            <td class="border border-gray-300 p-2">{{ $lamaran->status }}</td>
                            <td class="border border-gray-300 p-2">
                                @if($lamaran->cv_file)
                                    <a href="{{ Storage::url($lamaran->cv_file) }}" target="_blank" class="text-blue-600 underline">Download CV</a>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="border border-gray-300 p-2">
                                <div class="flex gap-3">
                                    <a href="{{ route('lamaran.show', $lamaran->id) }}" class="text-blue-600 underline">Detail</a>
                                    
                                    @if(Auth::user()->role === 'admin')
                                        <form action="{{ route('lamaran.destroy', $lamaran->id) }}" method="POST" onsubmit="return confirm('Hapus?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-600 underline">Hapus</button>
                                        </form>
                                    @elseif(Auth::user()->id === $lamaran->user_id)
                                        <a href="{{ route('lamaran.edit', $lamaran->id) }}" class="text-yellow-600 underline">Edit</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-gray-500">Belum ada data lamaran.</p>
        @endif
    </div>
@endsection
