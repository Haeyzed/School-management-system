<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Enrollment
 *
 * Links a student to a course offering for a term.
 *
 * @property int $id
 * @property int $student_id
 * @property int $course_offering_id
 * @property string $status
 */
class Enrollment extends Model
{
    use HasFactory;

    /** @var array<int, string> */
    protected $fillable = [
        'student_id', 'course_offering_id', 'status'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function offering()
    {
        return $this->belongsTo(CourseOffering::class, 'course_offering_id');
    }

    public function grade()
    {
        return $this->hasOne(Grade::class);
    }

    public function attendanceRecords()
    {
        return $this->hasMany(AttendanceRecord::class);
    }
}