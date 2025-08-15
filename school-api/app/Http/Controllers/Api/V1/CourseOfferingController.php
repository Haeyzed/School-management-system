<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCourseOfferingRequest;
use App\Http\Requests\UpdateCourseOfferingRequest;
use App\Models\CourseOffering;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;

class CourseOfferingController extends Controller
{
    public function index(Request $request)
    {
        $offerings = QueryBuilder::for(CourseOffering::class)
            ->allowedIncludes(['course', 'term', 'instructor'])
            ->paginate($request->integer('per_page', 15));
        return response()->json($offerings);
    }

    public function store(StoreCourseOfferingRequest $request)
    {
        $offering = CourseOffering::create($request->validated());
        return response()->json($offering, 201);
    }

    public function show(CourseOffering $courseOffering)
    {
        return response()->json($courseOffering->load(['course', 'term', 'instructor']));
    }

    public function update(UpdateCourseOfferingRequest $request, CourseOffering $courseOffering)
    {
        $courseOffering->update($request->validated());
        return response()->json($courseOffering);
    }

    public function destroy(CourseOffering $courseOffering)
    {
        $courseOffering->delete();
        return response()->json(status: 204);
    }
}