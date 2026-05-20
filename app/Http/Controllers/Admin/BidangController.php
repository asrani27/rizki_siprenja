<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bidang;
use Illuminate\Http\Request;

class BidangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        
        $bidangs = Bidang::when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_bidang', 'like', "%{$search}%")
                  ->orWhere('nip_kabid', 'like', "%{$search}%")
                  ->orWhere('nama_kabid', 'like', "%{$search}%");
            });
        })
        ->orderBy('created_at', 'desc')
        ->paginate(10);

        return view('admin.bidang.index', compact('bidangs', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.bidang.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_bidang' => ['required', 'string', 'max:255'],
            'nip_kabid' => ['required', 'string', 'max:50'],
            'nama_kabid' => ['required', 'string', 'max:255'],
        ]);

        Bidang::create([
            'nama_bidang' => $request->nama_bidang,
            'nip_kabid' => $request->nip_kabid,
            'nama_kabid' => $request->nama_kabid,
        ]);

        return redirect()->route('admin.bidang.index')->with('success', 'Bidang berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Bidang $bidang)
    {
        return view('admin.bidang.show', compact('bidang'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Bidang $bidang)
    {
        return view('admin.bidang.edit', compact('bidang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Bidang $bidang)
    {
        $request->validate([
            'nama_bidang' => ['required', 'string', 'max:255'],
            'nip_kabid' => ['required', 'string', 'max:50'],
            'nama_kabid' => ['required', 'string', 'max:255'],
        ]);

        $bidang->update([
            'nama_bidang' => $request->nama_bidang,
            'nip_kabid' => $request->nip_kabid,
            'nama_kabid' => $request->nama_kabid,
        ]);

        return redirect()->route('admin.bidang.index')->with('success', 'Bidang berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Bidang $bidang)
    {
        $bidang->delete();

        return redirect()->route('admin.bidang.index')->with('success', 'Bidang berhasil dihapus!');
    }
}