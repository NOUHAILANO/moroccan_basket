<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    /**
     * Had l-property kat-khali l-ma3loumat d l-commande t-tsajel f la base de données.
     */
    protected $fillable = [
        'user_id',
        'total_amount',
        'status',
        'reference', // Hit tla3 lik f l-error sba9, khass darouri nzidouh hna
    ];

    /**
     * Relation m3a l-User li dar l-commande
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation m3a l-Produits (Many-to-Many)
     */
    public function products()
    {
        return $this->belongsToMany(Product::class, 'order_product')
                    ->withPivot('quantity', 'price')
                    ->withTimestamps();
    }
}