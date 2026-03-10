<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category; // Matnssaych t-zidi had l-model hna
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Affichage du catalogue avec Filtrage et Pagination
    public function index(Request $request)
    {
        $query = Product::query();

        // 1. Check wach l-user khtar chi categorie f l-URL
        if ($request->has('category_id') && $request->category_id != '') {
            $query->where('category_id', $request->category_id);
        }

        // 2. Pagination (9 products) + khali l-filter f l-URL mli t-cliqui 3la page 2
        $products = $query->paginate(9)->appends($request->all());

        // 3. Jib l-categories kamlin bach n-affichiwhom f l-view
        $categories = Category::all();

        return view('welcome', compact('products', 'categories'));
    }

    // Fiche Produit détaillée
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('products.show', compact('product'));
    }
}