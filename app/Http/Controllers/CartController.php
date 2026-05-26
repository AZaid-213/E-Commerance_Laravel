<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Cart::where('user_id', Auth::id())
            ->with('product')
            ->get();
        
        $total = $cartItems->sum(function($item) {
            return $item->quantity * $item->price;
        });

        return view('cart', compact('cartItems', 'total'));
    }

    public function add(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);
        
        $request->validate([
            'quantity' => 'nullable|integer|min:1|max:' . $product->quantity,
            'selected_color' => 'nullable|string',
            'selected_size' => 'nullable|string',
        ]);

        $quantity = $request->quantity ?? 1;

        // Check if product with same color/size is already in cart
        $cartItem = Cart::where('user_id', Auth::id())
            ->where('product_id', $productId)
            ->where('selected_color', $request->selected_color)
            ->where('selected_size', $request->selected_size)
            ->first();

        if ($cartItem) {
            // Check if adding more would exceed available quantity
            if (($cartItem->quantity + $quantity) > $product->quantity) {
                return back()->with('error', 'Not enough stock available. Only ' . $product->quantity . ' items left.');
            }
            $cartItem->quantity += $quantity;
            $cartItem->save();
        } else {
            // Check if requested quantity exceeds available
            if ($quantity > $product->quantity) {
                return back()->with('error', 'Not enough stock available. Only ' . $product->quantity . ' items left.');
            }

            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $productId,
                'quantity' => $quantity,
                'price' => $product->price,
                'selected_color' => $request->selected_color,
                'selected_size' => $request->selected_size,
            ]);
        }

        return back()->with('success', 'Product added to cart successfully!');
    }

    public function update(Request $request, $id)
    {
        $cartItem = Cart::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $cartItem->product->quantity,
        ]);

        $cartItem->quantity = $request->quantity;
        $cartItem->save();

        return back()->with('success', 'Cart updated successfully!');
    }

    public function remove($id)
    {
        $cartItem = Cart::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $cartItem->delete();

        return back()->with('success', 'Item removed from cart!');
    }

    public function purchase()
    {
        $cartItems = Cart::where('user_id', Auth::id())
            ->with('product')
            ->get();

        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Your cart is empty!');
        }

        // Check stock availability, reduce quantities, and save orders
        foreach ($cartItems as $cartItem) {
            $product = $cartItem->product;
            
            if ($cartItem->quantity > $product->quantity) {
                return back()->with('error', 'Not enough stock for ' . $product->name . '. Only ' . $product->quantity . ' items left.');
            }

            // Create order record
            Order::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'quantity' => $cartItem->quantity,
                'price' => $cartItem->price,
                'total' => $cartItem->quantity * $cartItem->price,
                'selected_color' => $cartItem->selected_color,
                'selected_size' => $cartItem->selected_size,
            ]);

            // Reduce product quantity
            $product->quantity -= $cartItem->quantity;
            $product->save();
        }

        // Clear the cart after successful purchase
        Cart::where('user_id', Auth::id())->delete();

        return redirect()->route('cart.index')->with('success', 'Purchase completed successfully!');
    }
}
