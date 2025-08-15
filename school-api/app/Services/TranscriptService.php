<?php

namespace App\Services;

use App\Models\Enrollment;
use App\Models\Student;

/**
 * Class TranscriptService
 *
 * Generates a transcript summary including term and cumulative GPA.
 */
class TranscriptService
{
    /**
     * Generate transcript data for a student.
     */
    public function generateTranscript(Student $student): array
    {
        $enrollments = Enrollment::with(['offering.course', 'grade'])
            ->where('student_id', $student->id)
            ->get();

        $totalCredits = 0;
        $totalPoints = 0.0;

        $records = [];
        foreach ($enrollments as $enrollment) {
            $course = $enrollment->offering?->course;
            $grade = $enrollment->grade;
            if (! $course || ! $grade) {
                continue;
            }

            $credits = (int) $course->credit_units;
            $points = (float) $grade->points;

            $totalCredits += $credits;
            $totalPoints += $points * $credits;

            $records[] = [
                'course_code' => $course->code,
                'course_title' => $course->title,
                'credits' => $credits,
                'letter' => $grade->letter,
                'points' => $grade->points,
            ];
        }

        $cgpa = $totalCredits > 0 ? round($totalPoints / $totalCredits, 2) : 0.0;

        return [
            'student_id' => $student->id,
            'total_credits' => $totalCredits,
            'cumulative_gpa' => $cgpa,
            'records' => $records,
        ];
    }
}