<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Department
 *
 * Academic department hosting programs and courses.
 */
class Department extends Model
{
    use HasFactory;

    /** @var array<int, string> */
    protected $fillable = ['name', 'code'];

    public function programs()
    {
        return $this->hasMany(Program::class);
    }

    public function courses()
    {
        return $this->hasMany(Course::class);
    }
}