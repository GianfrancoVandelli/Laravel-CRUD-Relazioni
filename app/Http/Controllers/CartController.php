<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    // Visualizza carrello
    public function index()
    {
        // Demo: carrello finto
        $cartItems = session('cart', []);
        return view('pages.cart', compact('cartItems'));
    }

    // Aggiungi prodotto al carrello
    public function add(Request $request, $id)
    {
        // In demo: aggiungi un prodotto finto
        $product = [
            'id' => $id,
            'title' => 'Prodotto #' . $id,
            'price' => rand(5, 100), // prezzo casuale
            'category' => 'Categoria demo',
            'image' => asset('images/demo.jpg'),
        ];

        $cart = session('cart', []);
        $cart[] = (object)$product;
        session(['cart' => $cart]);

        return redirect()->route('cart')->with('success', 'Prodotto aggiunto al carrello!');
    }

    // Checkout (svuota carrello)
    public function checkout()
    {
        session()->forget('cart');
        return redirect()->route('cart')->with('success', 'Ordine completato! Carrello svuotato.');
    }
}