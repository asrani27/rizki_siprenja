@extends('layouts.master')

@section('title', 'Edit Renja')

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
        <a href="{{ route('admin.renja.index') }}" class="p-2 hover:bg-gray-100 rounded-lg transition">
            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                </path>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit Renja</h1>
            <p class="text-gray-600 mt-1">Perbarui data rencana kerja</p>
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

        <form method="POST" action="{{ route('admin.renja.update', $renja->id) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nama Renja -->
                <div class="md:col-span-2">
                    <label for="nama_renja" class="block text-sm font-medium text-gray-700 mb-2">Nama Renja <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="nama_renja" id="nama_renja" value="{{ old('nama_renja', $renja->nama_renja) }}" required
                        class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none transition"
                        placeholder="Masukkan nama renja">
                </div>

                <!-- Bidang -->
                <div>
                    <label for="bidang_id" class="block text-sm font-medium text-gray-700 mb-2">Bidang <span
                            class="text-red-500">*</span></label>
                    <select name="bidang_id" id="bidang_id" required
                        class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none transition">
                        <option value="">-- Pilih Bidang --</option>
                        @foreach ($bidangs as $bidang)
                        <option value="{{ $bidang->id }}" {{ old('bidang_id', $renja->bidang_id) == $bidang->id ? 'selected' : '' }}>
                            {{ $bidang->nama_bidang }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- Tahun -->
                <div>
                    <label for="tahun" class="block text-sm font-medium text-gray-700 mb-2">Tahun <span
                            class="text-red-500">*</span></label>
                    <input type="number" name="tahun" id="tahun" value="{{ old('tahun', $renja->tahun) }}" required
                        min="2000" max="2100"
                        class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none transition"
                        placeholder="Masukkan tahun">
                </div>

                <!-- Anggaran -->
                <div>
                    <label for="anggaran" class="block text-sm font-medium text-gray-700 mb-2">Anggaran (Rp) <span
                            class="text-red-500">*</span></label>
                    <input type="number" name="anggaran" id="anggaran" value="{{ old('anggaran', $renja->anggaran) }}" required
                        min="0"
                        class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none transition"
                        placeholder="Masukkan anggaran">
                </div>

                <!-- Program Kegiatan -->
                <div class="md:col-span-2">
                    <label for="program_kegiatan" class="block text-sm font-medium text-gray-700 mb-2">Program Kegiatan <span
                            class="text-red-500">*</span></label>
                    <textarea name="program_kegiatan" id="program_kegiatan" rows="4" required
                        class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none transition"
                        placeholder="Masukkan deskripsi program kegiatan">{{ old('program_kegiatan', $renja->program_kegiatan) }}</textarea>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="mt-6 flex items-center gap-4">
                <button type="submit" class="px-6 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition">
                    Update
                </button>
                <a href="{{ route('admin.renja.index') }}"
                    class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection