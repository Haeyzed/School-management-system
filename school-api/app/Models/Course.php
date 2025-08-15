<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Course
 *
 * Course catalog entry with credit units and optional prerequisites.
 *
 * @property int $id
 * @property string $code
 * @property string $title
 * @property int $credit_units
 * @property int|null $department_id
 */
class Course extends Model
{
    use HasFactory;

    /** @var array<int, string> */
    protected $fillable = [
        'code', 'title', 'description', 'credit_units', 'department_id'
    ];

    /**
     * Department that owns the course.
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Prerequisite courses.
     */
    public function prerequisites()
    {
        return $this->belongsToMany(Course::class, 'course_prerequisites', 'course_id', 'prerequisite_course_id');
    }

    /**
     * Course offerings/sections.
     */
    public function offerings()
    {
        return $this->hasMany(CourseOffering::class);
    }
}