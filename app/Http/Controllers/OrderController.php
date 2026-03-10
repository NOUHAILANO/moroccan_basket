<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $cart = session()->get('cart');

        if (!$cart) {
            return back()->with('error', 'Votre panier est vide.');
        }

        // 1. Calcul du total
        $total = array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cart));

        // 2. Création de la commande avec Référence Unique (Exigence 3)
        $order = Order::create([
            'reference' => 'ART-' . strtoupper(uniqid()), 
            'user_id' => Auth::id(),
            'total_amount' => $total,
            'status' => 'en attente',
        ]);

        // 3. Logique Métier: Décrémentation du stock (Exigence 3)
        foreach ($cart as $id => $details) {
            $product = Product::find($id);
            if ($product->stock >= $details['quantity']) {
                $product->decrement('stock', $details['quantity']);
            }
        }

        // 4. Vider le panier
        session()->forget('cart');

        return view('orders.confirmation', compact('order'));
    }
}