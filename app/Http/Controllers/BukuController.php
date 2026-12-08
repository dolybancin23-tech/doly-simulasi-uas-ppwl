<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {   
        $batas = 5;
        $dataBuku = Buku::orderBy('id', 'asc')->paginate($batas);
        $no = $batas * ($dataBuku->currentPage() - 1);

        //Data Statistik
        $totalBuku = Buku::count();
        $totalHargaBuku = Buku::sum('harga');
        $avgHargaBuku = Buku::avg('harga');

        return view('buku.index', compact('dataBuku', 'no', 'totalBuku', 'totalHargaBuku', 'avgHargaBuku'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('buku.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul'     => 'required|string|max:255',
            'penulis'   => 'required|string|max:255',
            'kategori'  => 'required|string',
            'harga'     => 'required|numeric',
            'tgl_terbit'=>  'required|date',
            'cover'     =>  'nullable|image|mimes:png,jpg,jpeg|max:2048'
        ],
        [
            'title.required' => 'judul wajib diisi'
        ]);

        $coverPath = null;
        if ($request->hasFile('cover')) {
            $coverPath = $request->file('cover')->store('covers', 'public');
        }

        Buku::create([
            'judul'     => $request->judul,
            'penulis'   => $request->penulis,
            'kategori'  => $request->kategori,
            'harga'     => $request->harga,
            'tgl_terbit'=> $request->tgl_terbit,
            'cover'     => $coverPath,
        ]);

        return redirect()->route('buku.index')->with('pesan', 'Data buku berhasil disimpan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        return view('buku.edit', compact('buku'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul'     => 'required|string|max:255',
            'penulis'   => 'required|string|max:255',
            'kategori'  => 'required|string',
            'harga'     => 'required|numeric',
            'tgl_terbit'=>  'required|date',
            'cover'     =>  'nullable|image|mimes:png,jpg,jpeg|max:2048'
        ],
        [
            'title.required' => 'judul wajib diisi'
        ]);

        $buku = Buku::findOrFail($id);
        $coverPath = $buku->cover;

        if ($request->hasFile('cover')) {
            if($buku->cover && Storage::disk('public')->exists($buku->cover)) {
                Storage::disk('public')->delete($buku->cover);
            }
            $coverPath = $request->file('cover')->store('covers', 'public');
        }

        $buku->update([
            'judul'      => $request->judul,
            'penulis'    => $request->penulis,
            'kategori'   => $request->kategori,
            'harga'      => $request->harga,
            'tgl_terbit' => $request->tgl_terbit,
            'cover'      => $coverPath,
        ]);

        return redirect()->route('buku.index')->with('pesan', 'Data buku berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $buku = Buku::findOrFail($id);

        if ($buku->cover && Storage::disk('public')->exists($buku->cover)) {
            Storage::disk('public')->delete($buku->cover);
        }

        $buku->delete();

        return redirect()->route('buku.index')->with('pesan', 'Data buku berhasil dihapus');
    }
}
