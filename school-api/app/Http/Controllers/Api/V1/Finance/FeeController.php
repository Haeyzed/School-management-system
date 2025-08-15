<?php

namespace App\Http\Controllers\Api\V1\Finance;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFeeRequest;
use App\Http\Requests\UpdateFeeRequest;
use App\Models\Fee;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * Class FeeController
 *
 * Manage fee definitions.
 */
class FeeController extends Controller
{
    public function index(Request $request)
    {
        $fees = QueryBuilder::for(Fee::class)
            ->allowedFilters([AllowedFilter::partial('code'), AllowedFilter::partial('name')])
            ->paginate($request->integer('per_page', 15));

        return response()->json($fees);
    }

    public function store(StoreFeeRequest $request)
    {
        $fee = Fee::create($request->validated());
        return response()->json($fee, 201);
    }

    public function show(Fee $fee)
    {
        return response()->json($fee);
    }

    public function update(UpdateFeeRequest $request, Fee $fee)
    {
        $fee->update($request->validated());
        return response()->json($fee);
    }

    public function destroy(Fee $fee)
    {
        $fee->delete();
        return response()->json(status: 204);
    }
}