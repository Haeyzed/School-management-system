<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class CourseOffering
 *
 * Specific section of a course in a given term.
 */
class CourseOffering extends Model
{
    use HasFactory;

    /** @var array<int, string> */
    protected $fillable = [
        'course_id', 'term_id', 'instructor_id', 'capacity', 'room', 'schedule_json'
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function term()
    {
        return $this->belongsTo(Term::class);
    }

    public function instructor()
    {
        return $this->belongsTo(Instructor::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }
}