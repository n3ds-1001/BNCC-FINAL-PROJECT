<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use App\Models\Item; 

use App\Models\ItemCategories;

use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    public function index(){
        $items = Item::all();
        return view('items.index', compact('items'));
    }

    public function catalog(){
        $items = Item::all();
        return view('items.catalog', compact('items'));
}

    public function invoice(){
        $items = Item::all();
        return view('items.invoice', compact('items'));
}

    public function create(){ 
        $categories = ItemCategories::all();
        return view('items.create', compact('categories'));
    }

    public function store(Request $request){
        $request ->validate([
            'category_id' => 'required|exists:item_categories,id',
            'Name' => 'required|min:5|max:80',
            'Price' => 'required|integer',
            'Quantity' => 'required|integer',
            'image' => 'nullable|image',
        ]);

        $data = $request->all();
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('image', 'public');
        }

    Item::create($data);

    return redirect()->route('items.index');
    }

    public function show(Item $item){
        return view('items.show',compact("item"));
    }

    public function edit(Item $item)
{
    $categories = ItemCategories::all();
    return view('items.edit', compact('item', 'categories'));
}
    public function update(Request $request, Item $item){
        $request ->validate([
            'category_id' => 'required|exists:item_categories,id',
            'Name' => 'required|min:5|max:80',
            'Price' => 'required|integer',
            'Quantity' => 'required|integer',
            'image' => 'nullable|image',
        ]);

        $item->update($request->all());
        if ($request->hasFile('image')) {
            Storage::delete('public/'.$item->image);
            $data['image'] = $request->file('image')->store('image', 'public');
        }

        $item->update($data);

        return redirect()->route('items.index');
    }

    public function destroy(Item $item){
        $item->delete();
        return redirect()->route('items.index');
    }
}
