<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Renja;
use App\Models\Bidang;
use Illuminate\Http\Request;

class RenjaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->get('search', '');

        $renjas = Renja::with('bidang')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_renja', 'like', "%{$search}%")
                        ->orWhere('program_kegiatan', 'like', "%{$search}%")
                        ->orWhere('tahun', 'like', "%{$search}%")
                        ->orWhereHas('bidang', function ($bq) use ($search) {
                            $bq->where('nama_bidang', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.renja.index', compact('renjas', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $bidangs = Bidang::orderBy('nama_bidang')->get();
        return view('admin.renja.create', compact('bidangs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_renja' => ['required', 'string', 'max:255'],
            'program_kegiatan' => ['required', 'string'],
            'tahun' => ['required', 'integer', 'min:2000', 'max:2100'],
            'anggaran' => ['required', 'numeric', 'min:0'],
            'bidang_id' => ['required', 'exists:bidang,id'],
        ]);

        Renja::create([
            'nama_renja' => $request->nama_renja,
            'program_kegiatan' => $request->program_kegiatan,
            'tahun' => $request->tahun,
            'anggaran' => $request->anggaran,
            'bidang_id' => $request->bidang_id,
        ]);

        return redirect()->route('admin.renja.index')->with('success', 'Renja berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Renja $renja)
    {
        return view('admin.renja.show', compact('renja'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Renja $renja)
    {
        $bidangs = Bidang::orderBy('nama_bidang')->get();
        return view('admin.renja.edit', compact('renja', 'bidangs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Renja $renja)
    {
        $request->validate([
            'nama_renja' => ['required', 'string', 'max:255'],
            'program_kegiatan' => ['required', 'string'],
            'tahun' => ['required', 'integer', 'min:2000', 'max:2100'],
            'anggaran' => ['required', 'numeric', 'min:0'],
            'bidang_id' => ['required', 'exists:bidang,id'],
        ]);

        $renja->update([
            'nama_renja' => $request->nama_renja,
            'program_kegiatan' => $request->program_kegiatan,
            'tahun' => $request->tahun,
            'anggaran' => $request->anggaran,
            'bidang_id' => $request->bidang_id,
        ]);

        return redirect()->route('admin.renja.index')->with('success', 'Renja berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Renja $renja)
    {
        $renja->delete();

        return redirect()->route('admin.renja.index')->with('success', 'Renja berhasil dihapus!');
    }
}
