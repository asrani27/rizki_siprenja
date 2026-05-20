<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Indikator;
use App\Models\Renja;
use App\Models\Renstra;
use Illuminate\Http\Request;

class IndikatorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->get('search', '');

        $indikators = Indikator::with(['renja', 'renstra'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('tujuan', 'like', "%{$search}%")
                        ->orWhere('keterangan', 'like', "%{$search}%");
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.indikator.index', compact('indikators', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $renjas = Renja::orderBy('nama_renja', 'asc')->get();
        $renstras = Renstra::with('bidang')->orderBy('nama_renstra', 'asc')->get();
        return view('admin.indikator.create', compact('renjas', 'renstras'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'renja_id' => ['required', 'exists:renja,id'],
            'renstra_id' => ['required', 'exists:renstra,id'],
            'tujuan' => ['required', 'string'],
            'keterangan' => ['required', 'string'],
        ]);

        Indikator::create([
            'renja_id' => $request->renja_id,
            'renstra_id' => $request->renstra_id,
            'tujuan' => $request->tujuan,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('admin.indikator.index')->with('success', 'Indikator berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Indikator $indikator)
    {
        return view('admin.indikator.show', compact('indikator'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Indikator $indikator)
    {
        $renjas = Renja::orderBy('nama_renja', 'asc')->get();
        $renstras = Renstra::with('bidang')->orderBy('nama_renstra', 'asc')->get();
        return view('admin.indikator.edit', compact('indikator', 'renjas', 'renstras'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Indikator $indikator)
    {
        $request->validate([
            'renja_id' => ['required', 'exists:renja,id'],
            'renstra_id' => ['required', 'exists:renstra,id'],
            'tujuan' => ['required', 'string'],
            'keterangan' => ['required', 'string'],
        ]);

        $indikator->update([
            'renja_id' => $request->renja_id,
            'renstra_id' => $request->renstra_id,
            'tujuan' => $request->tujuan,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('admin.indikator.index')->with('success', 'Indikator berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Indikator $indikator)
    {
        $indikator->delete();

        return redirect()->route('admin.indikator.index')->with('success', 'Indikator berhasil dihapus!');
    }
}