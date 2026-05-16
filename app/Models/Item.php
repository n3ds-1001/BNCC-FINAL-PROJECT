<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Item extends Model
{
    use HasFactory;

    protected $fillable = ['category_id', 'Name', 'Price', 'Quantity', 'image'];

    public function category(): BelongsTo {
        return $this->belongsTo(ItemCategories::class, 'category_id', 'id');
    }

    public function invoiceItems()
    {
        return $this->hasMany(InvoiceItem::class);
    }
}

