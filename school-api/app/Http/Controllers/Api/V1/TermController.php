<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTermRequest;
use App\Http\Requests\UpdateTermRequest;
use App\Models\Term;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class TermController extends Controller
{
    public function index(Request $request)
    {
        $terms = QueryBuilder::for(Term::class)
            ->allowedFilters([AllowedFilter::partial('name'), AllowedFilter::partial('type'), AllowedFilter::partial('academic_year')])
            ->paginate($request->integer('per_page', 15));

        return response()->json($terms);
    }

    public function store(StoreTermRequest $request)
    {
        $term = Term::create($request->validated());
        return response()->json($term, 201);
    }

    public function show(Term $term)
    {
        return response()->json($term);
    }

    public function update(UpdateTermRequest $request, Term $term)
    {
        $term->update($request->validated());
        return response()->json($term);
    }

    public function destroy(Term $term)
    {
        $term->delete();
        return response()->json(status: 204);
    }
}