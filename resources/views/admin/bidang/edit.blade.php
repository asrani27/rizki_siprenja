@extends('layouts.master')

@section('title', 'Edit Bidang')

@push('styles')
<style>
    .form-input:focus {
        border-color: #14b8a6;
        box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.1);
    }
</style>
@endpush

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="mb-6 flex items-center gap-4">
        <a href="{{ route('admin.bidang.index') }}" class="p-2 hover:bg-gray-100 rounded-lg transition">
            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                </path>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit Bidang</h1>
            <p class="text-gray-600 mt-1">Perbarui data bidang</p>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-lg shadow p-6">
        @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('admin.bidang.update', $bidang->id) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nama Bidang -->
                <div class="md:col-span-2">
                    <label for="nama_bidang" class="block text-sm font-medium text-gray-700 mb-2">Nama Bidang <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="nama_bidang" id="nama_bidang" value="{{ old('nama_bidang', $bidang->nama_bidang) }}" required
                        class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none transition"
                        placeholder="Masukkan nama bidang">
                </div>

                <!-- NIP Kabid -->
                <div>
                    <label for="nip_kabid" class="block text-sm font-medium text-gray-700 mb-2">NIP Kabid <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="nip_kabid" id="nip_kabid" value="{{ old('nip_kabid', $bidang->nip_kabid) }}" required
                        class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none transition"
                        placeholder="Masukkan NIP Kabid">
                </div>

                <!-- Nama Kabid -->
                <div>
                    <label for="nama_kabid" class="block text-sm font-medium text-gray-700 mb-2">Nama Kabid <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="nama_kabid" id="nama_kabid" value="{{ old('nama_kabid', $bidang->nama_kabid) }}" required
                        class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none transition"
                        placeholder="Masukkan nama Kabid">
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="mt-6 flex items-center gap-4">
                <button type="submit" class="px-6 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition">
                    Update
                </button>
                <a href="{{ route('admin.bidang.index') }}"
                    class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection