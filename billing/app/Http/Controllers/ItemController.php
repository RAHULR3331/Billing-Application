<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;

class ItemController extends Controller
{
    public function create()
    {
        return view('item.create');
    }

    public function index(){
        $items = Item::all();
        return view('item.index', compact('items'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'hsn_code' => 'required|unique:items',
            'item_name' => 'required',
            'price' => 'required|numeric',
            'gst_percentage' => 'required|numeric'
        ]);

        Item::create($request->all());

        return redirect('/')->with('success', 'Item added successfully!');
    }
    public function edit($id)
{
    $item = Item::findOrFail($id);
    return view('item.edit', compact('item'));
}

public function update(Request $request, $id)
{
    $item = Item::findOrFail($id);

    $request->validate([
        'hsn_code' => 'required|unique:items,hsn_code,' . $item->id,
        'item_name' => 'required',
        'price' => 'required|numeric',
        'gst_percentage' => 'required|numeric'
    ]);

    $item->update($request->all());

    return redirect()->route('items.index')->with('success', 'Item updated successfully!');
}
    public function destroy($id)
    {
     $item = Item::findOrFail($id);

      // Check if this item is used in bill_items table
      if ($item->billItems()->exists()) {
          return redirect()->route('items.index')
              ->with('error', 'Cannot delete this item. It is linked with existing bills.');
      }

     $item->delete();

       return redirect()->route('items.index')->with('success', 'Item deleted successfully!');
    }


}

