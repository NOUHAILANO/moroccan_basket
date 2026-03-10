<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Darouri t-zidi hadi l-foq

class AdminController extends Controller
{
    public function index() {
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        // Zdna njibo ga3 l-produits bach n-affichiwhom f l-lista
        $products = Product::all(); 
        $lowStock = Product::where('stock', '<', 5)->get();
        return view('admin.dashboard', compact('totalProducts', 'totalOrders', 'lowStock', 'products'));
    }

    public function create() {
        return view('admin.products_create');
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $imageName = time().'.'.$request->image->extension();  
        // T-akdi men l-chemin s7i7
        $request->image->move(public_path('storage/products'), $imageName);

        Product::create([
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => $imageName,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Produit t-zad b-nja7!');
    }

    // LA FONCTION DIAL DELETE
    public function destroy($id) {
        $product = Product::findOrFail($id);
        
        // 1. M7i s-tsouira men public/storage
        if (file_exists(public_path('storage/products/' . $product->image))) {
            unlink(public_path('storage/products/' . $product->image));
        }

        // 2. M7i men la base de données
        $product->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Produit t-m7a!');
    }
}