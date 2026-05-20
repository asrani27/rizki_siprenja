<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Renstra;
use App\Models\Renja;
use App\Models\Verifikasi;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Generate last 5 years (current year and 4 years back)
        $currentYear = date('Y');
        $tahunOptions = collect(range($currentYear, $currentYear - 4));
        
        return view('admin.laporan.index', [
            'tahunOptions' => $tahunOptions
        ]);
    }

    /**
     * Export PDF laporan Verifikasi
     */
    public function exportPdfVerifikasi(Request $request)
    {
        $data = Verifikasi::with(['sasaran', 'indikator'])
            ->orderBy('id', 'asc')
            ->get();

        $pdf = Pdf::loadView('admin.laporan.pdf.verifikasi', [
            'data' => $data,
            'tanggal' => date('d/m/Y'),
            'nama_kepala' => 'Dr. H. Lukman Fadlun, SH., MH',
            'nip_kepala' => '999999999999999999999999'
        ]);

        $pdf->setPaper('A4', 'landscape');

        return $pdf->stream('laporan-verifikasi-' . date('Ymd') . '.pdf');
    }

    /**
     * Export PDF laporan Renja
     */
    public function exportPdfRenja(Request $request)
    {
        $request->validate([
            'tahun_renja' => 'required|integer'
        ]);

        $tahun = $request->tahun_renja;
        
        $data = Renja::with('bidang')
            ->where('tahun', $tahun)
            ->orderBy('id', 'asc')
            ->get();

        $pdf = Pdf::loadView('admin.laporan.pdf.renja', [
            'data' => $data,
            'tahun' => $tahun,
            'tanggal' => date('d/m/Y'),
            'nama_kepala' => 'Dr. H. Lukman Fadlun, SH., MH',
            'nip_kepala' => '999999999999999999999999'
        ]);

        $pdf->setPaper('A4', 'landscape');

        return $pdf->stream('laporan-renja-' . $tahun . '.pdf');
    }

    /**
     * Export PDF laporan Renstra
     */
    public function exportPdf(Request $request)
    {
        $request->validate([
            'tahun' => 'required|integer'
        ]);

        $tahun = $request->tahun;
        
        $data = Renstra::with('bidang')
            ->where('tahun', $tahun)
            ->orderBy('id', 'asc')
            ->get();

        $pdf = Pdf::loadView('admin.laporan.pdf.renstra', [
            'data' => $data,
            'tahun' => $tahun,
            'tanggal' => date('d/m/Y'),
            'nama_kepala' => 'Dr. H. Lukman Fadlun, SH., MH',
            'nip_kepala' => '999999999999999999999999'
        ]);

        $pdf->setPaper('A4', 'landscape');

        return $pdf->stream('laporan-renstra-' . $tahun . '.pdf');
    }
}
