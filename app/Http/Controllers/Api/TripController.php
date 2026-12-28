<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TripResource;
use App\Models\Trip;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TripController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $trips = Trip::with('vehicle:id,name,capacity')
            ->orderBy('departure_at')
            ->get();

        return TripResource::collection($trips);
    }
}
