<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class InvoiceItem
 */
class InvoiceItem extends Model
{
    use HasFactory;

    /** @var array<int, string> */
    protected $fillable = ['invoice_id', 'description', 'amount'];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}