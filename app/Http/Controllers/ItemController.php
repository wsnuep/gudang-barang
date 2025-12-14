<?php

namespace App\Http\Controllers;

use App\Models\Item; // <--- Pastikan baris ini ada!
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
    {
        // JANGAN pakai Item::all();
        // GUNAKAN paginate() agar links() dan firstItem() di view bisa jalan
        $items = Item::latest()->paginate(5); 
        
        return view('items.index', compact('items'));
    }

    public function create()
    {
        return view('items.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required',
            'stok' => 'required|integer',
        ]);

        Item::create($request->all());

        return redirect()->route('items.index')->with('success', 'Barang berhasil ditambahkan');
    }

    public function edit(Item $item)
    {
        return view('items.edit', compact('item'));
    }

    public function update(Request $request, Item $item)
    {
        $request->validate([
            'nama_barang' => 'required',
            'stok' => 'required|integer',
        ]);

        $item->update($request->all());

        return redirect()->route('items.index')->with('success', 'Barang berhasil diupdate');
    }

    public function destroy(Item $item)
    {
        $item->delete();
        return redirect()->route('items.index')->with('success', 'Barang berhasil dihapus');
    }
}