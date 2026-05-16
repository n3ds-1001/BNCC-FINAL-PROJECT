<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = ['invoice_number', 'address', 'postal_code', 'total_price'];

    public function items(): HasMany {
        return $this->hasMany(InvoiceItem::class);
    }
}
