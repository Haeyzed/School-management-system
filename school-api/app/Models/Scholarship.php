<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Scholarship
 */
class Scholarship extends Model
{
    use HasFactory;

    /** @var array<int, string> */
    protected $fillable = ['student_id', 'name', 'amount', 'starts_at', 'ends_at'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}