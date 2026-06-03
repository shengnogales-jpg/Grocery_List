<?php

namespace App\Http\Controllers;

use App\Models\GroceryItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GroceryController extends Controller
{
    public function index()
    {
        $items = GroceryItem::where('user_id', Auth::id())->latest()->get();
        return view('grocery.index', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_name'       => 'required|string|max:255',
            'category'        => 'required|string',
            'quantity'        => 'required|integer|min:1',
            'unit'            => 'required|string',
            'estimated_price' => 'nullable|numeric|min:0',
            'notes'           => 'nullable|string|max:500',
        ]);

        GroceryItem::create([
            'user_id'         => Auth::id(),
            'item_name'       => $request->item_name,
            'category'        => $request->category,
            'quantity'        => $request->quantity,
            'unit'            => $request->unit,
            'estimated_price' => $request->estimated_price,
            'notes'           => $request->notes,
            'is_purchased'    => false,
        ]);

        return redirect()->route('grocery.index')->with('toast_success', 'Item "' . $request->item_name . '" added to your grocery list!');
    }

    public function update(Request $request, GroceryItem $grocery)
    {
        // Make sure the user owns this item
        if ($grocery->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'item_name'       => 'required|string|max:255',
            'category'        => 'required|string',
            'quantity'        => 'required|integer|min:1',
            'unit'            => 'required|string',
            'estimated_price' => 'nullable|numeric|min:0',
            'notes'           => 'nullable|string|max:500',
        ]);

        $grocery->update([
            'item_name'       => $request->item_name,
            'category'        => $request->category,
            'quantity'        => $request->quantity,
            'unit'            => $request->unit,
            'estimated_price' => $request->estimated_price,
            'notes'           => $request->notes,
            'is_purchased'    => $request->has('is_purchased'),
        ]);

        return redirect()->route('grocery.index')->with('toast_success', 'Item updated successfully!');
    }

    public function destroy(GroceryItem $grocery)
    {
        if ($grocery->user_id !== Auth::id()) {
            abort(403);
        }

        $grocery->delete();
        return redirect()->route('grocery.index')->with('toast_success', 'Item deleted from your grocery list!');
    }
}
