<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Fee
 *
 * Represents a fee that can be billed to students.
 */
class Fee extends Model
{
    use HasFactory;

    /** @var array<int, string> */
    protected $fillable = ['code', 'name', 'amount', 'currency'];
}