@extends('layouts.main')

@section('content')
    <h2 class="text-2xl font-bold mb-4">Dashboard</h2>

    <div class="mb-6 p-4 border bg-white">
        <p>Selamat Datang, <strong>{{ Auth::user()->name }}</strong></p>
        <p>Anda login sebagai: <strong>{{ ucfirst(Auth::user()->role) }}</strong></p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @if(Auth::user()->role === 'admin')
            <div class="bg-white border p-4">
                <h4 class="font-bold mb-2">Manajemen Lowongan</h4>
                <p class="mb-3 text-gray-600">Kelola data lowongan.</p>
                <a href="{{ route('lowongan.index') }}" class="text-blue-600 underline">Ke Menu Lowongan &rarr;</a>
            </div>
            <div class="bg-white border p-4">
                <h4 class="font-bold mb-2">Manajemen Lamaran</h4>
                <p class="mb-3 text-gray-600">Lihat lamaran masuk.</p>
                <a href="{{ url('/lamaran') }}" class="text-blue-600 underline">Ke Menu Lamaran &rarr;</a>
            </div>
        @else
            <div class="bg-white border p-4">
                <h4 class="font-bold mb-2">Cari Lowongan</h4>
                <p class="mb-3 text-gray-600">Lihat lowongan yang tersedia.</p>
                <a href="{{ route('lowongan.index') }}" class="text-blue-600 underline">Lihat Lowongan &rarr;</a>
            </div>
            <div class="bg-white border p-4">
                <h4 class="font-bold mb-2">Lamaran Saya</h4>
                <p class="mb-3 text-gray-600">Cek status lamaran Anda.</p>
                <a href="{{ url('/lamaran') }}" class="text-blue-600 underline">Lihat Status &rarr;</a>
            </div>
        @endif
    </div>
@endsection
