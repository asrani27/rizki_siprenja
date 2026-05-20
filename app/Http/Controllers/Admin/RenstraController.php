<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Renstra;
use App\Models\Bidang;
use Illuminate\Http\Request;

class RenstraController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->get('search', '');

        $renstras = Renstra::with('bidang')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_renstra', 'like', "%{$search}%")
                        ->orWhere('program_kegiatan', 'like', "%{$search}%")
                        ->orWhere('tahun', 'like', "%{$search}%");
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.renstra.index', compact('renstras', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $bidangs = Bidang::orderBy('nama_bidang', 'asc')->get();
        return view('admin.renstra.create', compact('bidangs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_renstra' => ['required', 'string', 'max:255'],
            'program_kegiatan' => ['required', 'string'],
            'tahun' => ['required', 'integer', 'min:2000', 'max:2100'],
            'anggaran' => ['required', 'numeric', 'min:0'],
            'bidang_id' => ['required', 'exists:bidang,id'],
        ]);

        Renstra::create([
            'nama_renstra' => $request->nama_renstra,
            'program_kegiatan' => $request->program_kegiatan,
            'tahun' => $request->tahun,
            'anggaran' => $request->anggaran,
            'bidang_id' => $request->bidang_id,
        ]);

        return redirect()->route('admin.renstra.index')->with('success', 'Renstra berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Renstra $renstra)
    {
        return view('admin.renstra.show', compact('renstra'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Renstra $renstra)
    {
        $bidangs = Bidang::orderBy('nama_bidang', 'asc')->get();
        return view('admin.renstra.edit', compact('renstra', 'bidangs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Renstra $renstra)
    {
        $request->validate([
            'nama_renstra' => ['required', 'string', 'max:255'],
            'program_kegiatan' => ['required', 'string'],
            'tahun' => ['required', 'integer', 'min:2000', 'max:2100'],
            'anggaran' => ['required', 'numeric', 'min:0'],
            'bidang_id' => ['required', 'exists:bidang,id'],
        ]);

        $renstra->update([
            'nama_renstra' => $request->nama_renstra,
            'program_kegiatan' => $request->program_kegiatan,
            'tahun' => $request->tahun,
            'anggaran' => $request->anggaran,
            'bidang_id' => $request->bidang_id,
        ]);

        return redirect()->route('admin.renstra.index')->with('success', 'Renstra berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Renstra $renstra)
    {
        $renstra->delete();

        return redirect()->route('admin.renstra.index')->with('success', 'Renstra berhasil dihapus!');
    }
}
