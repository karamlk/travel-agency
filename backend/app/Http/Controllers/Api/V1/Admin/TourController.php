<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TourRequest;
use App\Http\Resources\TourResource;
use App\Models\Tour;
use App\Models\Travel;
use Illuminate\Http\Request;

class TourController extends Controller
{
    public function index()
    {
        $tours = Tour::withAvg('ratings', 'rating')->get();

        return TourResource::collection($tours);
    }

    public function indexForTravel(Request $request, Travel $travel)
    {
        $request->validate([
            'priceFrom' => 'nullable|numeric|min:0',
            'priceTo' => 'nullable|numeric|min:0',
            'dateFrom' => 'nullable|date',
            'dateTo' => 'nullable|date',
            'sortBy' => 'nullable|in:price,starting_date',
            'sortOrder' => 'nullable|in:asc,desc',
        ]);

        $query = $travel->tours()->withAvg('ratings', 'rating');

        if ($request->filled('priceFrom')) {
            $query->where('price', '>=', $request->priceFrom);
        }

        if ($request->filled('priceTo')) {
            $query->where('price', '<=', $request->priceTo);
        }

        if ($request->filled('dateFrom')) {
            $query->where('starting_date', '>=', $request->dateFrom);
        }

        if ($request->filled('dateTo')) {
            $query->where('starting_date', '<=', $request->dateTo);
        }

        if ($request->filled('sortBy') && $request->filled('sortOrder')) {
            $query->orderBy($request->sortBy, $request->sortOrder);
        }

        $query->orderByDesc('starting_date');

        return TourResource::collection($query->get());
    }

    public function show($tourId)
    {
        $tour = Tour::withAvg('ratings', 'rating')->findOrFail($tourId);

        return new TourResource($tour);
    }

    public function store(Travel $travel, TourRequest $request)
    {
        $tour = $travel->tours()->create($request->validated());

        $tour->loadAvg('ratings', 'rating');

        return new TourResource($tour);
    }

    public function update(Tour $tour, TourRequest $request)
    {
        $tour->update($request->validated());

        $tour->loadAvg('ratings', 'rating');

        return new TourResource($tour);
    }

    public function destroy($tourId)
    {
        $tour = Tour::findOrFail($tourId);

        $tour->delete();

        return response()->json(['message' => 'Tour removed successfully.']);
    }
}
