<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Invoice;
use App\Models\InvoiceItem;

class InvoiceController extends Controller
{
    public function create()
    {
        $cart = session()->get('cart', []);

        return view('items.invoice', compact('cart'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'address' => 'required|min:10|max:100',
            'postal_code' => 'required|digits:5',
            'items' => 'required|array'
        ]);

        $cart = session()->get('cart', []);

        $invoiceNumber = 'INV-' . str_pad(Invoice::count() + 1, 4, '0', STR_PAD_LEFT);

        $invoice = Invoice::create([
            'invoice_number' => $invoiceNumber,
            'address' => $request->address,
            'postal_code' => $request->postal_code,
            'total_price' => 0
        ]);

        $total = 0;

        foreach ($cart as $cartItem) {

            $itemId = $cartItem['id'];

            $quantity = $request->items[$itemId];

            if ($quantity > 0) {

                $item = Item::findOrFail($itemId);

                $subtotal = $item->Price * $quantity;

                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'item_id' => $item->id,
                    'quantity' => $quantity,
                    'price' => $item->Price,
                    'subtotal' => $subtotal,
                ]);

                $total += $subtotal;
            }
        }

        $invoice->update([
            'total_price' => $total
        ]);

        session()->forget('cart');

        return redirect()->route('invoice.show', $invoice); 
    }

    public function show(Invoice $invoice)
    {
        $invoice->load('items.item.category');

        return view('items.show', compact('invoice'));
    }

    public function addToCart(Item $item)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$item->id])) {
            $cart[$item->id]['quantity']++;
        } else {
            $cart[$item->id] = [
                'id' => $item->id,
                'name' => $item->Name,
                'price' => $item->Price,
                'image' => $item->image,
                'category' => $item->category->category,
                'quantity' => 1
            ];
        }

        session()->put('cart', $cart);

        return redirect()->back();
    }

    public function indexview()
    {
        $invoices = Invoice::latest()->get();
        return view('items.invoice_list', compact('invoices'));
    }
    
}