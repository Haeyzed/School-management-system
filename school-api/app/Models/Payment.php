<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Payment
 */
class Payment extends Model
{
    use HasFactory;

    /** @var array<int, string> */
    protected $fillable = ['invoice_id', 'amount', 'method', 'reference', 'paid_at', 'status'];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}