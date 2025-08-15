<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\Enrollment;
use App\Models\Student;
use App\Services\TranscriptService;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * Class StudentController
 *
 * Manage students and their academic records.
 */
class StudentController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Student::class);

        $students = QueryBuilder::for(Student::class)
            ->allowedFilters([AllowedFilter::partial('student_number'), AllowedFilter::scope('status')])
            ->allowedIncludes(['user', 'program'])
            ->paginate($request->integer('per_page', 15));

        return response()->json($students);
    }

    public function store(StoreStudentRequest $request)
    {
        $this->authorize('create', Student::class);
        $student = Student::create($request->validated());
        return response()->json($student, 201);
    }

    public function show(Student $student)
    {
        $this->authorize('view', $student);
        return response()->json($student->load(['user', 'program']));
    }

    public function update(UpdateStudentRequest $request, Student $student)
    {
        $this->authorize('update', $student);
        $student->update($request->validated());
        return response()->json($student);
    }

    public function destroy(Student $student)
    {
        $this->authorize('delete', $student);
        $student->delete();
        return response()->json(status: 204);
    }

    public function enrollments(Student $student, Request $request)
    {
        $this->authorize('view', $student);

        $enrollments = QueryBuilder::for(Enrollment::query()->where('student_id', $student->id))
            ->allowedIncludes(['offering.course', 'grade'])
            ->paginate($request->integer('per_page', 15));

        return response()->json($enrollments);
    }

    public function transcript(Student $student, TranscriptService $transcriptService)
    {
        $this->authorize('view', $student);
        $transcript = $transcriptService->generateTranscript($student);
        return response()->json($transcript);
    }
}