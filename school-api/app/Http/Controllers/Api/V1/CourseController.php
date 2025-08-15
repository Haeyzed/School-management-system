<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * Class CourseController
 */
class CourseController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Course::class);

        $courses = QueryBuilder::for(Course::class)
            ->allowedFilters([AllowedFilter::partial('code'), AllowedFilter::partial('title')])
            ->allowedIncludes(['department', 'prerequisites'])
            ->paginate($request->integer('per_page', 15));

        return response()->json($courses);
    }

    public function store(StoreCourseRequest $request)
    {
        $this->authorize('create', Course::class);
        $course = Course::create($request->validated());
        return response()->json($course, 201);
    }

    public function show(Course $course)
    {
        $this->authorize('view', $course);
        return response()->json($course->load(['department', 'prerequisites']));
    }

    public function update(UpdateCourseRequest $request, Course $course)
    {
        $this->authorize('update', $course);
        $course->update($request->validated());
        return response()->json($course);
    }

    public function destroy(Course $course)
    {
        $this->authorize('delete', $course);
        $course->delete();
        return response()->json(status: 204);
    }

    public function enrollments(Course $course)
    {
        $this->authorize('view', $course);
        $enrollments = $course->offerings()->with('enrollments')->get()->pluck('enrollments')->flatten(1);
        return response()->json($enrollments);
    }
}