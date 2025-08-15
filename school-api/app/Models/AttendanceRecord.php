<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class AttendanceRecord
 *
 * Per-session attendance record for an enrollment.
 */
class AttendanceRecord extends Model
{
    use HasFactory;

    /** @var array<int, string> */
    protected $fillable = ['enrollment_id', 'session_date', 'status', 'notes'];

    public function enrollment()
    {
        return $this->belongsTo(Enrollment::class);
    }
}