<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Schema;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Product::truncate();
        Category::truncate();
        Schema::enableForeignKeyConstraints();

        $catBeauty = Category::create(['name' => 'Soins & Beauté']);
        $catArtisanat = Category::create(['name' => 'Artisanat du Terroir']);

        $products = [
            // --- Soins & Beauté (10 Produits) ---
            ['name' => 'Huile d\'Argan Cosmétique', 'img' => 'argan.jpg', 'price' => 180, 'cat' => $catBeauty],
            ['name' => 'Savon Noir Beldi', 'img' => 'sabon_beldi.jpg', 'price' => 45, 'cat' => $catBeauty],
            ['name' => 'Ghassoul en morceaux', 'img' => 'ghassoul.jpg', 'price' => 55, 'cat' => $catBeauty],
            ['name' => 'Eau de Rose de Damas', 'img' => 'eau_rose.jpg', 'price' => 85, 'cat' => $catBeauty],
            ['name' => 'Akar Fassi (Coquelicot)', 'img' => 'akar_fassi.jpg', 'price' => 70, 'cat' => $catBeauty],
            ['name' => 'Huile de Figue de Barbarie', 'img' => 'figue_barbarie.jpg', 'price' => 450, 'cat' => $catBeauty],
            ['name' => 'Poudre de Nila Bleue', 'img' => 'nila.jpg', 'price' => 95, 'cat' => $catBeauty],
            ['name' => 'Kohl Naturel Artisan', 'img' => 'kohl.jpg', 'price' => 40, 'cat' => $catBeauty],
            ['name' => 'Henné de Zagora', 'img' => 'henne.jpg', 'price' => 30, 'cat' => $catBeauty],
            ['name' => 'Musk Solide Parfumé', 'img' => 'musk.jpg', 'price' => 50, 'cat' => $catBeauty],

            // --- Artisanat & Accessoires (10 Produits) ---
            ['name' => 'Kessa (Gant de gommage)', 'img' => 'kessa.jpg', 'price' => 25, 'cat' => $catArtisanat],
            ['name' => 'Trousse en Cuir de Fès', 'img' => 'trousse_cuir.jpg', 'price' => 120, 'cat' => $catArtisanat],
            ['name' => 'Miroir en Maillechort', 'img' => 'miroir.jpg', 'price' => 220, 'cat' => $catArtisanat],
            ['name' => 'Boîte à Bijoux en Cèdre', 'img' => 'boite_cedre.jpg', 'price' => 150, 'cat' => $catArtisanat],
            ['name' => 'Porte-Savon en Céramique', 'img' => 'porte_savon.jpg', 'price' => 85, 'cat' => $catArtisanat],
            ['name' => 'Peigne en bois d\'Olivier', 'img' => 'peigne.jpg', 'price' => 65, 'cat' => $catArtisanat],
            ['name' => 'Coffret Cadeau Hammam', 'img' => 'coffret.jpg', 'price' => 350, 'cat' => $catArtisanat],
            ['name' => 'Vase de Safi Décoré', 'img' => 'vase.jpg', 'price' => 190, 'cat' => $catArtisanat],
            ['name' => 'Tajine Décoratif Sghir', 'img' => 'tajine.jpg', 'price' => 110, 'cat' => $catArtisanat],
            ['name' => 'Panier en Osier Brodé', 'img' => 'panier.jpg', 'price' => 140, 'cat' => $catArtisanat],

            ['name' => 'Zlafa Artisanale de Safi', 'img' => 'zlafa.jpg', 'price' => 35, 'cat' => $catArtisanat],
            ['name' => 'Ghoula Traditionnelle', 'img' => 'ghoula.jpg', 'price' => 45, 'cat' => $catArtisanat],
            ['name' => 'Service à Thé Beldi', 'img' => 'service_the.jpg', 'price' => 280, 'cat' => $catArtisanat],
            ['name' => 'Gsaâ en bois de Hêtre', 'img' => 'gsaa.jpg', 'price' => 150, 'cat' => $catArtisanat],
            ['name' => 'Tbi9at pour Épices', 'img' => 'epices.jpg', 'price' => 90, 'cat' => $catArtisanat],
        // Zid had l-list f l-array dial les produits f l-Seeder:
            ['name' => 'Djellaba en Sousdi', 'img' => 'jellaba_homme.jpg', 'price' => 650, 'cat' => $catArtisanat],
            ['name' => 'Gandoura en Soie', 'img' => 'gandoura_femme.jpg', 'price' => 400, 'cat' => $catArtisanat],
            ['name' => 'Belgha Fassie en Cuir', 'img' => 'belgha.jpg', 'price' => 120, 'cat' => $catArtisanat],
            ['name' => 'Seroual Qandrissi Coton', 'img' => 'seroual.jpg', 'price' => 85, 'cat' => $catArtisanat],
            ['name' => 'Tarbouche Fassi Authentique', 'img' => 'tarbouche.jpg', 'price' => 60, 'cat' => $catArtisanat],
        
            ];
        


        foreach ($products as $p) {
            Product::create([
                'name' => $p['name'],
                'description' => 'Un produit authentique, 100% marocain, fait main avec amour et tradition.',
                'price' => $p['price'],
                'stock' => rand(10, 50),
                'image' => $p['img'],
                'category_id' => $p['cat']->id
            ]);
        }
    }
}