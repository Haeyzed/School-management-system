<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Program
 *
 * Academic program (e.g., BSc Computer Science).
 */
class Program extends Model
{
    use HasFactory;

    /** @var array<int, string> */
    protected $fillable = ['name', 'code', 'level', 'department_id'];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function courses()
    {
        return $this->belongsToMany(Course::class, 'program_courses');
    }
}