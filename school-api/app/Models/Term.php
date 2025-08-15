<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Term
 *
 * Academic term (semester/trimester/quater) with an academic year.
 *
 * @property int $id
 * @property string $name
 * @property string $type
 * @property string $academic_year
 */
class Term extends Model
{
    use HasFactory;

    /** @var array<int, string> */
    protected $fillable = [
        'name', 'type', 'academic_year', 'registration_opens_at', 'registration_closes_at'
    ];

    public function offerings()
    {
        return $this->hasMany(CourseOffering::class);
    }
}