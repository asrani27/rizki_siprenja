<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Verifikasi;
use App\Models\Sasaran;
use App\Models\Indikator;
use Illuminate\Http\Request;

class VerifikasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->get('search', '');

        $verifikasis = Verifikasi::with(['sasaran', 'indikator'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('validasi', 'like', "%{$search}%")
                        ->orWhere('hasil', 'like', "%{$search}%")
                        ->orWhere('keterangan', 'like', "%{$search}%");
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.verifikasi.index', compact('verifikasis', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $sasarans = Sasaran::orderBy('tujuan', 'asc')->get();
        $indikators = Indikator::orderBy('tujuan', 'asc')->get();
        return view('admin.verifikasi.create', compact('sasarans', 'indikators'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'sasaran_id' => ['required', 'exists:sasaran,id'],
            'indikator_id' => ['required', 'exists:indikator,id'],
            'validasi' => ['required', 'string', 'max:50'],
            'hasil' => ['required', 'string'],
            'keterangan' => ['required', 'string'],
        ]);

        Verifikasi::create([
            'sasaran_id' => $request->sasaran_id,
            'indikator_id' => $request->indikator_id,
            'validasi' => $request->validasi,
            'hasil' => $request->hasil,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('admin.verifikasi.index')->with('success', 'Verifikasi berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Verifikasi $verifikasi)
    {
        return view('admin.verifikasi.show', compact('verifikasi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Verifikasi $verifikasi)
    {
        $sasarans = Sasaran::orderBy('tujuan', 'asc')->get();
        $indikators = Indikator::orderBy('tujuan', 'asc')->get();
        return view('admin.verifikasi.edit', compact('verifikasi', 'sasarans', 'indikators'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Verifikasi $verifikasi)
    {
        $request->validate([
            'sasaran_id' => ['required', 'exists:sasaran,id'],
            'indikator_id' => ['required', 'exists:indikator,id'],
            'validasi' => ['required', 'string', 'max:50'],
            'hasil' => ['required', 'string'],
            'keterangan' => ['required', 'string'],
        ]);

        $verifikasi->update([
            'sasaran_id' => $request->sasaran_id,
            'indikator_id' => $request->indikator_id,
            'validasi' => $request->validasi,
            'hasil' => $request->hasil,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('admin.verifikasi.index')->with('success', 'Verifikasi berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Verifikasi $verifikasi)
    {
        $verifikasi->delete();

        return redirect()->route('admin.verifikasi.index')->with('success', 'Verifikasi berhasil dihapus!');
    }
}
