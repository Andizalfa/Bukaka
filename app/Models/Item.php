<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Item extends Model
{
    use HasFactory;

        protected $fillable = [
            'category_id',
            'code',
            'name',
            'stok',
            'unit',
            'description',
        ];

        public function category()
        {
            return $this->belongsTo(Category::class);
        }

        public function stockMovements()
        {
            return $this->hasMany(StockMovement::class);
        }
}
