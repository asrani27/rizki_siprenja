@extends('layouts.master')

@section('title', 'Laporan - SIPRENJA')

@push('styles')
<style>
    @media print {
        .no-print {
            display: none !important;
        }
    }
</style>
@endpush

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Laporan</h1>
        <p class="text-gray-600 mt-2">Ekspor dan lihat laporan</p>
    </div>


    <!-- Content Card - Export Laporan Renja -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <!-- Export Section Renja -->
        <div class="mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                    </path>
                </svg>
                Export Laporan Renja
            </h2>

            <form id="exportFormRenja" action="{{ route('admin.laporan.exportPdfRenja') }}" method="GET"
                target="_blank">
                <div class="flex flex-col sm:flex-row gap-4 items-end">
                    <div class="flex-1 w-full">
                        <label for="tahun_renja" class="block text-sm font-medium text-gray-700 mb-2">
                            Pilih Tahun
                        </label>
                        <select name="tahun_renja" id="tahun_renja"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-colors"
                            required>
                            <option value="">-- Pilih Tahun --</option>
                            @foreach($tahunOptions as $tahun)
                            <option value="{{ $tahun }}">{{ $tahun }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit"
                        class="px-6 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-medium rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-200 flex items-center shadow-md hover:shadow-lg">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                        Export PDF
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Content Card - Export Laporan Renstra -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <!-- Export Section Renstra -->
        <div class="mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                    </path>
                </svg>
                Export Laporan Renstra
            </h2>

            <form id="exportForm" action="{{ route('admin.laporan.exportPdf') }}" method="GET" target="_blank">
                <div class="flex flex-col sm:flex-row gap-4 items-end">
                    <div class="flex-1 w-full">
                        <label for="tahun" class="block text-sm font-medium text-gray-700 mb-2">
                            Pilih Tahun
                        </label>
                        <select name="tahun" id="tahun"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-colors"
                            required>
                            <option value="">-- Pilih Tahun --</option>
                            @foreach($tahunOptions as $tahun)
                            <option value="{{ $tahun }}">{{ $tahun }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit"
                        class="px-6 py-2.5 bg-gradient-to-r from-teal-600 to-emerald-700 text-white font-medium rounded-lg hover:from-teal-700 hover:to-emerald-800 transition-all duration-200 flex items-center shadow-md hover:shadow-lg">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                        Export PDF
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Content Card - Export Laporan Verifikasi -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <!-- Export Section Verifikasi -->
        <div class="mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z">
                    </path>
                </svg>
                Export Laporan Verifikasi
            </h2>

            <form id="exportFormVerifikasi" action="{{ route('admin.laporan.exportPdfVerifikasi') }}" method="GET"
                target="_blank">
                <div class="flex items-center">
                    <div class="flex-1">
                        <p class="text-sm text-gray-600">Ekspor semua data verifikasi dalam format PDF.</p>
                    </div>

                    <button type="submit"
                        class="px-6 py-2.5 bg-gradient-to-r from-purple-600 to-purple-700 text-white font-medium rounded-lg hover:from-purple-700 hover:to-purple-800 transition-all duration-200 flex items-center shadow-md hover:shadow-lg">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                        Export PDF
                    </button>
                </div>
            </form>
        </div>

        <!-- Info Box -->
        <div class="bg-gradient-to-r from-purple-50 to-purple-100 border border-purple-200 rounded-lg p-4">
            <div class="flex items-start">
                <svg class="w-5 h-5 text-purple-600 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div>
                    <h4 class="font-medium text-purple-800 mb-1">Informasi</h4>
                    <p class="text-sm text-purple-700">
                        Laporan PDF akan terbuka di tab baru. Pastikan popup diizinkan untuk browser Anda.
                        Data yang di-export adalah semua data Verifikasi.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection