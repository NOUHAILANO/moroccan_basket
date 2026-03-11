<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    /**
     * Kat-affichi l-page dial l-panier (View)
     */
    public function index() {
        // Kat-jib l-data dial l-panier mn l-session, ila kant khawya kat-3ti tableau []
        $cart = session()->get('cart', []);
        
        // Kat-sift l-panier l l-view 'cart' bach n-boucliwy 3lih
        return view('cart', compact('cart'));
    }

    /**
     * Kat-zayd produit jdid l l-panier
     */
    public function add(Request $request, $id) {
        // Kat-qleb 3la l-produit f database, ila mal9atouch kat-tla3 404
        $product = Product::findOrFail($id);
        
        // Kat-jib l-panier li 3ndna f l-session daba
        $cart = session()->get('cart', []);

        // Ila kan dak l-produit deja f l-panier, k-n-zidou ghir l-quantité
        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            // Ila kan jdid, k-n-zaydoh b ga3 l-ma3loumat dyalo
            $cart[$id] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->price,
                "image" => $product->image
            ];
        }
        
        // Kat-7di l-panier l-jdid f l-session
        session()->put('cart', $cart);
        
        // Kat-rje3 l l-page li knti fiha m3a message dial n-ja7
        return redirect()->back()->with('success', 'Produit t-zad!');
    }

    /**
     * Kat-msa7 produit mn l-panier
     */
    public function remove($id) {
        // Kat-jib l-panier li f l-session
        $cart = session()->get('cart', []);
        
        // Ila kan l-produit f l-panier, k-n-7iydoh b 'unset'
        if(isset($cart[$id])) {
            unset($cart[$id]);
            // Kat-sift l-panier l-m-m7i l l-session
            session()->put('cart', $cart);
        }
        
        // Kat-rje3 l l-page m3a message bli t-m7a
        return redirect()->back()->with('success', 'Produit t-m7a!');
    }
}