@extends('layouts.master')

@section('title', 'Detail Renja')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="mb-6 flex items-center gap-4">
        <a href="{{ route('admin.renja.index') }}" class="p-2 hover:bg-gray-100 rounded-lg transition">
            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                </path>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Detail Renja</h1>
            <p class="text-gray-600 mt-1">Informasi lengkap rencana kerja</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-start gap-6 mb-6">
            <div class="w-24 h-24 bg-teal-100 rounded-full flex items-center justify-center">
                <span class="text-3xl font-bold text-teal-600">{{ strtoupper(substr($renja->nama_renja, 0, 2)) }}</span>
            </div>
            <div class="flex-1">
                <h2 class="text-2xl font-bold text-gray-800">{{ $renja->nama_renja }}</h2>
                <p class="text-gray-600">{{ $renja->bidang->nama_bidang ?? '-' }}</p>
                <div class="mt-2 flex items-center gap-2">
                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-teal-100 text-teal-800">
                        Tahun {{ $renja->tahun }}
                    </span>
                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                        Rp {{ number_format($renja->anggaran, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        <div class="border-t border-gray-200 pt-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Renja</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Nama Renja</label>
                    <p class="text-gray-800">{{ $renja->nama_renja }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Bidang</label>
                    <p class="text-gray-800">{{ $renja->bidang->nama_bidang ?? '-' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Tahun</label>
                    <p class="text-gray-800">{{ $renja->tahun }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Anggaran</label>
                    <p class="text-gray-800">Rp {{ number_format($renja->anggaran, 0, ',', '.') }}</p>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-500 mb-1">Program Kegiatan</label>
                    <p class="text-gray-800">{{ $renja->program_kegiatan }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Tanggal Dibuat</label>
                    <p class="text-gray-800">{{ $renja->created_at->format('d F Y, H:i') }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Terakhir Diperbarui</label>
                    <p class="text-gray-800">{{ $renja->updated_at->format('d F Y, H:i') }}</p>
                </div>
            </div>
        </div>

        <div class="mt-6 flex items-center gap-4">
            <a href="{{ route('admin.renja.edit', $renja->id) }}"
                class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                    </path>
                </svg>
                Edit
            </a>
            <a href="{{ route('admin.renja.index') }}"
                class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                Kembali
            </a>
        </div>
    </div>
</div>
@endsection