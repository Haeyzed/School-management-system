<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Student
 *
 * Student profile and academic status.
 *
 * @property int $id
 * @property int $user_id
 * @property string $student_number
 * @property string $status
 * @property int|null $program_id
 */
class Student extends Model
{
    use HasFactory;

    /** @var array<int, string> */
    protected $fillable = [
        'user_id',
        'student_number',
        'status',
        'program_id',
        'admission_date',
        'graduation_date',
    ];

    /**
     * Associated system user.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Academic program.
     */
    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    /**
     * Enrollments for this student.
     */
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Scope by status.
     */
    public function scopeStatus($query, string $status)
    {
        return $query->where('status', $status);
    }
}