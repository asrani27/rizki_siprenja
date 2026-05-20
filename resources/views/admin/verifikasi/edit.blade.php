@extends('layouts.master')

@section('title', 'Edit Verifikasi')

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
        <a href="{{ route('admin.verifikasi.index') }}" class="p-2 hover:bg-gray-100 rounded-lg transition">
            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                </path>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit Verifikasi</h1>
            <p class="text-gray-600 mt-1">Perbarui data verifikasi</p>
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

        <form method="POST" action="{{ route('admin.verifikasi.update', $verifikasi->id) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Sasaran -->
                <div>
                    <label for="sasaran_id" class="block text-sm font-medium text-gray-700 mb-2">Sasaran <span
                            class="text-red-500">*</span></label>
                    <select name="sasaran_id" id="sasaran_id" required
                        class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none transition">
                        <option value="">-- Pilih Sasaran --</option>
                        @foreach ($sasarans as $sasaran)
                        <option value="{{ $sasaran->id }}" {{ old('sasaran_id', $verifikasi->sasaran_id) == $sasaran->id ? 'selected' : '' }}>
                            {{ Str::limit($sasaran->tujuan, 50) }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- Indikator -->
                <div>
                    <label for="indikator_id" class="block text-sm font-medium text-gray-700 mb-2">Indikator <span
                            class="text-red-500">*</span></label>
                    <select name="indikator_id" id="indikator_id" required
                        class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none transition">
                        <option value="">-- Pilih Indikator --</option>
                        @foreach ($indikators as $indikator)
                        <option value="{{ $indikator->id }}" {{ old('indikator_id', $verifikasi->indikator_id) == $indikator->id ? 'selected' : '' }}>
                            {{ Str::limit($indikator->tujuan, 50) }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- Validasi -->
                <div>
                    <label for="validasi" class="block text-sm font-medium text-gray-700 mb-2">Validasi <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="validasi" id="validasi" value="{{ old('validasi', $verifikasi->validasi) }}" required
                        class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none transition"
                        placeholder="Masukkan status validasi">
                </div>

                <!-- Hasil -->
                <div class="md:col-span-2">
                    <label for="hasil" class="block text-sm font-medium text-gray-700 mb-2">Hasil <span
                            class="text-red-500">*</span></label>
                    <textarea name="hasil" id="hasil" rows="3" required
                        class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none transition"
                        placeholder="Masukkan hasil">{{ old('hasil', $verifikasi->hasil) }}</textarea>
                </div>

                <!-- Keterangan -->
                <div class="md:col-span-2">
                    <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-2">Keterangan <span
                            class="text-red-500">*</span></label>
                    <textarea name="keterangan" id="keterangan" rows="3" required
                        class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none transition"
                        placeholder="Masukkan keterangan">{{ old('keterangan', $verifikasi->keterangan) }}</textarea>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="mt-6 flex items-center gap-4">
                <button type="submit" class="px-6 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition">
                    Update
                </button>
                <a href="{{ route('admin.verifikasi.index') }}"
                    class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection