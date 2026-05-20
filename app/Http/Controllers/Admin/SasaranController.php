<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sasaran;
use App\Models\Renja;
use App\Models\Renstra;
use Illuminate\Http\Request;

class SasaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->get('search', '');

        $sasarans = Sasaran::with(['renja', 'renstra'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('tujuan', 'like', "%{$search}%")
                        ->orWhere('keterangan', 'like', "%{$search}%");
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.sasaran.index', compact('sasarans', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $renjas = Renja::orderBy('nama_renja', 'asc')->get();
        $renstras = Renstra::with('bidang')->orderBy('nama_renstra', 'asc')->get();
        return view('admin.sasaran.create', compact('renjas', 'renstras'));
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

        Sasaran::create([
            'renja_id' => $request->renja_id,
            'renstra_id' => $request->renstra_id,
            'tujuan' => $request->tujuan,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('admin.sasaran.index')->with('success', 'Sasaran berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Sasaran $sasaran)
    {
        return view('admin.sasaran.show', compact('sasaran'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sasaran $sasaran)
    {
        $renjas = Renja::orderBy('nama_renja', 'asc')->get();
        $renstras = Renstra::with('bidang')->orderBy('nama_renstra', 'asc')->get();
        return view('admin.sasaran.edit', compact('sasaran', 'renjas', 'renstras'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Sasaran $sasaran)
    {
        $request->validate([
            'renja_id' => ['required', 'exists:renja,id'],
            'renstra_id' => ['required', 'exists:renstra,id'],
            'tujuan' => ['required', 'string'],
            'keterangan' => ['required', 'string'],
        ]);

        $sasaran->update([
            'renja_id' => $request->renja_id,
            'renstra_id' => $request->renstra_id,
            'tujuan' => $request->tujuan,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('admin.sasaran.index')->with('success', 'Sasaran berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sasaran $sasaran)
    {
        $sasaran->delete();

        return redirect()->route('admin.sasaran.index')->with('success', 'Sasaran berhasil dihapus!');
    }
}