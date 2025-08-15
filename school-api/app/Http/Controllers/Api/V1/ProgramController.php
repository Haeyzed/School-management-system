<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProgramRequest;
use App\Http\Requests\UpdateProgramRequest;
use App\Models\Program;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class ProgramController extends Controller
{
    public function index(Request $request)
    {
        $programs = QueryBuilder::for(Program::class)
            ->allowedFilters([AllowedFilter::partial('name'), AllowedFilter::partial('code'), AllowedFilter::partial('level')])
            ->allowedIncludes(['department', 'courses'])
            ->paginate($request->integer('per_page', 15));

        return response()->json($programs);
    }

    public function store(StoreProgramRequest $request)
    {
        $program = Program::create($request->validated());
        return response()->json($program, 201);
    }

    public function show(Program $program)
    {
        return response()->json($program->load(['department', 'courses']))
;    }

    public function update(UpdateProgramRequest $request, Program $program)
    {
        $program->update($request->validated());
        return response()->json($program);
    }

    public function destroy(Program $program)
    {
        $program->delete();
        return response()->json(status: 204);
    }
}