<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Grade
 *
 * Final grade for an enrollment. Holds letter grade and grade points.
 */
class Grade extends Model
{
    use HasFactory;

    /** @var array<int, string> */
    protected $fillable = ['enrollment_id', 'letter', 'points', 'remarks'];

    public function enrollment()
    {
        return $this->belongsTo(Enrollment::class);
    }
}