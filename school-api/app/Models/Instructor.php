<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Instructor
 *
 * Faculty or teaching staff member.
 */
class Instructor extends Model
{
    use HasFactory;

    /** @var array<int, string> */
    protected $fillable = ['user_id', 'department_id', 'employee_number', 'title'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function offerings()
    {
        return $this->hasMany(CourseOffering::class);
    }
}