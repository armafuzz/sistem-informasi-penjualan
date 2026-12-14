<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
     protected $fillable = [
        'invoice_number',
        'transaction_date',
        'total_price',

     ];

    public function details()
    {
        return $this->hasMany(SaleDetail::class);
    }
}
