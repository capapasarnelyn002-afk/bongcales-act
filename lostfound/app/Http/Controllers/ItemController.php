<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    // DISPLAY ALL ITEMS + SEARCH + PAGINATION
    public function index(Request $request)
    {
        $search = $request->search;

        $items = Item::when($search, function ($query, $search) {
            return $query->where('item_name', 'like', "%$search%")
                         ->orWhere('category', 'like', "%$search%");
        })
        ->latest()
        ->paginate(10); // Added pagination here, 10 items per page

        return view('items.index', compact('items'));
    }

    // SHOW CREATE FORM
    public function create()
    {
        return view('items.create');
    }

    // STORE NEW ITEM
    public function store(Request $request)
    {
        $request->validate([
            'item_name' => 'required',
            'category' => 'required',
            'location' => 'required',
            'status' => 'required',
            'date_reported' => 'required|date',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->all();

        // IMAGE UPLOAD
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('images', 'public');
        }

        Item::create($data);

        return redirect()->route('items.index')
                         ->with('success', 'Item added successfully!');
    }

    // SHOW SINGLE ITEM
    public function show(Item $item)
    {
        return view('items.show', compact('item'));
    }

    // SHOW EDIT FORM
    public function edit(Item $item)
    {
        return view('items.edit', compact('item'));
    }

    // UPDATE ITEM
    public function update(Request $request, Item $item)
    {
        $request->validate([
            'item_name' => 'required',
            'category' => 'required',
            'location' => 'required',
            'status' => 'required',
            'date_reported' => 'required|date',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->all();

        // IMAGE UPDATE
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('images', 'public');
        }

        $item->update($data);

        return redirect()->route('items.index')
                         ->with('success', 'Item updated successfully!');
    }

    // DELETE ITEM
    public function destroy(Item $item)
    {
        $item->delete();

        return redirect()->route('items.index')
                         ->with('success', 'Item deleted successfully!');
    }
}