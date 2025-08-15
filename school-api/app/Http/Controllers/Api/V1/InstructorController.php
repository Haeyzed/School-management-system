<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInstructorRequest;
use App\Http\Requests\UpdateInstructorRequest;
use App\Models\Instructor;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class InstructorController extends Controller
{
    public function index(Request $request)
    {
        $instructors = QueryBuilder::for(Instructor::class)
            ->allowedFilters([AllowedFilter::partial('employee_number'), AllowedFilter::partial('title')])
            ->allowedIncludes(['user', 'department'])
            ->paginate($request->integer('per_page', 15));
        return response()->json($instructors);
    }

    public function store(StoreInstructorRequest $request)
    {
        $instructor = Instructor::create($request->validated());
        return response()->json($instructor, 201);
    }

    public function show(Instructor $instructor)
    {
        return response()->json($instructor->load(['user', 'department']));
    }

    public function update(UpdateInstructorRequest $request, Instructor $instructor)
    {
        $instructor->update($request->validated());
        return response()->json($instructor);
    }

    public function destroy(Instructor $instructor)
    {
        $instructor->delete();
        return response()->json(status: 204);
    }
}