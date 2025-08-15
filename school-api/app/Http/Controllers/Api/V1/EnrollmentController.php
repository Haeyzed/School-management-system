<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEnrollmentRequest;
use App\Http\Requests\UpdateEnrollmentRequest;
use App\Models\AttendanceRecord;
use App\Models\Enrollment;
use App\Models\Grade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * Class EnrollmentController
 */
class EnrollmentController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Enrollment::class);

        $enrollments = QueryBuilder::for(Enrollment::class)
            ->allowedIncludes(['student', 'offering.course', 'grade'])
            ->paginate($request->integer('per_page', 15));

        return response()->json($enrollments);
    }

    public function store(StoreEnrollmentRequest $request)
    {
        $this->authorize('create', Enrollment::class);

        $enrollment = DB::transaction(function () use ($request) {
            return Enrollment::create($request->validated());
        });

        return response()->json($enrollment, 201);
    }

    public function show(Enrollment $enrollment)
    {
        $this->authorize('view', $enrollment);
        return response()->json($enrollment->load(['student', 'offering.course', 'grade']));
    }

    public function update(UpdateEnrollmentRequest $request, Enrollment $enrollment)
    {
        $this->authorize('update', $enrollment);
        $enrollment->update($request->validated());
        return response()->json($enrollment);
    }

    public function destroy(Enrollment $enrollment)
    {
        $this->authorize('delete', $enrollment);
        $enrollment->delete();
        return response()->json(status: 204);
    }

    public function grade(Enrollment $enrollment, Request $request)
    {
        $this->authorize('update', $enrollment);
        $data = $request->validate([
            'letter' => ['required', 'string', 'max:2'],
            'points' => ['required', 'numeric', 'min:0', 'max:4.0'],
            'remarks' => ['nullable', 'string']
        ]);

        $grade = DB::transaction(function () use ($enrollment, $data) {
            return tap($enrollment->grade()->firstOrNew(), function (Grade $grade) use ($data) {
                $grade->fill($data);
                $grade->save();
            });
        });

        return response()->json($grade);
    }

    public function markAttendance(Enrollment $enrollment, Request $request)
    {
        $this->authorize('update', $enrollment);
        $data = $request->validate([
            'session_date' => ['required', 'date'],
            'status' => ['required', 'in:present,absent,late,excused'],
            'notes' => ['nullable', 'string']
        ]);

        $record = AttendanceRecord::create(array_merge($data, [
            'enrollment_id' => $enrollment->id,
        ]));

        return response()->json($record, 201);
    }
}