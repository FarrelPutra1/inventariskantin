<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Category;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::with('category')->get();
        return view('admin.items.index', compact('items'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.items.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang'   => 'required',
            'stok_minimum'  => 'required|integer|min:0',
            'kategori_id'   => 'required|exists:categories,id',
        ]);

        Item::create([
            'nama_barang'   => $request->nama_barang,
            'stok'          => 0, // default biar tidak error
            'stok_minimum'  => $request->stok_minimum,
            'kategori_id'   => $request->kategori_id,
        ]);

        return redirect()->route('items.index')
            ->with('success', 'Barang berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $item = Item::findOrFail($id);
        $categories = Category::all();

        return view('admin.items.edit', compact('item', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_barang'   => 'required',
            'stok_minimum'  => 'required|integer|min:0',
            'kategori_id'   => 'required|exists:categories,id',
        ]);

        $item = Item::findOrFail($id);

        $item->update([
            'nama_barang'   => $request->nama_barang,
            'stok_minimum'  => $request->stok_minimum,
            'kategori_id'   => $request->kategori_id,
        ]);

        return redirect()->route('items.index')
            ->with('success', 'Barang berhasil diupdate!');
    }

    public function destroy($id)
    {
        Item::destroy($id);

        return redirect()->route('items.index')
            ->with('success', 'Barang berhasil dihapus!');
    }
}