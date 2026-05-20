@extends('layouts.master')

@section('title', 'Edit Indikator')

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
        <a href="{{ route('admin.indikator.index') }}" class="p-2 hover:bg-gray-100 rounded-lg transition">
            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                </path>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit Indikator</h1>
            <p class="text-gray-600 mt-1">Perbarui data indikator</p>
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

        <form method="POST" action="{{ route('admin.indikator.update', $indikator->id) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Renja -->
                <div>
                    <label for="renja_id" class="block text-sm font-medium text-gray-700 mb-2">Renja <span
                            class="text-red-500">*</span></label>
                    <select name="renja_id" id="renja_id" required
                        class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none transition">
                        <option value="">-- Pilih Renja --</option>
                        @foreach ($renjas as $renja)
                        <option value="{{ $renja->id }}" {{ old('renja_id', $indikator->renja_id) == $renja->id ? 'selected' : '' }}>
                            {{ $renja->nama_renja }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- Renstra -->
                <div>
                    <label for="renstra_id" class="block text-sm font-medium text-gray-700 mb-2">Renstra <span
                            class="text-red-500">*</span></label>
                    <select name="renstra_id" id="renstra_id" required
                        class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none transition">
                        <option value="">-- Pilih Renstra --</option>
                        @foreach ($renstras as $renstra)
                        <option value="{{ $renstra->id }}" {{ old('renstra_id', $indikator->renstra_id) == $renstra->id ? 'selected' : '' }}>
                            {{ $renstra->nama_renstra }} - {{ $renstra->bidang->nama_bidang ?? '' }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- Tujuan -->
                <div class="md:col-span-2">
                    <label for="tujuan" class="block text-sm font-medium text-gray-700 mb-2">Tujuan <span
                            class="text-red-500">*</span></label>
                    <textarea name="tujuan" id="tujuan" rows="4" required
                        class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none transition"
                        placeholder="Masukkan tujuan">{{ old('tujuan', $indikator->tujuan) }}</textarea>
                </div>

                <!-- Keterangan -->
                <div class="md:col-span-2">
                    <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-2">Keterangan <span
                            class="text-red-500">*</span></label>
                    <textarea name="keterangan" id="keterangan" rows="4" required
                        class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none transition"
                        placeholder="Masukkan keterangan">{{ old('keterangan', $indikator->keterangan) }}</textarea>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="mt-6 flex items-center gap-4">
                <button type="submit" class="px-6 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition">
                    Update
                </button>
                <a href="{{ route('admin.indikator.index') }}"
                    class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection