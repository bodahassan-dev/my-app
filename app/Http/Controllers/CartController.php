<?php

namespace App\Http\Controllers;

use App\Models\Product;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        return view('Front-End.cart', ['cart' => $cart]);
    }

    public function add($id)
    {
        $product = Product::findOrFail($id);

        $cart = session()->get('cart', []);

        $qty = $cart[$id]['qty'] ?? 0;

        if ($product->stock < 1 || $qty >= $product->stock) {
            return redirect('/cart');
        }

        $cart[$id] = [
            'name' => $product->name,
            'price' => $product->price,
            'qty' => $qty + 1,
        ];

        session()->put('cart', $cart);

        return redirect('/cart');
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);

        unset($cart[$id]);

        session()->put('cart', $cart);

        return redirect('/cart');
    }
}