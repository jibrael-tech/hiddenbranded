<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        return view('cart');
    }

    public function add(Request $request, $productId)
    {
        // Add product to cart logic
        return redirect()->route('cart.index');
    }

    public function update(Request $request, $cartKey)
    {
        // Update cart item logic
        return redirect()->route('cart.index');
    }

    public function remove($cartKey)
    {
        // Remove item from cart logic
        return redirect()->route('cart.index');
    }

    public function clear()
    {
        // Clear cart logic
        return redirect()->route('cart.index');
    }
}
